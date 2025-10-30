<?php

use Dedoc\Scramble\Http\Middleware\RestrictedDocsAccess;

return [

    /*
    |--------------------------------------------------------------------------
    | API Path
    |--------------------------------------------------------------------------
    |
    | Your API path. By default, all routes starting with this path will be
    | added to the docs. If you need to change this behavior, you can add
    | your custom routes resolver using `Scramble::routes()`.
    |
    */

    'api_path' => 'api',

    /*
    |--------------------------------------------------------------------------
    | API Domain
    |--------------------------------------------------------------------------
    |
    | Your API domain. By default, app domain is used. This is also a part
    | of the default API routes matcher, so when implementing your own,
    | make sure you use this config if needed.
    |
    */

    'api_domain' => null,

    /*
    |--------------------------------------------------------------------------
    | API Info
    |--------------------------------------------------------------------------
    |
    | API version and description rendered on the home page of the API
    | documentation.
    |
    */

    'info' => [
        'version' => env('API_VERSION', '1.0.0'),
        'description' => <<<'DOC'
# FollowPlus API Documentation

FollowPlus 是一个基于 Laravel 的 API 后端项目，用于支撑跟单交易、邀请奖励、资产管理等业务功能。

## 认证方式

所有需要认证的接口都需要在请求头中携带 JWT Token：

```
Authorization: Bearer {your_token}
```

## 主要功能模块

- **认证管理**: 用户注册、登录、登出、刷新 Token
- **资产管理**: 账户查询、充值、提现
- **跟单交易**: 跟单窗口查询、创建跟单订单
- **邀请系统**: 邀请统计、团队管理、邀请码生成
- **KYC 认证**: 文件上传、状态查询
DOC,
    ],

    /*
    |--------------------------------------------------------------------------
    | Servers
    |--------------------------------------------------------------------------
    |
    | The list of servers of the API. By default (when `null`), server URL
    | will be created from `scramble.api_path` and `scramble.api_domain`
    | config variables.
    |
    */

    'servers' => [
        'Local' => env('APP_URL', 'http://localhost').'/api',
        'Production' => env('APP_URL', 'https://api.example.com').'/api',
    ],

    /*
    |--------------------------------------------------------------------------
    | Middleware
    |--------------------------------------------------------------------------
    |
    | Middleware applied to the documentation routes.
    |
    */

    'middleware' => [
        'web',
        // RestrictedDocsAccess::class, // Uncomment to restrict access
    ],

    /*
    |--------------------------------------------------------------------------
    | Extensions
    |--------------------------------------------------------------------------
    |
    | Additional extensions configuration.
    |
    */

    'extensions' => [],

];

