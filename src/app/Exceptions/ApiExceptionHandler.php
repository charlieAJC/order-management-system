<?php
namespace App\Exceptions;

use App\Traits\ApiResponse;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

class ApiExceptionHandler
{
    use ApiResponse;

    public function handle(Throwable $e)
    {
        Log::error($e->getMessage(), [
            'exception' => $e,
            'trace'     => $e->getTraceAsString(),
        ]);

        if ($e instanceof ValidationException) {
            return $this->sendFailedResponse(
                422,
                'Validation failed',
                $e->errors()
            );
        }

        if ($e instanceof ModelNotFoundException) {
            return $this->sendFailedResponse(
                404,
                'Resource not found'
            );
        }

        if ($e instanceof NotFoundHttpException) {
            return $this->sendFailedResponse(
                404,
                'Endpoint not found'
            );
        }

        return $this->sendFailedResponse(
            method_exists($e, 'getStatusCode') ? $e->getStatusCode() : 500,
            $e->getMessage() ?: 'Server error',
        );
    }
}
