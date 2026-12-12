<?php
$name = trim($_GET["name"] ?? "");
?>
<!doctype html><html lang="ru"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Поиск — МирМест</title><link rel="stylesheet" href="style.css"></head><body>
<main class="container narrow"><section class="form-panel"><h1>Поиск достопримечательности</h1>
<?php if ($name === ""): ?><p>Введите название</p><?php else: ?><p>Поиск: <?php echo htmlspecialchars($name, ENT_QUOTES, "UTF-8"); ?></p><?php endif; ?>
<a class="button-link" href="index.html">На главную</a></section></main></body></html>
