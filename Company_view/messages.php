<?php foreach ($_SESSION["errors"] ?? [] as $e): ?>
<p style="color:#c0392b"><?= htmlspecialchars($e) ?></p>
<?php endforeach; ?>
<?php if (isset($_SESSION["success"])): ?>
<p style="color:#1e8449"><?= htmlspecialchars($_SESSION["success"]) ?></p>
<?php endif; unset($_SESSION["errors"], $_SESSION["success"]); ?>
