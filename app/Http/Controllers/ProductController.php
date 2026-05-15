<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\ProductService;
use Illuminate\Http\JsonResponse;

class ProductController extends Controller
{
    public function __construct(private readonly ProductService $service) {}

    public function detail(string $id): JsonResponse
    {
        $product = $this->service->getProduct($id);

        return response()->json($product);  // Product implements JsonSerializable
    }
}
