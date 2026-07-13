<?php

declare(strict_types=1);

namespace App\Actions;

use App\Support\ApiResponse;

class ActionResponse
{
    public static function success(string $message = 'Action completed successfully'): \Illuminate\Http\JsonResponse
    {
        return ApiResponse::success(null, $message);
    }

    public static function created(string $message = 'Resource created successfully'): \Illuminate\Http\JsonResponse
    {
        return ApiResponse::success(null, $message, 201);
    }

    public static function deleted(string $message = 'Resource deleted successfully'): \Illuminate\Http\JsonResponse
    {
        return ApiResponse::success(null, $message, 200);
    }

    public static function error(string $message = 'Action failed', int $status = 400): \Illuminate\Http\JsonResponse
    {
        return ApiResponse::error($message, $status);
    }

    public static function notFound(string $message = 'Resource not found'): \Illuminate\Http\JsonResponse
    {
        return ApiResponse::error($message, 404);
    }

    public static function unauthorized(string $message = 'Unauthorized'): \Illuminate\Http\JsonResponse
    {
        return ApiResponse::error($message, 403);
    }
}