<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\OrderImportRequest;
use App\Services\Order\OrderImportService;
use App\Traits\ApiResponse;
use Illuminate\Support\Facades\Log;

class OrderImportController extends Controller
{
    use ApiResponse;

    protected OrderImportService $importService;

    public function __construct(OrderImportService $importService)
    {
        $this->importService = $importService;
    }

    /**
     * @OA\Post(
     *     path="/api/orders/import",
     *     summary="匯入訂單資料",
     *     tags={"Orders Import"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(
     *                 @OA\Property(
     *                     property="channel",
     *                     type="string",
     *                     enum={"amazon", "hktvmall", "momo"}
     *                 ),
     *                 @OA\Property(
     *                     description="訂單檔案（CSV / JSON）",
     *                     property="file",
     *                     type="string",
     *                     format="binary"
     *                 ),
     *                 required={"channel", "file"}
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="匯入完成，回傳成功與失敗筆數"
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="檔案格式錯誤"
     *     )
     * )
     */
    public function import(OrderImportRequest $request)
    {
        try {
            $channel = $request->input('channel');
            $json    = json_decode($request->file('file')->get(), true);

            $this->importService->import($channel, $json);

            return $this->sendSuccessResponse(message: 'Import successful');
        } catch (\Throwable $e) {
            Log::error('An exception occurred: ' . $e->getMessage(), [
                'file'  => $e->getFile(),
                'line'  => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);
            return $this->sendFailedResponse(
                500,
                'Import failed',
                ['exception' => $e->getMessage()]
            );
        }
    }
}
