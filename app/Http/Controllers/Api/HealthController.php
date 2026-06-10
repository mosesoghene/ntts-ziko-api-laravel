<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use OpenApi\Attributes as OA;

class HealthController extends Controller
{
    #[OA\Get(
        path: "/api/health",
        summary: "Return server status",
        responses: [
            new OA\Response(
                response: 200,
                description: "Service is fully operational",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "status", type: "string", example: "ok"),
                        new OA\Property(property: "timestamp", type: "string", example: "2026-06-07T12:00:00Z"),
                        new OA\Property(property: "service", type: "string", example: "ntts-order-api")
                    ]
                )
            )
        ]
    )]
    public function check()
    {
        return response()->json([
            'status' => 'ok',
            'timestamp' => now()->toIso8601ZuluString(),
            'service' => 'ntts-order-api'
        ], 200); // Matches the strict NTTS health specification payload
    }
}
