<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class ProductController extends Controller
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
     * Display a listing of products
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $query = Product::query();

            // Search functionality
            if ($request->has('search') && !empty($request->search)) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%")
                      ->orWhere('code', 'LIKE', "%{$search}%");
                });
            }

            // Sort functionality
            $sortBy = $request->get('sort_by', 'created_at');
            $sortOrder = $request->get('sort_order', 'desc');
            
            $allowedSortFields = ['name', 'code', 'price', 'created_at', 'updated_at'];
            if (!in_array($sortBy, $allowedSortFields)) {
                $sortBy = 'created_at';
            }
            
            $allowedSortOrders = ['asc', 'desc'];
            if (!in_array($sortOrder, $allowedSortOrders)) {
                $sortOrder = 'desc';
            }

            $query->orderBy($sortBy, $sortOrder);

            // Pagination
            $perPage = $request->get('per_page', 15);
            $perPage = min(max($perPage, 1), 100); // Limit between 1-100

            $products = $query->paginate($perPage);

            return response()->json([
                'success' => true,
                'message' => 'Products retrieved successfully',
                'data' => $products
            ]);

        } catch (\Exception $e) {
            return $this->handleError($e, 'retrieve products');
        }
    }

    /**
     * Store a newly created product
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'code' => 'required|string|max:255|unique:products,code',
                'name' => 'required|string|max:255',
                'price' => 'required|numeric|min:0|max:999999999999.99'
            ], [
                'code.required' => 'Product code is required',
                'code.unique' => 'Product code already exists',
                'name.required' => 'Product name is required',
                'price.required' => 'Product price is required',
                'price.numeric' => 'Product price must be a number',
                'price.min' => 'Product price must be at least 0',
                'price.max' => 'Product price cannot exceed 999,999,999,999.99'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $product = Product::create([
                'id' => Str::uuid(),
                'code' => $request->code,
                'name' => $request->name,
                'price' => $request->price
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Product created successfully',
                'data' => $product
            ], 201);

        } catch (\Exception $e) {
            return $this->handleError($e, 'create product', [
                'request_data' => $request->all()
            ]);
        }
    }

    /**
     * Display the specified product
     */
    public function show(string $id): JsonResponse
    {
        try {
            // Validate UUID format
            $uuidValidation = $this->validateUuid($id, 'Product ID');
            if ($uuidValidation) {
                return $uuidValidation;
            }

            $product = Product::find($id);

            if (!$product) {
                return response()->json([
                    'success' => false,
                    'message' => 'Product not found'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Product retrieved successfully',
                'data' => $product
            ]);

        } catch (\Exception $e) {
            return $this->handleError($e, 'retrieve product', [
                'product_id' => $id
            ]);
        }
    }

    /**
     * Update the specified product
     */
    public function update(Request $request, string $id): JsonResponse
    {
        try {
            // Validate UUID format
            $uuidValidation = $this->validateUuid($id, 'Product ID');
            if ($uuidValidation) {
                return $uuidValidation;
            }

            $product = Product::find($id);

            if (!$product) {
                return response()->json([
                    'success' => false,
                    'message' => 'Product not found'
                ], 404);
            }

            $validator = Validator::make($request->all(), [
                'code' => 'required|string|max:255|unique:products,code,' . $id,
                'name' => 'required|string|max:255',
                'price' => 'required|numeric|min:0|max:999999999999.99'
            ], [
                'code.required' => 'Product code is required',
                'code.unique' => 'Product code already exists',
                'name.required' => 'Product name is required',
                'price.required' => 'Product price is required',
                'price.numeric' => 'Product price must be a number',
                'price.min' => 'Product price must be at least 0',
                'price.max' => 'Product price cannot exceed 999,999,999,999.99'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $product->update([
                'code' => $request->code,
                'name' => $request->name,
                'price' => $request->price
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Product updated successfully',
                'data' => $product
            ]);

        } catch (\Exception $e) {
            return $this->handleError($e, 'update product', [
                'product_id' => $id,
                'request_data' => $request->all()
            ]);
        }
    }

    /**
     * Remove the specified product
     */
    public function destroy(string $id): JsonResponse
    {
        try {
            // Validate UUID format
            $uuidValidation = $this->validateUuid($id, 'Product ID');
            if ($uuidValidation) {
                return $uuidValidation;
            }

            $product = Product::find($id);

            if (!$product) {
                return response()->json([
                    'success' => false,
                    'message' => 'Product not found'
                ], 404);
            }

            // Check if product is associated with any leads
            $leadCount = $product->leads()->count();
            if ($leadCount > 0) {
                return response()->json([
                    'success' => false,
                    'message' => "Cannot delete product. It is associated with {$leadCount} lead(s)."
                ], 409);
            }

            $product->delete();

            return response()->json([
                'success' => true,
                'message' => 'Product deleted successfully'
            ]);

        } catch (\Exception $e) {
            return $this->handleError($e, 'delete product', [
                'product_id' => $id
            ]);
        }
    }
}
