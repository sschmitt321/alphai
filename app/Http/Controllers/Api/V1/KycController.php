<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

/**
 * KYC Controller
 * 
 * KYC 认证相关接口
 */
class KycController extends Controller
{
    /**
     * Upload KYC documents
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function upload(Request $request)
    {
        $validated = $request->validate([
            'document_type' => 'required|string|in:id_card,passport,driver_license',
            'front_image' => 'required|image|max:5120',
            'back_image' => 'sometimes|image|max:5120',
        ]);

        // TODO: 实现 KYC 文件上传逻辑
        return response()->json([
            'message' => 'KYC documents uploaded successfully',
        ], 201);
    }

    /**
     * Get KYC status
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function status(Request $request)
    {
        // TODO: 实现获取 KYC 状态逻辑
        return response()->json([
            'status' => 'pending',
        ]);
    }
}
