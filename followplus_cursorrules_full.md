# FollowPlus（Laravel API 后端）cursorrules 完整版

## 项目目标
支撑「注册/登录、资产/充提/闪兑/划转、行情列表、跟单流程、邀请与层级、系统页、身份认证」静态前端的全部数据接口与业务规则。

---

## 0) 技术栈与约束

- Laravel 11（PHP 8.2+）、MySQL 8.0、Redis 7、Nginx  
- 队列：Redis（Supervisor 常驻）  
- 存储：S3 兼容（KYC 图片）  
- 身份：JWT（access 15min / refresh 30d）  
- 金额：BCMath/Decimal，严禁浮点运算  
- 时区：数据库 UTC；接口按客户端时区/Asia/Shanghai 或 Asia/Singapore 返回  
- 风格：DDD-ish 分层（Domain / Services / Infra / API），严格单一职责 + 幂等  

---

## 1) 目录结构（Cursor 生成）

```plaintext
app/
  Domain/
    Entities/
    Repositories/
  Services/
    Assets/
    Follow/
    Referral/
    Reward/
    Kyc/
    Market/
  Http/
    Controllers/Api/V1/
    Middleware/
    Requests/
    Resources/
  Policies/
  Events/ Listeners/
  Jobs/
  Rules/
  Support/
config/
  follow.php
  referral.php
  withdraw.php
  market.php
database/
  migrations/
  seeders/
routes/
  api.php
tests/
  Feature/
  Unit/
```

---

## 2) 环境变量（.env）

```dotenv
APP_NAME=FollowPlus
APP_ENV=local
APP_KEY=base64:{{cursor生成}}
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

JWT_SECRET={{cursor生成}}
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

---

## 3) 业务数据模型（Eloquent 模型与迁移清单）

列出所有主要表（users、accounts、ledger_entries、follow_windows、invite_tokens、follow_orders、ref_stats、ref_rewards 等），说明字段及索引命名约定（`2025_10_27_000001_create_users_table.php` 等）。

---

## 4) 核心业务规则

### 注册/登录
- 邮箱 + 密码（Argon2id）
- 忘记密码 → 工单提示

### 邀请绑定
- 注册时可带 `invite_code`，一经绑定不可修改（除断链）

### 新人 vs 老人
- 老人 = 注册 ≥3 个月 且直邀 ≥1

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

### 断链逻辑
- 下线提现完成 → 解除绑定 → 团队人数减少

### 提现规则
- 新人：仅保留固定跟单奖励，扣除所有彩金和10%手续费
- 老人：仅收手续费
- 新人提现 → 邀请者彩金没收

---

## 5) API 契约（OpenAPI 摘要）

完整 OpenAPI 3.0.3 结构：注册、登录、资产、行情、跟单、邀请、提现等全部路径定义。

---

## 6) 服务层职责与关键方法（伪代码）

详细列出每个 Service 的职责与方法签名：  
AssetsService、FollowService、FollowQuotaService、ReferralService、RewardService、WithdrawService。

---

## 7) 计划任务 / 队列（app/Console/Kernel.php）

- 每日 00:05：生成窗口、分红派发  
- 每分钟：邀请码过期扫描  
- 每日 08:00：新人次日彩金发放  

---

## 8) 中间件与横切关注点

- Idempotency、JwtAuth、RateLimit、DecimalCast、Clock。

---

## 9) 管理后台

- 用户锁定/解锁、入金审核、提现审批、窗体管理、公告管理。

---

## 10) 种子数据（database/seeders）

- 基础交易对、管理员账号、演示数据、加餐示例。

---

## 11) 测试与验收（Definition of Done）

列出 8 条必须通过的测试与验收标准，包括账本守恒、幂等验证、奖励发放正确性、断链验证等。

---

## 12) 代码风格与提交

- 使用 PHP-CS-Fixer、Larastan、Pest。  
- 提交规范：`feat(follow): settle window batch`。

---

## 13) 快速脚本（Makefile / Composer）

```bash
make init
make migrate
make seed
make queue
make scheduler
make test
```

---

## 14) 首批任务分解

列出 10 个阶段任务（脚手架 → 资产 → 行情 → 邀请 → 跟单 → 奖励 → 提现 → 断链 → 后台 → 测试）。

---

## 附录：关键伪代码

```php
// 跟单利润计算
$sum = $assets->getTotalBalance($userId);
$amountBase = Decimal::mul($sum, '0.01')->round(2);
$rate = $window->rate();
$profit = Decimal::mul($amountBase, $rate)->round(2);
$ledger->credit($userId, 'contract', 'USDT', $profit, 'follow_settle', $orderId);
$summary->increaseProfit($userId, $profit);

// 新人提现计算
$sum = $summary->total($userId);
$deduct = $bonus->allBonus($userId)
    ->add($follow->extraMealProfit($userId))
    ->add($course->newbieBonus($userId));
$base = Decimal::max($sum->sub($deduct), '0');
$fee  = $base->mul('0.10')->round(2);
$withdrawable = Decimal::max($base->sub($fee), '0');
```
