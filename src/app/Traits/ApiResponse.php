<?php
namespace App\Traits;

use Illuminate\Pagination\LengthAwarePaginator;

trait ApiResponse
{
    protected function sendSuccessResponse(
        int $code = 200,
        string $message = 'Success',
        mixed $data = []
    ) {
        return response()->json([
            'status'  => true,
            'message' => $message,
            'data'    => $data,
        ], $code);
    }

    protected function sendPaginatedResponse(
        LengthAwarePaginator $paginator,
        int $code = 200,
        string $message = 'Success',
        mixed $data = []
    ) {
        return response()->json([
            'status'  => true,
            'message' => $message,
            'data'    => $data,
            'meta'    => [
                'current_page' => $paginator->currentPage(),
                'last_page'    => $paginator->lastPage(),
                'per_page'     => $paginator->perPage(),
                'total'        => $paginator->total(),
            ],
        ], $code);
    }

    protected function sendFailedResponse(
        int $code = 400,
        string $message = 'Error',
        mixed $data = []
    ) {
        return response()->json([
            'status'  => false,
            'message' => $message,
            'errors'  => $data,
        ], $code);
    }
}
