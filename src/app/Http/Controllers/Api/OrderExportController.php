<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\OrderFilterRequest;
use App\Services\Order\OrderService;
use Illuminate\Support\Facades\Response;

class OrderExportController extends Controller
{
    protected OrderService $orderService;

    public function __construct(OrderService $orderService)
    {
        $this->orderService = $orderService;
    }

    /**
     * @OA\Get(
     *     path="/api/orders/export",
     *     summary="匯出訂單資料",
     *     tags={"Orders Export"},
     *     @OA\Parameter(
     *         name="format",
     *         in="query",
     *         required=false,
     *         description="匯出格式（json, csv）",
     *         @OA\Schema(
     *           type="string",
     *           enum={"json", "csv"}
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
     *         description="匯出檔案下載"
     *     )
     * )
     */
    public function export(OrderFilterRequest $request)
    {
        list($callback, $headers) = $this->orderService->exportOrder($request);
        return Response::stream($callback, headers: $headers);
    }
}
