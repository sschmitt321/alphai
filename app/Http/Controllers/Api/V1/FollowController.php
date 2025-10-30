<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

/**
 * Follow Controller
 * 
 * 跟单交易相关接口
 */
class FollowController extends Controller
{
    /**
     * Get follow windows list
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function windows(Request $request)
    {
        // TODO: 实现获取跟单窗口列表逻辑
        return response()->json([
            'data' => [],
        ]);
    }

    /**
     * Create follow order
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function createOrder(Request $request)
    {
        $validated = $request->validate([
            'window_id' => 'required|integer|exists:follow_windows,id',
            'follow_code' => 'required|string',
        ]);

        // TODO: 实现创建跟单订单逻辑
        return response()->json([
            'message' => 'Order created successfully',
        ], 201);
    }

    /**
     * Get user follow orders list
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function orders(Request $request)
    {
        // TODO: 实现获取跟单订单列表逻辑
        return response()->json([
            'data' => [],
        ]);
    }
}
