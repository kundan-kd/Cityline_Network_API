<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class BaseController extends Controller
{
    public function sendResponse($result, $message): JsonResponse
    {
        $response = [
            'status' => true,
            'data' => $result,
            'message' => $message
        ];
        return response()->json($response, 200);
    }
    public function sendError($error, $errorMessage = [], $code = 200):JsonResponse
    {
        $response = [
            'status' => false,
            'message' => $error
        ];
        if(!empty($errorMessage)){
            $response['data'] = $errorMessage;
        }
        return response()->json($error, $code);
    }
}
