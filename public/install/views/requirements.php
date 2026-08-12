<h2>环境检查</h2>
<p class="muted">请确认服务器环境满足以下要求后继续安装。</p>

<table class="check-table">
    <?php foreach ($requirements as $label => $passed): ?>
        <tr>
            <td><?= esc($label) ?></td>
            <td class="check-status <?= $passed ? 'ok' : 'fail' ?>">
                <?= $passed ? '通过' : '不通过' ?>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<?php if ($allPassed): ?>
    <form method="post" action="/install/index.php?step=database">
        <button type="submit" class="btn primary">下一步：数据库配置</button>
    </form>
<?php else: ?>
    <p class="error-text">请先解决上述不通过项，再刷新本页继续安装。</p>
<?php endif; ?>