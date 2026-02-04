<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use OpenApi\Annotations as OA;

class TestController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/test",
     *     summary="Test API",
     *     tags={"Test"},
     *     @OA\Response(
     *         response=200,
     *         description="Swagger is working"
     *     )
     * )
     */
    public function index()
    {
        return response()->json([
            'message' => 'Swagger working'
        ]);
    }
}