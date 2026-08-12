<h2>数据库配置</h2>
<p class="muted">选择要使用的数据库类型。SQLite 无需额外配置，适合快速部署。</p>

<?php if ($dbError): ?>
    <p class="error-text"><?= esc($dbError) ?></p>
<?php endif; ?>

<form method="post" action="/install/index.php?step=database">
    <div class="field">
        <label>数据库类型</label>
        <select name="db_connection" id="db_connection">
            <option value="sqlite">SQLite（推荐）</option>
            <option value="mysql" <?= ($_POST['db_connection'] ?? '') === 'mysql' ? 'selected' : '' ?>>MySQL / MariaDB</option>
        </select>
    </div>

    <div id="mysql-fields" style="display:none;">
        <div class="field">
            <label>主机地址</label>
            <input type="text" name="db_host" value="<?= esc($_POST['db_host'] ?? '127.0.0.1') ?>">
        </div>
        <div class="field">
            <label>端口</label>
            <input type="text" name="db_port" value="<?= esc($_POST['db_port'] ?? '3306') ?>">
        </div>
        <div class="field">
            <label>数据库名</label>
            <input type="text" name="db_database" value="<?= esc($_POST['db_database'] ?? '') ?>" required>
        </div>
        <div class="field">
            <label>用户名</label>
            <input type="text" name="db_username" value="<?= esc($_POST['db_username'] ?? '') ?>">
        </div>
        <div class="field">
            <label>密码</label>
            <input type="password" name="db_password" value="">
        </div>
    </div>

    <button type="submit" class="btn primary">测试并保存</button>
</form>

<script>
    const sel = document.getElementById('db_connection');
    const mysqlFields = document.getElementById('mysql-fields');
    function toggleMysql() {
        mysqlFields.style.display = sel.value === 'mysql' ? 'block' : 'none';
    }
    sel.addEventListener('change', toggleMysql);
    toggleMysql();
</script>