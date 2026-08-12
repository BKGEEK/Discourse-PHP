<h2>站点信息</h2>
<p class="muted">填写论坛名称、简介和管理员账号。</p>

<?php if ($error): ?>
    <p class="error-text"><?= esc($error) ?></p>
<?php endif; ?>

<form method="post" action="/install/index.php?step=site">
    <div class="section-title">站点信息</div>
    <div class="field">
        <label>站点名称</label>
        <input type="text" name="site_name" value="<?= esc($_POST['site_name'] ?? 'Discourse PHP') ?>" required>
    </div>
    <div class="field">
        <label>站点简介</label>
        <textarea name="site_description" rows="2"><?= esc($_POST['site_description'] ?? '') ?></textarea>
    </div>
    <div class="field">
        <label>站点地址 (URL)</label>
        <input type="text" name="app_url" value="<?= esc($_POST['app_url'] ?? '') ?>" placeholder="http://your-domain.com">
    </div>

    <div class="section-title">管理员账号</div>
    <div class="field">
        <label>用户名</label>
        <input type="text" name="admin_username" value="<?= esc($_POST['admin_username'] ?? 'admin') ?>" required>
    </div>
    <div class="field">
        <label>邮箱</label>
        <input type="email" name="admin_email" value="<?= esc($_POST['admin_email'] ?? '') ?>" required>
    </div>
    <div class="field">
        <label>密码</label>
        <input type="password" name="admin_password" required minlength="8">
    </div>
    <div class="field">
        <label>确认密码</label>
        <input type="password" name="admin_password_confirmation" required minlength="8">
    </div>

    <button type="submit" class="btn primary">开始安装</button>
</form>