<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\OrderFilterRequest;
use App\Http\Requests\OrderRequest;
use App\Http\Resources\OrderResource;
use App\Services\Order\OrderService;
use App\Traits\ApiResponse;

class OrderController extends Controller
{
    use ApiResponse;

    protected OrderService $orderService;

    public function __construct(OrderService $orderService)
    {
        $this->orderService = $orderService;
    }

    /**
     * @OA\Get(
     *     path="/api/orders",
     *     summary="取得訂單列表",
     *     tags={"Orders"},
     *     @OA\Parameter(
     *         name="page",
     *         in="query",
     *         description="分頁頁碼",
     *         required=false,
     *         @OA\Schema(
     *           type="integer"
     *         )
     *     ),
     *     @OA\Parameter(
     *         name="channel_id",
     *         in="query",
     *         description="銷售渠道 id，1: momo，2: amazon，3: hktvmail",
     *         required=false,
     *         @OA\Schema(
     *           type="integer",
     *           enum={1, 2, 3}
     *         )
     *     ),
     *     @OA\Parameter(
     *         name="recipient_name",
     *         in="query",
     *         description="收件人名稱",
     *         required=false,
     *         @OA\Schema(
     *           type="string"
     *         )
     *     ),
     *     @OA\Parameter(
     *         name="order_date_from",
     *         in="query",
     *         description="搜尋訂單日期（起始日）",
     *         required=false,
     *         @OA\Schema(
     *           type="string",
     *           format="date",
     *           example="2025-08-02"
     *         )
     *     ),
     *     @OA\Parameter(
     *         name="order_date_to",
     *         in="query",
     *         description="搜尋訂單日期（結束日）",
     *         required=false,
     *         @OA\Schema(
     *           type="string",
     *           format="date",
     *           example="2025-08-06"
     *         )
     *     ),
     *     @OA\Parameter(
     *         name="status",
     *         in="query",
     *         description="訂單中的出貨單帶有特定狀態",
     *         required=false,
     *         @OA\Schema(
     *           type="string",
     *           enum={"pending", "shipped", "cancelled"}
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="成功取得訂單列表"
     *     )
     * )
     */
    public function index(OrderFilterRequest $request)
    {
        $orders = $this->orderService->getOrders($request);
        return $this->sendPaginatedResponse($orders, data: OrderResource::collection($orders));
    }

    /**
     * @OA\Get(
     *     path="/api/orders/{id}",
     *     summary="取得單筆訂單資訊",
     *     tags={"Orders"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="訂單 ID",
     *         @OA\Schema(
     *           type="integer"
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="成功取得訂單"
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="找不到訂單"
     *     )
     * )
     */
    public function show(int $id)
    {
        $order = $this->orderService->getOrderByid($id);
        return $this->sendSuccessResponse(data: new OrderResource($order));
    }

    /**
     * @OA\Post(
     *     path="/api/orders",
     *     summary="建立訂單",
     *     tags={"Orders"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(
     *               property="channel_id",
     *               type="integer",
     *               enum={1, 2, 3}
     *             ),
     *             @OA\Property(
     *               property="order_number",
     *               type="string"
     *             ),
     *             @OA\Property(
     *               property="order_date",
     *               type="string",
     *               format="date-time"
     *             ),
     *             @OA\Property(
     *                 property="recipient",
     *                 type="object",
     *                 @OA\Property(
     *                   property="name",
     *                   type="string"
     *                 ),
     *                 @OA\Property(
     *                   property="phone",
     *                   type="string"
     *                 ),
     *                 @OA\Property(
     *                   property="address",
     *                   type="string"
     *                 ),
     *             ),
     *             @OA\Property(
     *                 property="shipments",
     *                 type="array",
     *                 @OA\Items(
     *                     type="object",
     *                     @OA\Property(
     *                       property="shipment_number",
     *                       type="string"
     *                     ),
     *                     @OA\Property(
     *                       property="status",
     *                       type="string",
     *                       enum={"pending", "shipped", "cancelled"}
     *                     ),
     *                     @OA\Property(
     *                         property="items",
     *                         type="array",
     *                         @OA\Items(
     *                             @OA\Property(
     *                               property="product_name",
     *                               type="string"
     *                             ),
     *                             @OA\Property(
     *                               property="sku",
     *                               type="string"
     *                             ),
     *                             @OA\Property(
     *                               property="quantity",
     *                               type="integer"
     *                             ),
     *                             @OA\Property(
     *                               property="unit_price",
     *                               type="number",
     *                               format="float"
     *                             )
     *                         )
     *                     )
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="訂單建立成功"
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="驗證失敗"
     *     )
     * )
     */
    public function store(OrderRequest $request)
    {
        $order = $this->orderService->createOrder($request->validated());
        return $this->sendSuccessResponse(201, 'Order created', new OrderResource($order));
    }

    /**
     * @OA\Put(
     *     path="/api/orders/{id}",
     *     summary="更新訂單",
     *     tags={"Orders"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(
     *           type="integer"
     *         )
     *     ),
     *         @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(
     *               property="channel_id",
     *               type="integer",
     *               enum={1, 2, 3}
     *             ),
     *             @OA\Property(
     *               property="order_number",
     *               type="string"
     *             ),
     *             @OA\Property(
     *               property="order_date",
     *               type="string",
     *               format="date-time"
     *             ),
     *             @OA\Property(
     *                 property="recipient",
     *                 type="object",
     *                 @OA\Property(
     *                   property="name",
     *                   type="string"
     *                 ),
     *                 @OA\Property(
     *                   property="phone",
     *                   type="string"
     *                 ),
     *                 @OA\Property(
     *                   property="address",
     *                   type="string"
     *                 ),
     *             ),
     *             @OA\Property(
     *                 property="shipments",
     *                 type="array",
     *                 @OA\Items(
     *                     type="object",
     *                     @OA\Property(
     *                       property="shipment_number",
     *                       type="string"
     *                     ),
     *                     @OA\Property(
     *                       property="status",
     *                       type="string",
     *                       enum={"pending", "shipped", "cancelled"}
     *                     ),
     *                     @OA\Property(
     *                         property="items",
     *                         type="array",
     *                         @OA\Items(
     *                             @OA\Property(
     *                               property="product_name",
     *                               type="string"
     *                             ),
     *                             @OA\Property(
     *                               property="sku",
     *                               type="string"
     *                             ),
     *                             @OA\Property(
     *                               property="quantity",
     *                               type="integer"
     *                             ),
     *                             @OA\Property(
     *                               property="unit_price",
     *                               type="number",
     *                               format="float"
     *                             )
     *                         )
     *                     )
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="訂單更新成功"
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="找不到訂單"
     *     )
     * )
     */
    public function update(OrderRequest $request, int $id)
    {
        $order = $this->orderService->updateOrder($id, $request->validated());
        return $this->sendSuccessResponse(data: new OrderResource($order), message: 'Order updated');
    }

    /**
     * @OA\Delete(
     *     path="/api/orders/{id}",
     *     summary="刪除訂單（軟刪除）",
     *     tags={"Orders"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=204,
     *         description="刪除成功"
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="找不到訂單"
     *     )
     * )
     */
    public function destroy(int $id)
    {
        $this->orderService->deleteOrderByid($id);
        return $this->sendSuccessResponse(code: 204);
    }
}
