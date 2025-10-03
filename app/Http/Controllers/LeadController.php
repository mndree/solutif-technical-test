<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Status;
use App\Models\LeadCustomer;
use App\Models\LeadProduct;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class LeadController extends Controller
{
    /**
     * Validate if the given value is a valid UUID
     */
    private function validateUuid(string $value, string $fieldName = 'ID'): ?JsonResponse
    {
        if (!Str::isUuid($value)) {
            return response()->json([
                'success' => false,
                'message' => "Invalid {$fieldName} format"
            ], 400);
        }
        return null;
    }

    /**
     * Validate multiple UUIDs in an array
     */
    private function validateUuids(array $values, string $fieldName = 'IDs'): ?JsonResponse
    {
        foreach ($values as $value) {
            if (!Str::isUuid($value)) {
                return response()->json([
                    'success' => false,
                    'message' => "Invalid {$fieldName} format"
                ], 400);
            }
        }
        return null;
    }

    /**
     * Log error details and return safe error response
     */
    private function handleError(\Exception $e, string $operation, array $context = []): JsonResponse
    {
        dd($e);
        Log::error("Failed to {$operation}", array_merge([
            'error' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine(),
            'trace' => $e->getTraceAsString()
        ], $context));

        return response()->json([
            'success' => false,
            'message' => 'Something went wrong, please try again later'
        ], 500);
    }

    /**
     * Display a listing of leads with basic information
     */
    public function index(Request $request): JsonResponse
    {
        try {
            // Validate UUID parameters if provided
            if ($request->status_id) {
                $validation = $this->validateUuid($request->status_id, 'Status ID');
                if ($validation) return $validation;
            }

            if ($request->user_id) {
                $validation = $this->validateUuid($request->user_id, 'User ID');
                if ($validation) return $validation;
            }

            $query = Lead::with([
                'customers.customer_phones:id,customer_id,phone_number',
                'user:id,name',
                'status:id,code,name'
            ])
                ->select('id', 'code', 'name', 'status_id', 'user_id', 'created_at', 'updated_at');

            // Filtering
            $query->when($request->status_id, fn($q) => $q->where('status_id', $request->status_id));
            $query->when($request->user_id, fn($q) => $q->where('user_id', $request->user_id));

            // Optional: filter by status_name if provided
            $query->when($request->status_name, function ($q) use ($request) {
                $q->whereHas('status', fn($s) => $s->where('name', $request->status_name));
            });

            $leads = $query->get()->map(function ($lead) {
                $customer = $lead->customers->first();
                $phoneNumbers = $customer ? $customer->customer_phones->pluck('phone_number')->toArray() : [];

                return [
                    'id' => $lead->id,
                    'code' => $lead->code,
                    'name' => $lead->name,
                    'customer' => $customer ? [
                        'id' => $customer->id,
                        'name' => $customer->name,
                        'phone_numbers' => $phoneNumbers,
                    ] : null,
                    'status' => $lead->status ? $lead->status->name : null,
                    'created_by' => $lead->user ? $lead->user->name : null,
                    'created_at' => $lead->created_at->toDateTimeString(),
                    'updated_at' => $lead->updated_at->toDateTimeString(),
                ];
            });

            return response()->json([
                'success' => true,
                'message' => 'Leads retrieved successfully',
                'meta' => [
                    'total' => $leads->count(),
                ],
                'data' => $leads
            ], 200);

        } catch (\Exception $e) {
            return $this->handleError($e, 'retrieve leads');
        }
    }

    public function show(string $id): JsonResponse
    {
        try {
            // Validate UUID format before querying DB
            $validation = $this->validateUuid($id, 'Lead ID');
            if ($validation) return $validation;

            $lead = Lead::with([
                'customers.customer_phones:id,customer_id,phone_number',
                'customers.province:id,code,name',
                'customers.city:id,code,name',
                'customers.district:id,code,name',
                'customers.sub_district:id,code,name,postal_code',
                'products:id,code,name,price',
                'status:id,code,name',
                'user:id,name,email'
            ])->find($id);

            if (!$lead) {
                return response()->json([
                    'success' => false,
                    'message' => 'Lead not found'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Lead retrieved successfully',
                'data' => $this->formatLeadDetail($lead)
            ], 200);

        } catch (\Exception $e) {
            return $this->handleError($e, 'retrieve lead', ['id' => $id]);
        }
    }



    /**
     * Store a newly created lead
     */
    public function store(Request $request): JsonResponse
    {
        try {
            // Validate UUID fields first
            $validation = $this->validateUuid($request->customer_id, 'Customer ID');
            if ($validation) return $validation;


            if ($request->product_ids && is_array($request->product_ids)) {
                $validation = $this->validateUuids($request->product_ids, 'Product IDs');
                if ($validation) return $validation;
            }

            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'description' => 'nullable|string',
                'customer_id' => 'required|exists:customers,id',
                'product_ids' => 'required|array|min:1',
                'product_ids.*' => 'exists:products,id',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            DB::beginTransaction();

            // Generate unique lead code
            $leadCode = 'LD-' . strtoupper(Str::random(8));

            // Create lead
            $lead = Lead::create([
                'code' => $leadCode,
                'name' => $request->name,
                'description' => $request->description,
                'user_id' => $request->user()->id,
                'status_id' => '74847c5c-4eb7-426a-b451-60d1afd5c8e5'
            ]);

            // Attach customer to lead
            LeadCustomer::create([
                'lead_id' => $lead->id,
                'customer_id' => $request->customer_id
            ]);

            // Attach products to lead
            foreach ($request->product_ids as $productId) {
                LeadProduct::create([
                    'lead_id' => $lead->id,
                    'product_id' => $productId
                ]);
            }

            DB::commit();

            // Load relationships for response
            $lead->load(['customers.customer_phones', 'products', 'status']);

            return response()->json([
                'success' => true,
                'message' => 'Lead created successfully',
                'data' => $this->formatLeadDetail($lead)
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return $this->handleError($e, 'create lead');
        }
    }

    /**
     * Update the specified lead information
     */
    public function update(Request $request, string $id): JsonResponse
    {
        try {
            // Validate UUID fields first
            $validation = $this->validateUuid($id, 'Lead ID');
            if ($validation) return $validation;

            if ($request->customer_id) {
                $validation = $this->validateUuid($request->customer_id, 'Customer ID');
                if ($validation) return $validation;
            }

            if ($request->product_ids && is_array($request->product_ids)) {
                $validation = $this->validateUuids($request->product_ids, 'Product IDs');
                if ($validation) return $validation;
            }

            $validator = Validator::make($request->all(), [
                'name' => 'sometimes|required|string|max:255',
                'description' => 'nullable|string',
                'customer_id' => 'sometimes|required|exists:customers,id',
                'product_ids' => 'sometimes|required|array|min:1',
                'product_ids.*' => 'exists:products,id'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $lead = Lead::with('status')->find($id);

            if (!$lead) {
                return response()->json([
                    'success' => false,
                    'message' => 'Lead not found'
                ], 404);
            }

            // Check if lead status is Converted
            if ($lead->status->code === 'CONVERTED') {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot update lead with Converted status'
                ], 400);
            }

            DB::beginTransaction();

            // Update lead basic information
            if ($request->has('name')) {
                $lead->name = $request->name;
            }
            if ($request->has('description')) {
                $lead->description = $request->description;
            }
            $lead->save();

            // Update customer relationship if provided
            if ($request->has('customer_id')) {
                LeadCustomer::where('lead_id', $lead->id)->delete();
                LeadCustomer::create([
                    'lead_id' => $lead->id,
                    'customer_id' => $request->customer_id
                ]);
            }

            // Update product relationships if provided
            if ($request->has('product_ids')) {
                LeadProduct::where('lead_id', $lead->id)->delete();
                foreach ($request->product_ids as $productId) {
                    LeadProduct::create([
                        'lead_id' => $lead->id,
                        'product_id' => $productId
                    ]);
                }
            }

            DB::commit();

            // Load relationships for response
            $lead->load(['customers.customer_phones', 'customers.province', 'customers.city', 'customers.district', 'customers.sub_district', 'products', 'status']);

            return response()->json([
                'success' => true,
                'message' => 'Lead updated successfully',
                'data' => $this->formatLeadDetail($lead)
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return $this->handleError($e, 'update lead', ['id' => $id]);
        }
    }

    /**
     * Update lead status
     */
    public function updateStatus(Request $request, string $id): JsonResponse
    {
        try {
            // Validate UUID fields first
            $validation = $this->validateUuid($id, 'Lead ID');
            if ($validation) return $validation;

            $validation = $this->validateUuid($request->status_id, 'Status ID');
            if ($validation) return $validation;

            $validator = Validator::make($request->all(), [
                'status_id' => 'required|exists:statuses,id'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $lead = Lead::with('status')->find($id);

            if (!$lead) {
                return response()->json([
                    'success' => false,
                    'message' => 'Lead not found'
                ], 404);
            }

            // Check if current status is Converted
            if ($lead->status->code === 'CONVERTED') {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot update status of a Converted lead'
                ], 400);
            }

            // Check if new status is Converted and validate business rules
            $newStatus = Status::find($request->status_id);
            if ($newStatus && $newStatus->code === 'CONVERTED') {
                // Add any additional validation for converting a lead
                // For example, check if all required information is complete
            }

            $lead->status_id = $request->status_id;
            $lead->save();


            return response()->json([
                'success' => true,
                'message' => 'Lead status updated successfully',
                'data' => []
            ], 200);

        } catch (\Exception $e) {
            return $this->handleError($e, 'update lead status', ['id' => $id, 'status_id' => $request->status_id]);
        }
    }

    /**
     * Remove the specified lead
     */
    public function destroy(string $id): JsonResponse
    {
        try {
            // Validate UUID format before querying DB
            $validation = $this->validateUuid($id, 'Lead ID');
            if ($validation) return $validation;

            $lead = Lead::with('status')->find($id);

            if (!$lead) {
                return response()->json([
                    'success' => false,
                    'message' => 'Lead not found'
                ], 404);
            }

            /*if ($lead->status->code === 'CONVERTED') {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot delete lead with Converted status'
                ], 400);
            }*/

            DB::beginTransaction();

            // Delete related records
            LeadCustomer::where('lead_id', $lead->id)->delete();
            LeadProduct::where('lead_id', $lead->id)->delete();

            // Delete the lead
            $lead->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Lead deleted successfully'
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return $this->handleError($e, 'delete lead', ['id' => $id]);
        }
    }

    /**
     * Format lead detail response
     */

    private function formatLeadDetail(Lead $lead): array
    {
        $customer = $lead->customers->first();

        return [
            'id' => $lead->id,
            'code' => $lead->code,
            'name' => $lead->name,
            'description' => $lead->description,
            'status' => $lead->status ? $lead->status->name : null,
            'created_at' => $lead->created_at->toDateTimeString(),
            'updated_at' => $lead->updated_at->toDateTimeString(),
            'customer' => $customer ? [
                'name' => $customer->name,
                'address' => $customer->address,
                'province_code' => optional($customer->province)->code,
                'province_name' => optional($customer->province)->name,

                'city_code' => optional($customer->city)->code,
                'city_name' => optional($customer->city)->name,

                'district_code' => optional($customer->district)->code,
                'district_name' => optional($customer->district)->name,

                'sub_district_code' => optional($customer->sub_district)->code,
                'sub_district_name' => optional($customer->sub_district)->name,

                'postal_code' => $customer->postal_code,
                'phone_numbers' => $customer->customer_phones->pluck('phone_number')->toArray(),
            ] : null,
            'products' => $lead->products->map(function ($product) {
                return [
                    'code' => $product->code,
                    'name' => $product->name,
                    'price' => $product->price,
                ];
            })->toArray(),
            'created_by' => $lead->user ? [
                'name' => $lead->user->name,
                'email' => $lead->user->email,
            ] : null,
        ];
    }
}
