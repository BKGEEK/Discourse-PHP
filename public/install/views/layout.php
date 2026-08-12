<!DOCTYPE html>
<html lang="zh-CN">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>安装 - Discourse PHP</title>
<link rel="stylesheet" href="/install/assets/installer.css">
</head>
<body>
<div class="installer-wrap">
    <header class="installer-header">
        <h1>Discourse PHP</h1>
        <p><?= esc($currentLabel) ?></p>
    </header>

    <main class="installer-card">
        <?= $content ?>
    </main>

    <footer class="installer-footer">
        <p>Discourse PHP &mdash; 轻量、开源的论坛系统</p>
    </footer>
</div>
</body>
</html>