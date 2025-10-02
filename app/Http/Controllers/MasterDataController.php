<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use App\Models\{Status, Province, City, District, SubDistrict};

class MasterDataController extends Controller
{
    protected int $cacheTtl;

    public function __construct()
    {
        // configurable via .env -> CACHE_TTL=3600
        $this->cacheTtl = config('cache.master_ttl', 3600);
    }

    /**
     * Generic response wrapper
     */
    protected function successResponse($data, string $message = 'Data retrieved successfully'): JsonResponse
    {
        return response()->json([
            'status'  => 'success',
            'message' => $message,
            'data'    => $data,
        ]);
    }

    /**
     * Generic cache wrapper
     */
    protected function getCached(string $key, \Closure $callback)
    {
        return Cache::store('redis')->remember($key, $this->cacheTtl, $callback);
    }

    /**
     * Get Status master data
     */
    public function statuses(): JsonResponse
    {
        $data = $this->getCached('master:statuses', fn() =>
            Status::query()->select(['id', 'name'])->orderBy('name')->get()
        );

        return $this->successResponse($data);
    }

    /**
     * Get Provinces master data
     */
    public function provinces(): JsonResponse
    {
        $data = $this->getCached('master:provinces', fn() =>
            Province::query()->select(['id', 'name'])->orderBy('name')->get()
        );

        return $this->successResponse($data);
    }

    /**
     * Get Cities master data
     */
    public function cities(Request $request): JsonResponse
    {
        $request->validate([
            'province_id' => 'nullable|string|exists:provinces,id',
        ]);

        $provinceId = $request->query('province_id');
        $cacheKey = $provinceId ? "master:cities:province:$provinceId" : "master:cities:all";

        $data = $this->getCached($cacheKey, function () use ($provinceId) {
            $query = City::query()->select(['id', 'name', 'province_id'])->orderBy('name');
            return $provinceId ? $query->where('province_id', $provinceId)->get() : $query->get();
        });

        return $this->successResponse($data);
    }

    /**
     * Get Districts master data
     */
    public function districts(Request $request): JsonResponse
    {
        $request->validate([
            'city_id' => 'nullable|string|exists:cities,id',
        ]);

        $cityId = $request->query('city_id');
        $cacheKey = $cityId ? "master:districts:city:$cityId" : "master:districts:all";

        $data = $this->getCached($cacheKey, function () use ($cityId) {
            $query = District::query()->select(['id', 'name', 'city_id'])->orderBy('name');
            return $cityId ? $query->where('city_id', $cityId)->get() : $query->get();
        });

        return $this->successResponse($data);
    }

    /**
     * Get SubDistricts master data
     */
    public function subDistricts(Request $request): JsonResponse
    {
        $request->validate([
            'district_id' => 'nullable|string|exists:districts,id',
        ]);

        $districtId = $request->query('district_id');
        $cacheKey = $districtId ? "master:sub_districts:district:$districtId" : "master:sub_districts:all";

        $data = $this->getCached($cacheKey, function () use ($districtId) {
            $query = SubDistrict::query()->select(['id', 'name', 'district_id'])->orderBy('name');
            return $districtId ? $query->where('district_id', $districtId)->get() : $query->get();
        });

        return $this->successResponse($data);
    }
}
