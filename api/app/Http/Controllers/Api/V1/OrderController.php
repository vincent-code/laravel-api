<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\IndexOrderRequest;
use App\Http\Requests\Api\V1\StoreOrderRequest;
use App\Http\Requests\Api\V1\UpdateOrderStatusRequest;
use App\Http\Resources\Api\V1\OrderResource;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class OrderController extends Controller
{
    /**
     * Получает список заказов.
     *
     * Поддерживает фильтрацию и поиск через query-параметры. Order::scopeFilter()
     *
     * @param IndexOrderRequest $request
     * @return JsonResponse
     */
    public function index(IndexOrderRequest $request): JsonResponse
    {
        $orders = Order::query()
            ->with(['customer', 'items.product'])
            ->filter($request->filters())
            ->paginate($request->perPage());

        return OrderResource::collection($orders)
            ->response()
            ->setStatusCode(Response::HTTP_OK);
    }

    /**
     * Создает новый заказ.
     *
     * Бизнес-логика создания заказа находится в сервисном слое:
     * OrderService::create
     *
     * @param StoreOrderRequest $request
     * @param OrderService $service
     * @return JsonResponse
     */
    public function store(
        StoreOrderRequest $request,
        OrderService $service
    ): JsonResponse {
        $order = $service->create($request->toDto());

        return OrderResource::make($order->load(['customer', 'items.product']))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * Получает заказ по id
     *
     * @param string $orderId
     * @return JsonResponse
     */
    public function show(string $orderId): JsonResponse
    {
        $order = Order::with(['customer', 'items.product'])->findOrFail($orderId);

        return OrderResource::make($order)
            ->response()
            ->setStatusCode(Response::HTTP_OK);
    }

    /**
     * Изменяет статус заказа.
     *
     * Бизнес-логика смены статуса заказа находится в сервисном слое:
     * OrderService::changeStatus
     *
     * @param UpdateOrderStatusRequest $request
     * @param OrderService $service
     * @param int $orderId
     * @return JsonResponse
     * @throws \Illuminate\Validation\ValidationException
     */
    public function updateStatus(
        UpdateOrderStatusRequest $request,
        OrderService $service,
        int $orderId
    ): JsonResponse {
        $order = $service->changeStatus($request->toDto($orderId));

        return OrderResource::make($order->load(['customer', 'items.product']))
            ->response()
            ->setStatusCode(Response::HTTP_OK);
    }
}
