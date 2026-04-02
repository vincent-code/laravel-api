<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Http\Resources\Api\V1\ProductResource;
use App\Http\Requests\Api\V1\IndexProductRequest;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class ProductController extends Controller
{
    /**
     * Получает список продуктов.
     *
     * Поддерживает фильтрацию и поиск через query-параметры. Product::scopeFilter()
     *
     * @param IndexProductRequest $request
     * @return JsonResponse
     */
    public function index(IndexProductRequest $request): JsonResponse
    {
        $products = Product::query()
            ->filter([
                'category' => $request->category(),
                'search' => $request->search(),
            ])
            ->paginate($request->perPage());

        return ProductResource::collection($products)
            ->response()
            ->setStatusCode(Response::HTTP_OK);
    }
}
