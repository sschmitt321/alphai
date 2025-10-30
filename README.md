# FollowPlus Laravel API 后端

## 项目概述

FollowPlus 是一个基于 Laravel 11 的 API 后端项目，用于支撑跟单交易、邀请奖励、资产管理等业务功能。

## 技术栈

- **框架**: Laravel 12 (实际版本，兼容 Laravel 11 API)
- **PHP**: 8.2+
- **数据库**: MySQL 8.0
- **缓存/队列**: Redis 7
- **认证**: JWT (tymon/jwt-auth)
- **精确计算**: Brick\Math (通过 App\Support\Decimal 封装)
- **存储**: S3 兼容存储 (用于 KYC 图片)

## 项目结构

```
app/
  Domain/
    Entities/          # 领域实体
      User.php
    Repositories/      # 仓储接口
  Services/            # 业务服务层
    Assets/            # 资产管理服务
    Follow/            # 跟单服务
    Referral/          # 邀请服务
    Reward/            # 奖励服务
    Kyc/               # KYC 服务
    Market/            # 行情服务
  Http/
    Controllers/Api/V1/  # API 控制器
    Middleware/          # 中间件
    Requests/            # 表单请求验证
    Resources/           # API 资源转换
  Models/              # Eloquent 模型
  Support/             # 辅助类
    Decimal.php        # 精确计算封装
config/
  follow.php          # 跟单配置
  referral.php        # 邀请配置
  withdraw.php        # 提现配置
  market.php          # 行情配置
database/
  migrations/         # 数据库迁移
```

## 已完成的工作

### ✅ 基础设施
- [x] Laravel 项目初始化
- [x] JWT 认证配置
- [x] DDD 目录结构搭建
- [x] Decimal 精确计算类封装
- [x] 配置文件创建（follow, referral, withdraw, market）

### ✅ 数据库设计
- [x] users 表（包含邀请关系字段）
- [x] accounts 表（账户余额）
- [x] ledger_entries 表（账本记录）
- [x] follow_windows 表（跟单窗口）
- [x] follow_orders 表（跟单订单）
- [x] follow_quotas 表（跟单名额）
- [x] invite_tokens 表（邀请码）
- [x] ref_stats 表（邀请统计）
- [x] ref_rewards 表（邀请奖励）
- [x] user_profit_summary 表（用户利润汇总）
- [x] withdrawals 表（提现记录）
- [x] kyc_submissions 表（KYC 提交）

### ✅ 模型层
- [x] User Entity (Domain 层)
- [x] 所有核心 Eloquent 模型

### ✅ 服务层
- [x] AssetsService（资产管理服务）
- [x] ReferralService（邀请服务）

### ✅ API 层
- [x] AuthController（注册/登录）
- [x] API 路由定义

## 待完成的工作

### ⏳ 服务层
- [ ] FollowService（跟单业务逻辑）
- [ ] FollowQuotaService（名额管理）
- [ ] RewardService（奖励发放）
- [ ] WithdrawService（提现业务）
- [ ] MarketService（行情数据）

### ⏳ 控制器层
- [ ] AssetsController（资产相关接口）
- [ ] FollowController（跟单相关接口）
- [ ] ReferralController（邀请相关接口）
- [ ] WithdrawController（提现相关接口）
- [ ] MarketController（行情相关接口）
- [ ] KycController（KYC 相关接口）

### ⏳ 中间件
- [ ] JwtAuth（JWT 认证，需配置）
- [ ] Idempotency（幂等性保证）
- [ ] RateLimit（限流）
- [ ] DecimalCast（Decimal 类型转换）

### ⏳ 定时任务
- [ ] 每日 00:05：生成跟单窗口
- [ ] 每日 00:05：分红派发
- [ ] 每分钟：邀请码过期扫描
- [ ] 每日 08:00：新人次日彩金发放

### ⏳ 队列任务
- [ ] 窗口结算任务
- [ ] 奖励发放任务
- [ ] 等级升级任务

### ⏳ 测试
- [ ] 单元测试
- [ ] 功能测试
- [ ] 账本守恒验证
- [ ] 幂等性验证

## 环境配置

### 环境变量

创建 `.env` 文件并配置以下变量：

```env
APP_NAME=FollowPlus
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=follow_plus
DB_USERNAME=root
DB_PASSWORD=secret

REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

QUEUE_CONNECTION=redis

JWT_SECRET=your-secret-key
JWT_TTL=15
JWT_REFRESH_TTL=43200

FILESYSTEM_DISK=s3
AWS_ACCESS_KEY_ID=
AWS_SECRET_ACCESS_KEY=
AWS_DEFAULT_REGION=ap-southeast-1
AWS_BUCKET=
AWS_URL=

WITHDRAW_FEE_RATE_OLD=0.10
NEWBIE_DEDUCTION_ENABLE=true
```

### 安装步骤

1. **安装依赖**
```bash
composer install
```

2. **生成应用密钥**
```bash
php artisan key:generate
```

3. **生成 JWT 密钥**
```bash
php artisan jwt:secret
```

4. **运行迁移**
```bash
php artisan migrate
```

5. **运行种子数据**（待创建）
```bash
php artisan db:seed
```

## API 端点

### 公开接口
- `POST /api/v1/register` - 用户注册
- `POST /api/v1/login` - 用户登录

### 需要认证的接口
- `POST /api/v1/logout` - 登出
- `POST /api/v1/refresh` - 刷新 Token
- `GET /api/v1/me` - 获取当前用户信息
- `GET /api/v1/assets` - 获取资产列表
- `POST /api/v1/assets/deposit` - 充值
- `POST /api/v1/assets/withdraw` - 提现
- `GET /api/v1/market/pairs` - 获取交易对列表
- `GET /api/v1/follow/windows` - 获取跟单窗口
- `POST /api/v1/follow/orders` - 创建跟单订单
- `GET /api/v1/follow/orders` - 获取跟单订单列表
- `GET /api/v1/referral/stats` - 获取邀请统计
- `GET /api/v1/referral/team` - 获取团队列表
- `GET /api/v1/referral/invite-code` - 获取邀请码
- `POST /api/v1/kyc/upload` - 上传 KYC 文件
- `GET /api/v1/kyc/status` - 获取 KYC 状态

## 核心业务规则

### 注册/登录
- 邮箱 + 密码（Argon2id 加密）
- 注册时可带 `invite_code` 绑定邀请人

### 跟单名额
- 每日 2 次基础名额（13:00 / 20:00）
- 新人第 2~6 天每日 +4 次加餐
- 上级加餐逻辑：下线资产≥邀请者 30% 时触发

### 下单与结算
- 跟单码有效期内可下单
- 金额 = 当前总资产的 1%
- 利润 = 1% × reward_rate (0.50~0.60)

### 推荐奖励
- 推荐人 10%
- 通知管理员 5%，否则上级 5%
- 被推荐人次日 10%

### 等级与分红
| 等级 | 条件 | 一次性奖励 | 分红 |
|------|------|-------------|------|
| L1 | 直邀≥3 | 本人50U+上级50U | 0.5% |
| L2 | 直邀≥5&团队≥20 | 本人200U | 1% |
| L3 | 直邀≥8&团队≥50 | 本人500U | 1.5% |
| L4 | 直邀≥15&团队≥200 | 本人1500U | 2% |
| L5 | 直邀≥20&团队≥500 | 本人3000U | 2.5% |

### 提现规则
- 新人：仅保留固定跟单奖励，扣除所有彩金和10%手续费
- 老人：仅收手续费
- 新人提现 → 邀请者彩金没收

## 开发规范

### 代码风格
- 使用 Laravel Pint 进行代码格式化
- 遵循 PSR-12 编码标准

### 提交规范
使用约定式提交格式：
```
feat(follow): settle window batch
fix(assets): fix balance calculation
docs(readme): update installation steps
```

## 注意事项

1. **金额计算**：所有金额计算必须使用 `App\Support\Decimal`，严禁使用浮点运算
2. **时区处理**：数据库存储 UTC，接口返回按客户端时区/Asia/Shanghai
3. **幂等性**：关键操作必须支持幂等性
4. **事务**：涉及金额的操作必须在数据库事务中执行

## 下一步计划

1. 完成剩余服务层实现
2. 完成所有控制器实现
3. 实现中间件
4. 实现定时任务和队列
5. 编写测试用例
6. 创建种子数据

## 许可证

MIT License
