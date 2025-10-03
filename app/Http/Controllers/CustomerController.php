<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\CustomerPhone;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class CustomerController extends Controller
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
	 * Log error details and return safe error response
	 */
	private function handleError(\Exception $e, string $operation, array $context = []): JsonResponse
	{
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
	 * Display a listing of customers
	 */
	public function index(Request $request): JsonResponse
	{
		try {
			// Validate UUID parameters if provided
			if ($request->province_id) {
				$validation = $this->validateUuid($request->province_id, 'Province ID');
				if ($validation) return $validation;
			}

			if ($request->city_id) {
				$validation = $this->validateUuid($request->city_id, 'City ID');
				if ($validation) return $validation;
			}

			if ($request->district_id) {
				$validation = $this->validateUuid($request->district_id, 'District ID');
				if ($validation) return $validation;
			}

			if ($request->sub_district_id) {
				$validation = $this->validateUuid($request->sub_district_id, 'Sub District ID');
				if ($validation) return $validation;
			}

			$query = Customer::with([
				'customer_phones:id,customer_id,phone_number',
				'province:id,code,name',
				'city:id,code,name',
				'district:id,code,name',
				'sub_district:id,code,name,postal_code',
			])
				->select('id','name','address','province_id','city_id','district_id','sub_district_id','postal_code','created_at','updated_at');

			// Optional filters
			$query->when($request->name, fn($q) => $q->where('name', 'like', '%'.$request->name.'%'));
			$query->when($request->province_id, fn($q) => $q->where('province_id', $request->province_id));
			$query->when($request->city_id, fn($q) => $q->where('city_id', $request->city_id));
			$query->when($request->district_id, fn($q) => $q->where('district_id', $request->district_id));
			$query->when($request->sub_district_id, fn($q) => $q->where('sub_district_id', $request->sub_district_id));

			$customers = $query->get()->map(fn($c) => $this->formatCustomer($c));

			return response()->json([
				'success' => true,
				'message' => 'Customers retrieved successfully',
				'meta' => [
					'total' => $customers->count(),
				],
				'data' => $customers,
			], 200);
		} catch (\Exception $e) {
			return $this->handleError($e, 'retrieve customers');
		}
	}

	/**
	 * Store a newly created customer
	 */
	public function store(Request $request): JsonResponse
	{
		try {
			// Validate UUID fields first
			$validation = $this->validateUuid($request->province_id, 'Province ID');
			if ($validation) return $validation;

			$validation = $this->validateUuid($request->city_id, 'City ID');
			if ($validation) return $validation;

			$validation = $this->validateUuid($request->district_id, 'District ID');
			if ($validation) return $validation;

			$validation = $this->validateUuid($request->sub_district_id, 'Sub District ID');
			if ($validation) return $validation;

			$validator = Validator::make($request->all(), [
				'name' => 'required|string|max:255',
				'address' => 'nullable|string',
				'province_id' => 'required|exists:provinces,id',
				'city_id' => 'required|exists:cities,id',
				'district_id' => 'required|exists:districts,id',
				'sub_district_id' => 'required|exists:sub_districts,id',
				'postal_code' => 'nullable|string|max:20',
				'phone_numbers' => 'nullable|array',
				'phone_numbers.*' => 'string',
			]);

			if ($validator->fails()) {
				return response()->json([
					'success' => false,
					'message' => 'Validation failed',
					'errors' => $validator->errors(),
				], 422);
			}

			DB::beginTransaction();

			$customer = new Customer();
			$customer->id = (string) Str::uuid();
			$customer->name = $request->name;
			$customer->address = $request->address;
			$customer->province_id = $request->province_id;
			$customer->city_id = $request->city_id;
			$customer->district_id = $request->district_id;
			$customer->sub_district_id = $request->sub_district_id;
			$customer->postal_code = $request->postal_code;
			$customer->save();

			// Handle phone numbers
			$phones = $request->input('phone_numbers', []);
			foreach ($phones as $phone) {
				CustomerPhone::create([
					'id' => (string) Str::uuid(),
					'customer_id' => $customer->id,
					'phone_number' => $phone,
				]);
			}

			$customer->load(['customer_phones','province','city','district','sub_district']);

			DB::commit();

			return response()->json([
				'success' => true,
				'message' => 'Customer created successfully',
				'data' => $this->formatCustomer($customer),
			], 201);
		} catch (\Exception $e) {
			DB::rollBack();
			return $this->handleError($e, 'create customer');
		}
	}

	/**
	 * Display the specified customer
	 */
	public function show(string $id): JsonResponse
	{
		try {
			$customer = Customer::with([
				'customer_phones:id,customer_id,phone_number',
				'province:id,code,name',
				'city:id,code,name',
				'district:id,code,name',
				'sub_district:id,code,name,postal_code',
			])->find($id);

			if (!$customer) {
				return response()->json([
					'success' => false,
					'message' => 'Customer not found',
				], 404);
			}

			return response()->json([
				'success' => true,
				'message' => 'Customer retrieved successfully',
				'data' => $this->formatCustomer($customer),
			], 200);
		} catch (\Exception $e) {
			return response()->json([
				'success' => false,
				'message' => 'Failed to retrieve customer',
				'error' => $e->getMessage(),
			], 500);
		}
	}

	/**
	 * Update the specified customer
	 */
	public function update(Request $request, string $id): JsonResponse
	{
		$validator = Validator::make($request->all(), [
			'name' => 'sometimes|required|string|max:255',
			'address' => 'nullable|string',
			'province_id' => 'sometimes|required|exists:provinces,id',
			'city_id' => 'sometimes|required|exists:cities,id',
			'district_id' => 'sometimes|required|exists:districts,id',
			'sub_district_id' => 'sometimes|required|exists:sub_districts,id',
			'postal_code' => 'nullable|string|max:20',
			'phone_numbers' => 'nullable|array',
			'phone_numbers.*' => 'string',
		]);

		if ($validator->fails()) {
			return response()->json([
				'success' => false,
				'message' => 'Validation failed',
				'errors' => $validator->errors(),
			], 422);
		}

		try {
			$customer = Customer::find($id);
			if (!$customer) {
				return response()->json([
					'success' => false,
					'message' => 'Customer not found',
				], 404);
			}

			DB::beginTransaction();

			if ($request->has('name')) $customer->name = $request->name;
			if ($request->has('address')) $customer->address = $request->address;
			if ($request->has('province_id')) $customer->province_id = $request->province_id;
			if ($request->has('city_id')) $customer->city_id = $request->city_id;
			if ($request->has('district_id')) $customer->district_id = $request->district_id;
			if ($request->has('sub_district_id')) $customer->sub_district_id = $request->sub_district_id;
			if ($request->has('postal_code')) $customer->postal_code = $request->postal_code;
			$customer->save();

			if ($request->has('phone_numbers')) {
				CustomerPhone::where('customer_id', $customer->id)->delete();
				foreach ($request->input('phone_numbers', []) as $phone) {
					CustomerPhone::create([
						'id' => (string) Str::uuid(),
						'customer_id' => $customer->id,
						'phone_number' => $phone,
					]);
				}
			}

			DB::commit();

			$customer->load(['customer_phones','province','city','district','sub_district']);

			return response()->json([
				'success' => true,
				'message' => 'Customer updated successfully',
				'data' => $this->formatCustomer($customer),
			], 200);
		} catch (\Exception $e) {
			DB::rollBack();
			return response()->json([
				'success' => false,
				'message' => 'Failed to update customer',
				'error' => $e->getMessage(),
			], 500);
		}
	}

	/**
	 * Remove the specified customer
	 */
	public function destroy(string $id): JsonResponse
	{
		try {
			$customer = Customer::find($id);
			if (!$customer) {
				return response()->json([
					'success' => false,
					'message' => 'Customer not found',
				], 404);
			}

			DB::beginTransaction();
			// Related CustomerPhone records will be soft-deleted by cascade if configured; ensure cleanup
			CustomerPhone::where('customer_id', $customer->id)->delete();
			$customer->delete();
			DB::commit();

			return response()->json([
				'success' => true,
				'message' => 'Customer deleted successfully',
			], 200);
		} catch (\Exception $e) {
			DB::rollBack();
			return response()->json([
				'success' => false,
				'message' => 'Failed to delete customer',
				'error' => $e->getMessage(),
			], 500);
		}
	}

	private function formatCustomer(Customer $customer): array
	{
		return [
			'id' => $customer->id,
			'name' => $customer->name,
			'address' => $customer->address,
			'province' => $customer->province ? [
				'code' => $customer->province->code,
				'name' => $customer->province->name,
			] : null,
			'city' => $customer->city ? [
				'code' => $customer->city->code,
				'name' => $customer->city->name,
			] : null,
			'district' => $customer->district ? [
				'code' => $customer->district->code,
				'name' => $customer->district->name,
			] : null,
			'sub_district' => $customer->sub_district ? [
				'code' => $customer->sub_district->code,
				'name' => $customer->sub_district->name,
				'postal_code' => $customer->sub_district->postal_code,
			] : null,
			'postal_code' => $customer->postal_code,
			'phone_numbers' => $customer->customer_phones ? $customer->customer_phones->pluck('phone_number')->toArray() : [],
			'created_at' => optional($customer->created_at)->toDateTimeString(),
			'updated_at' => optional($customer->updated_at)->toDateTimeString(),
		];
	}
}


