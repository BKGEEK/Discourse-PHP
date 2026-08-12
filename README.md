# Discourse PHP

基于 PHP (Laravel 11) 重写的现代论坛平台。本项目以经典的 [Discourse](https://www.discourse.org/) 为蓝本，使用 PHP/Laravel 技术栈从头实现，采用服务端渲染（Blade + 原生 JavaScript），URL 结构对标 Discourse 原版。

## 功能特性

### 核心论坛
- **用户系统** — 注册、登录、退出、个人资料页、密码重置
- **分类** — 层级分类体系，支持颜色标识、父子分类
- **话题与帖子** — 创建、编辑、删除话题与回复，Markdown 渲染
- **点赞与收藏** — 对话题/帖子点赞，收藏话题
- **举报** — 举报内容供管理员审核

### 权限体系
- **用户组** — 支持默认组
- **分类权限** — 可见性（公开/登录可见/指定用户组）和发帖权限控制
- **信任等级** — 5 级体系（新手/初级/会员/老手/领袖），根据活跃度自动升降
- **管理角色** — 管理员和版主权限

### 通知与消息
- **通知中心** — 回复、点赞、@提及、私信、系统通知
- **私信系统** — 多参与者会话，已读追踪
- **邮件通知** — 基于 Laravel Mailable
- **@提及** — 自动识别并通知

### 搜索与管理后台
- **全文搜索** — 搜索话题、帖子、用户、分类
- **管理后台** — 仪表盘、用户管理、用户组管理、举报队列
- **站点设置** — 动态键值配置
- **操作日志** — 管理操作审计追踪

### 前端交互（阶段六精细化）
- **无限滚动** — 滚动到底部自动加载更多话题
- **实时 Markdown 预览** — 输入时防抖实时渲染
- **弹窗快捷回复** — 浮动回复按钮 + 模态编辑器
- **键盘快捷键** — `j/k` 导航、`r` 回复、`/` 搜索、`?` 帮助等
- **拖拽排序** — 管理后台分类拖动排重
- **话题时间轴** — 右侧吸顶边栏，滚动监听帖子锚点（`#1`、`#2`...）
- **用户悬停卡片** — 鼠标悬停弹出用户信息卡片
- **响应式布局** — 移动端侧边栏自适应

## 技术栈

| 层次      | 技术                                       |
|-----------|--------------------------------------------|
| 后端      | PHP 8.2+, Laravel 11                       |
| 数据库    | SQLite（默认），支持 MySQL / PostgreSQL     |
| 前端      | Blade 模板，原生 JavaScript，手写 CSS       |
| 构建工具  | Vite (Node.js)                             |
| 认证      | 自定义会话认证（未使用 Breeze/Jetstream）   |

## 环境要求

- PHP **8.2+** 及 Composer
- Node.js **18+** 及 npm（仅构建前端资源时需要）
- SQLite 3（或 MySQL / PostgreSQL）

## 安装步骤

```bash
# 1. 克隆仓库
git clone https://github.com/your-username/discourse-php.git
cd discourse-php

# 2. 安装 PHP 依赖
composer install

# 3. 配置环境
cp .env.example .env
php artisan key:generate

# 4. 在 .env 中配置数据库（默认 SQLite）
#    SQLite 需确保文件存在：
#    touch database/database.sqlite

# 5. 安装并构建前端资源
npm install
npm run build

# 6. 运行迁移并填充初始数据
php artisan migrate --seed

# 7. 启动开发服务器
php artisan serve
```

打开浏览器访问 `http://localhost:8000`。

> **注意**：种子数据会创建默认分类和用户组。注册第一个账号后，如需成为管理员，可在数据库中手动将 `admin` 字段设为 1，或使用信任等级重算命令。

## 开发

前端热重载开发：

```bash
npm run dev
```

格式化 PHP 代码：

```bash
vendor/bin/pint
```

运行测试：

```bash
vendor/bin/phpunit
```

## URL 结构

本项目采用 Discourse 原版规范 URL 风格：

| 路由                      | 说明               |
|---------------------------|--------------------|
| `/`                       | 分类首页           |
| `/latest` `/top` `/hot` `/new` `/unread` | 话题列表过滤 |
| `/c/:slug`                | 分类页面           |
| `/t/:slug/:id`            | 话题详情           |
| `/t/:slug/:id/:post_number` | 话题中指定帖子   |
| `/p/:post_id`             | 帖子短链跳转       |
| `/raw/:topic_id/:post_number` | 帖子原始 Markdown |
| `/u/:username`            | 用户资料           |
| `/u/:username/activity`   | 用户活动           |
| `/g/:name`                | 公开用户组页       |
| `/search`                 | 搜索               |
| `/admin`                  | 管理后台           |

## 项目结构

```
app/
├── Http/Controllers/   # 认证、话题、帖子、分类、管理后台、搜索等控制器
├── Models/             # Eloquent 模型（User、Topic、Post、Category、Group 等）
└── Services/           # Markdown、搜索、通知、信任等级、统计等服务
database/
├── migrations/         # 17 个数据库迁移
└── seeders/            # 用户组、分类、默认数据填充
resources/
├── css/                # 自定义设计系统（CSS 变量）
├── js/                 # 原生 JavaScript 交互
└── views/              # 30+ 个 Blade 模板
routes/web.php          # 所有路由定义
```

## 后续路线

- WebSocket 实时通知（Pusher / Laravel Echo）
- 标签系统（`/tag/:slug/:id`）
- 多语言本地化文件（`lang/`）
- 自动化测试覆盖
- 更多 Discourse 功能（投票、表情回应、已解决话题）

## 许可证

本项目是出于学习目的独立重写的论坛实现，与 Discourse 官方项目无关。原版 [Discourse](https://github.com/discourse/discourse) 采用 GPL-2.0 许可证。

[MIT](LICENSE) © Discourse PHP 贡献者