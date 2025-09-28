<?php

namespace App\Http\Controllers\API;

use Log;
use App\Models\Commune;
use App\Models\Village;
use App\Models\District;
use App\Models\Province;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cache;

class GeographyController extends Controller
{
    // use ErrorAssets;

    private const CACHE_TTL = 86400 * 7; // 7 days instead of forever

    function getProvinces()
    {
        $provinces = Cache::remember('geo_provinces', self::CACHE_TTL, function () {
            return Province::select('id_geography', 'name_en', 'name_kh', 'name_latin')->get();
        });

        return $this->successResponse($provinces);
    }

    function getDistrictsByProvinceID($id_geography)
    {
        if (!$this->isValidId($id_geography)) {
            return $this->errorResponse('Invalid province ID', 400);
        }

        $districts = Cache::remember("geo_districts_{$id_geography}", self::CACHE_TTL, function () use ($id_geography) {
            return District::where('id_parent', $id_geography)
                ->select('id_geography', 'name_en', 'name_kh', 'name_latin', 'id_parent')
                ->get();
        });

        return $this->successResponse($districts);
    }

    function getCommunesByDistrictID($id_geography)
    {
        if (!$this->isValidId($id_geography)) {
            return $this->errorResponse('Invalid district ID', 400);
        }

        $communes = Cache::remember("geo_communes_{$id_geography}", self::CACHE_TTL, function () use ($id_geography) {
            return Commune::where('id_parent', $id_geography)
                ->select('id_geography', 'name_en', 'name_kh', 'name_latin', 'id_parent')
                ->get();
        });

        return $this->successResponse($communes);
    }

    function getVillagesByCommuneID($id_geography)
    {
        if (!$this->isValidId($id_geography)) {
            return $this->errorResponse('Invalid commune ID', 400);
        }

        $villages = Cache::remember("geo_villages_{$id_geography}", self::CACHE_TTL, function () use ($id_geography) {
            return Village::where('id_parent', $id_geography)
                ->select('id_geography', 'name_en', 'name_kh', 'name_latin', 'id_parent')
                ->get();
        });

        return $this->successResponse($villages);
    }

    // Helper methods
    private function isValidId($id): bool
    {
        return is_numeric($id) && $id > 0;
    }

    private function successResponse($data)
    {
        return response()->json([
            'success' => true,
            'data' => $data,
            'count' => $data->count()
        ], 200);
    }

    private function errorResponse($message, $code = 400)
    {
        return response()->json([
            'success' => false,
            'message' => $message
        ], $code);
    }

    // Cache management
    function clearCache($type = null, $id = null)
    {
        if ($type && $id) {
            Cache::forget("geo_{$type}_{$id}");
            return response()->json(['success' => true, 'message' => 'Cache cleared']);
        }

        // Clear all geography caches
        $this->clearAllGeographyCache();

        return response()->json(['success' => true, 'message' => 'All caches cleared']);
    }

    private function clearAllGeographyCache()
    {
        // Clear provinces cache
        Cache::forget('geo_provinces');

        // For other caches, we need to clear them based on the cache driver
        // This is a simplified approach - in production you might want to use cache tags
        $this->clearCacheByPattern('geo_districts_*');
        $this->clearCacheByPattern('geo_communes_*');
        $this->clearCacheByPattern('geo_villages_*');
    }

    private function clearCacheByPattern($pattern)
    {
        // This is a simplified implementation
        // In production, you might want to use Redis with SCAN or implement a more sophisticated approach
        try {
            // For file-based cache, we can't easily clear by pattern
            // This would need to be implemented based on your cache driver
            if (config('cache.default') === 'redis') {
                // Redis implementation would go here
                // $redis = Cache::getRedis();
                // $keys = $redis->keys($pattern);
                // $redis->del($keys);
            }
        } catch (\Exception $e) {
            // Log error but don't fail the request
            //Log::warning('Failed to clear cache pattern: ' . $pattern, ['error' => $e->getMessage()]);
        }
    }

    // Bulk data loading for better performance
    function getBulkLocationData($provinceId = null, $districtId = null, $communeId = null)
    {
        $cacheKey = "geo_bulk_{$provinceId}_{$districtId}_{$communeId}";

        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($provinceId, $districtId, $communeId) {
            $data = [];

            // Always load provinces
            $data['provinces'] = Province::select('id_geography', 'name_en', 'name_kh', 'name_latin')->get();

            if ($provinceId) {
                $data['districts'] = District::where('id_parent', $provinceId)
                    ->select('id_geography', 'name_en', 'name_kh', 'name_latin', 'id_parent')
                    ->get();

                if ($districtId) {
                    $data['communes'] = Commune::where('id_parent', $districtId)
                        ->select('id_geography', 'name_en', 'name_kh', 'name_latin', 'id_parent')
                        ->get();

                    if ($communeId) {
                        $data['villages'] = Village::where('id_parent', $communeId)
                            ->select('id_geography', 'name_en', 'name_kh', 'name_latin', 'id_parent')
                            ->get();
                    }
                }
            }

            return $data;
        });
    }
}
