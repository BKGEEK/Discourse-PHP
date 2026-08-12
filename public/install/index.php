<?php

/**
 * Discourse PHP 安装器
 *
 * 访问 http://your-domain/install/ 即可启动安装向导。
 * 安装完成后会自动生成 storage/installed.lock 锁文件，防止重复安装。
 */

declare(strict_types=1);

use Illuminate\Contracts\Console\Kernel as ConsoleKernel;
use Illuminate\Support\Facades\Artisan;

error_reporting(E_ALL);
ini_set('display_errors', '1');

$root = dirname(__DIR__, 2);
$installedFlag = $root . '/storage/installed.lock';

// 已安装则跳转首页（如需重装，手动删除 storage/installed.lock）
if (file_exists($installedFlag)) {
    header('Location: /');
    exit;
}

// 引导 Laravel
require $root . '/vendor/autoload.php';
$app = require_once $root . '/bootstrap/app.php';
$app->make(ConsoleKernel::class)->bootstrap();

$step = $_GET['step'] ?? 'requirements';
$error = null;

// ---------- helpers ----------
function esc(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $url): never
{
    header('Location: ' . $url);
    exit;
}

// ---------- 步骤 1: 环境检查 ----------
function requirementsCheck(): array
{
    global $root;
    $phpOk = PHP_VERSION_ID >= 80100;
    $requiredExts = ['pdo', 'mbstring', 'openssl', 'fileinfo', 'tokenizer', 'xml', 'json', 'curl'];
    $extResults = [];
    foreach ($requiredExts as $ext) {
        $extResults[$ext] = extension_loaded($ext);
    }

    $pdoDriverOk = in_array('sqlite', PDO::getAvailableDrivers(), true)
        || in_array('mysql', PDO::getAvailableDrivers(), true);

    $writable = [
        'storage/' => is_writable($root . '/storage'),
        'bootstrap/cache/' => is_writable($root . '/bootstrap/cache'),
        '.env' => file_exists($root . '/.env') ? is_writable($root . '/.env') : is_writable($root),
    ];

    $checks = ['PHP >= 8.1' => $phpOk];
    foreach ($requiredExts as $ext) {
        $checks["扩展: $ext"] = $extResults[$ext];
    }
    $checks['PDO 驱动 (SQLite/MySQL)'] = $pdoDriverOk;
    foreach ($writable as $dir => $ok) {
        $checks["目录可写: $dir"] = $ok;
    }

    return $checks;
}

// ---------- 步骤 3: 写 .env ----------
function writeEnv(array $values): void
{
    global $root;
    $envPath = $root . '/.env';
    $content = file_exists($envPath) ? file_get_contents($envPath) : '';

    // 确保 APP_KEY 非空
    if (!preg_match('/^APP_KEY=[^"\s].*$/m', $content)) {
        $key = 'base64:' . base64_encode(random_bytes(32));
        if (preg_match('/^APP_KEY=.*$/m', $content)) {
            $content = preg_replace('/^APP_KEY=.*$/m', 'APP_KEY=' . $key, $content);
        } else {
            $content .= "\nAPP_KEY=" . $key . "\n";
        }
    }

    $map = [
        'APP_NAME' => $values['site_name'] ?? null,
        'APP_URL' => $values['app_url'] ?? null,
        'DB_CONNECTION' => $values['db_connection'] ?? 'sqlite',
        'DB_HOST' => $values['db_host'] ?? null,
        'DB_PORT' => $values['db_port'] ?? null,
        'DB_DATABASE' => $values['db_database'] ?? null,
        'DB_USERNAME' => $values['db_username'] ?? null,
        'DB_PASSWORD' => $values['db_password'] ?? null,
    ];

    foreach ($map as $key => $value) {
        if ($value === null) {
            continue;
        }
        $value = '"' . str_replace('"', '\"', $value) . '"';
        if (preg_match('/^' . $key . '=.*$/m', $content)) {
            $content = preg_replace('/^' . $key . '=.*$/m', $key . '=' . $value, $content);
        } else {
            $content .= "\n" . $key . '=' . $value . "\n";
        }
    }

    file_put_contents($envPath, $content);
}

// ---------- 步骤 4: 执行安装 ----------
function configureDatabase(array $db): void
{
    $config = app('config');
    $config->set('database.default', $db['db_connection'] ?? 'sqlite');

    if (($db['db_connection'] ?? 'sqlite') === 'mysql') {
        $config->set('database.connections.mysql.host', $db['db_host'] ?? '127.0.0.1');
        $config->set('database.connections.mysql.port', $db['db_port'] ?? '3306');
        $config->set('database.connections.mysql.database', $db['db_database'] ?? '');
        $config->set('database.connections.mysql.username', $db['db_username'] ?? '');
        $config->set('database.connections.mysql.password', $db['db_password'] ?? '');
    } else {
        $dbFile = app('config')->get('database.connections.sqlite.database');
        if ($dbFile !== ':memory:' && !file_exists($dbFile)) {
            touch((string) $dbFile);
        }
    }
}

function runInstall(array $data): array
{
    global $installedFlag;
    $log = [];

    // 1. 写 .env 并配置数据库连接
    writeEnv($data);
    configureDatabase($data);

    // 2. 迁移
    try {
        Artisan::call('migrate', ['--force' => true]);
        $log[] = ['ok' => true, 'message' => '数据库迁移完成'];
    } catch (\Throwable $e) {
        $log[] = ['ok' => false, 'message' => '数据库迁移失败: ' . $e->getMessage()];
        return [false, $log];
    }

    // 3. 种子数据
    try {
        Artisan::call('db:seed', ['--force' => true]);
        $log[] = ['ok' => true, 'message' => '默认分组与分类已创建'];
    } catch (\Throwable $e) {
        $log[] = ['ok' => false, 'message' => '种子数据失败: ' . $e->getMessage()];
        return [false, $log];
    }

    // 4. 创建管理员
    try {
        $user = \App\Models\User::create([
            'username' => $data['admin_username'],
            'email' => $data['admin_email'],
            'password' => \Illuminate\Support\Facades\Hash::make($data['admin_password']),
            'name' => $data['admin_username'],
            'admin' => true,
            'moderator' => true,
            'trust_level' => 4,
        ]);
        $log[] = ['ok' => true, 'message' => '管理员账号创建成功: ' . $data['admin_username']];
    } catch (\Throwable $e) {
        $log[] = ['ok' => false, 'message' => '创建管理员失败: ' . $e->getMessage()];
        return [false, $log];
    }

    // 5. 站点设置
    try {
        $settings = app(\App\Services\SiteSettingsService::class);
        $settings->ensureDefaults();
        $settings->set('site_name', $data['site_name'] ?? 'Discourse PHP');
        if (!empty($data['site_description'])) {
            $settings->set('site_description', $data['site_description']);
        }
        $log[] = ['ok' => true, 'message' => '站点设置已保存'];
    } catch (\Throwable $e) {
        $log[] = ['ok' => false, 'message' => '保存站点设置失败: ' . $e->getMessage()];
        return [false, $log];
    }

    // 6. 写锁文件
    file_put_contents($installedFlag, date('Y-m-d H:i:s'));
    $log[] = ['ok' => true, 'message' => '安装完成，已生成安装锁文件'];

    return [true, $log];
}

// ---------- 路由 ----------
$dbError = null;
$log = [];
$success = false;
$appUrl = '/';

if ($step === 'database' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn = $_POST['db_connection'] ?? 'sqlite';

    if ($conn === 'mysql') {
        $host = trim($_POST['db_host'] ?? '127.0.0.1');
        $port = trim($_POST['db_port'] ?? '3306');
        $dbname = trim($_POST['db_database'] ?? '');
        $user = trim($_POST['db_username'] ?? '');
        $pass = $_POST['db_password'] ?? '';

        if ($dbname === '') {
            $dbError = '请填写数据库名称。';
        } else {
            try {
                $pdo = new PDO(
                    "mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4",
                    $user,
                    $pass,
                    [PDO::ATTR_TIMEOUT => 5]
                );
                $pdo = null;
            } catch (\Throwable $e) {
                $dbError = '无法连接 MySQL: ' . $e->getMessage();
            }

            if (!$dbError) {
                writeEnv([
                    'db_connection' => 'mysql',
                    'db_host' => $host,
                    'db_port' => $port,
                    'db_database' => $dbname,
                    'db_username' => $user,
                    'db_password' => $pass,
                ]);
                redirect('/install/index.php?step=site');
            }
        }
    } else {
        writeEnv(['db_connection' => 'sqlite']);
        redirect('/install/index.php?step=site');
    }
}

if ($step === 'site' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['admin_username'] ?? '');
    $email = trim($_POST['admin_email'] ?? '');
    $password = $_POST['admin_password'] ?? '';
    $passwordConfirm = $_POST['admin_password_confirmation'] ?? '';

    if ($username === '' || $email === '' || $password === '') {
        $error = '请填写所有必填项。';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = '邮箱格式不正确。';
    } elseif (strlen($password) < 8) {
        $error = '密码长度至少 8 位。';
    } elseif ($password !== $passwordConfirm) {
        $error = '两次输入的密码不一致。';
    } else {
        $data = [
            'site_name' => trim($_POST['site_name'] ?? 'Discourse PHP'),
            'site_description' => trim($_POST['site_description'] ?? ''),
            'app_url' => trim($_POST['app_url'] ?? ''),
            'db_connection' => 'sqlite',
            'admin_username' => $username,
            'admin_email' => $email,
            'admin_password' => $password,
        ];

        // 读取当前 .env 中的数据库配置
        $envContent = @file_get_contents($root . '/.env');
        if ($envContent !== false) {
            foreach (['DB_CONNECTION', 'DB_HOST', 'DB_PORT', 'DB_DATABASE', 'DB_USERNAME', 'DB_PASSWORD'] as $key) {
                if (preg_match('/^' . preg_quote($key, '/') . '="?([^"\n]*)"?$/m', $envContent, $m)) {
                    $data[strtolower($key)] = $m[1];
                }
            }
        }

        [$success, $log] = runInstall($data);
        if ($success) {
            $appUrl = $data['app_url'] !== '' ? rtrim($data['app_url'], '/') . '/' : '/';
        }
        $step = 'install';
    }
}

// 环境检查结果
$requirements = requirementsCheck();
$allPassed = !in_array(false, $requirements, true);

// 渲染
$viewFile = __DIR__ . '/views/' . $step . '.php';
if (!file_exists($viewFile)) {
    http_response_code(404);
    exit('安装步骤不存在: ' . esc($step));
}

ob_start();
include $viewFile;
$content = ob_get_clean();

$stepLabel = [
    'requirements' => '环境检查',
    'database' => '数据库配置',
    'site' => '站点信息',
    'install' => '正在安装',
];
$currentLabel = $stepLabel[$step] ?? '安装';

include __DIR__ . '/views/layout.php';