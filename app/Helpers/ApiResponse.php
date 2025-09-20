<?php

if (!function_exists('apiSuccessResponse')) {
    function apiSuccessResponse($data = null, string $messageKey = 'Success', int $code = 200)
    {
        // Add vendor namespace if not already present
        if (!str_contains($messageKey, '::')) {
            $messageKey = 'world::' . $messageKey;
        }
        
        // Get messages in both languages
        $messages = [
            'ar' => trans($messageKey, [], 'ar'),
            'en' => trans($messageKey, [], 'en')
        ];
        
        return response()->json([
            'status' => true,
            'messages' => $messages,
            'data' => $data,
        ], $code);
    }
}

if (!function_exists('apiErrorResponse')) {
    function apiErrorResponse(string $message = 'Something went wrong', int $code = 422)
    {
        return response()->json([
            'status' => false,
            'message' => $message,
        ], $code);
    }
}
