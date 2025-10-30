<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

/**
 * Market Controller
 * 
 * 市场行情相关接口
 */
class MarketController extends Controller
{
    /**
     * Get trading pairs list
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function pairs(Request $request)
    {
        // TODO: 实现获取交易对列表逻辑
        return response()->json([
            'data' => [],
        ]);
    }
}
