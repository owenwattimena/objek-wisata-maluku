<?php

namespace App\Helpers;

class ApiResponse
{
    public static function success($message = 'Success', $data = [], $meta = [], $status = 200)
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
            'meta' => array_merge([
                'timestamp' => now()->toIso8601String(),
                'version' => '1.0'
            ], $meta),
            'errors' => null
        ], $status);
    }

    public static function error($message = 'Something went wrong', $errors = [], $status = 400, $meta = [])
    {
        $errors = [
            [
                'field' => null,
                'message' => $message,
                'code' => $code ?? 'GENERAL_ERROR'
            ]
        ];
        return response()->json([
            'success' => false,
            'message' => $message,
            'data' => null,
            'meta' => array_merge([
                'timestamp' => now()->toIso8601String(),
                'version' => '1.0'
            ], $meta),
            'errors' => $errors
        ], $status);
    }
}
