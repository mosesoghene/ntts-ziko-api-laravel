<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use OpenApi\Attributes as OA;

class OrderController extends Controller
{
    #[OA\Post(
        path: "/api/orders",
        summary: "Accept order, return receipt",
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["product_name", "quantity", "unit_price"],
                properties: [
                    new OA\Property(property: "product_name", type: "string", example: "Spicy Chicken Pizza"),
                    new OA\Property(property: "quantity", type: "integer", example: 2),
                    new OA\Property(property: "unit_price", type: "number", format: "float", example: 4500.00)
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: "Receipt compiled successfully",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "status", type: "string", example: "success"),
                        new OA\Property(
                            property: "receipt",
                            type: "object",
                            properties: [
                                new OA\Property(property: "order_id", type: "string", example: "b20e0e7a-9a94-4d8b-bdbe-135ff37be005"),
                                new OA\Property(property: "product_name", type: "string", example: "Spicy Chicken Pizza"),
                                new OA\Property(property: "quantity", type: "integer", example: 2),
                                new OA\Property(property: "unit_price", type: "number", format: "float", example: 4500.00),
                                new OA\Property(property: "total", type: "number", format: "float", example: 9000.00),
                                new OA\Property(property: "currency", type: "string", example: "NGN")
                            ]
                        )
                    ]
                )
            ),
            new OA\Response(response: 400, description: "Bad input payload error structural exception")
        ]
    )]
    public function store(Request $request)
    {
        // Enforce manual validation to respond with an absolute HTTP 400 bad input code
        $validator = Validator::make($request->all(), [
            'product_name' => 'required|string',
            'quantity' => 'required|integer|min:1',
            'unit_price' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Bad Input: Missing or malformed technical data fields',
                'errors' => $validator->errors()
            ], 400);
        }

        $validated = $validator->validated();

        $quantity = (int) $validated['quantity'];
        $unitPrice = (float) $validated['unit_price'];

        // Execute rule calculation formula: total = quantity * unit_price
        $total = $quantity * $unitPrice;

        return response()->json([
            'status' => 'success',
            'receipt' => [
                'order_id' => (string) Str::uuid(), // Unique structural UUID per incoming item request
                'product_name' => $validated['product_name'],
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'total' => $total,
                'currency' => 'NGN' // Enforces exact currency structure requirements
            ]
        ], 200);
    }
}
