<h2>正在安装</h2>
<ul class="install-log">
    <?php foreach ($log as $item): ?>
        <li class="<?= $item['ok'] ? 'ok' : 'fail' ?>">
            <?= $item['ok'] ? '&#10003;' : '&#10007;' ?>
            <?= esc($item['message']) ?>
        </li>
    <?php endforeach; ?>
</ul>

<?php if ($success): ?>
    <p class="muted">安装完成！现在可以进入论坛了。</p>
    <a href="<?= esc($appUrl) ?>" class="btn primary">进入论坛</a>
<?php else: ?>
    <p class="error-text">安装过程中出现错误，请根据日志排查后，删除 <code>storage/installed.lock</code> 文件重新安装。</p>
<?php endif; ?>