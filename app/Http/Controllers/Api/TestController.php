<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use OpenApi\Attributes as OA;use App\Models\User;

#[OA\Info(
    version: "1.0.0",
    title: "Datta Meghe Backend API",
    description: "API Documentation"
)]
#[OA\Server(
    url: "http://127.0.0.1:8000",
    description: "Local Server"
)]class TestController extends Controller
{
    #[OA\Get(
        path: "/api/test",
        summary: "Test API",
        responses: [
            new OA\Response(
                response: 200,
                description: "List of users"
            )
        ]
    )]
    public function index()
    {
        return response()->json(User::all());
    }
}