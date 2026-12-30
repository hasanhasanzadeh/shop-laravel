<?php
namespace App\Helpers;

use Illuminate\Http\JsonResponse;

class ApiResponse{
    public static function success($data = [],string $message = 'success',int $status = 200): JsonResponse
    {
        return response()->json([
            'status' => true,
            'data' => $data,
            'message' => $message,
        ],$status);
    }

    public static function error(string $message = 'error',int $status = 400, $errors = null): JsonResponse
    {
        return response()->json([
            'status' => false,
            'errors' => $errors,
            'message' => $message,
        ],$status);
    }

}
