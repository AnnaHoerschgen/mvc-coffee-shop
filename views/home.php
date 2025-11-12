<h2>Welcome to the Superverse Café</h2>
<p>Where every cup is powered by imagination (and maybe a bit of Roblox chaos).</p>

<?php
require_once __DIR__ . '/../../image-filepaths.php';
$paths = returnPaths();
?>

<div class="image-grid">
    <?php foreach ($paths as $name => $path): ?>
        <div class="image-card">
            <img src="<?= htmlspecialchars(str_replace(__DIR__, '', $path)) ?>" alt="<?= htmlspecialchars($name) ?>">
            <p><?= htmlspecialchars(ucwords(str_replace('_', ' ', $name))) ?></p>
        </div>
    <?php endforeach; ?>
</div>
