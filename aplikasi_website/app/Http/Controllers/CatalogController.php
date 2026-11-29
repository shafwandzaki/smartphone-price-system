<?php

namespace App\Http\Controllers;

use App\Services\Ai\AiServiceException;
use App\Services\Ai\RandomForestClient;
use Illuminate\Http\JsonResponse;

class CatalogController extends Controller
{
    /** JSON katalog untuk dropdown berjenjang di form prediksi. */
    public function index(RandomForestClient $rf): JsonResponse
    {
        try {
            return response()->json($rf->catalogCached());
        } catch (AiServiceException $e) {
            return response()->json(['message' => $e->getMessage()], 503);
        }
    }
}