<?php

namespace App\Support;

use Illuminate\Http\JsonResponse;

class ApiFormat
{
    private static function meta(): array
    {
        return [
            'student' => config('lab.slug'),
            'lesson' => config('lab.code'),
        ];
    }

    public static function success(mixed $data, int $status = 200, array $extra = []): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $data,
            'meta' => array_merge(self::meta(), $extra),
        ], $status, [], JSON_UNESCAPED_UNICODE);
    }

    public static function error(string $message, int $status, array $fields = []): JsonResponse
    {
        $body = [
            'success' => false,
            'error' => ['code' => $status, 'message' => $message],
            'meta' => self::meta(),
        ];
        if ($status === 422) {
            $body['errors'] = (object) $fields;
        }

        return response()->json($body, $status, [], JSON_UNESCAPED_UNICODE);
    }
}
