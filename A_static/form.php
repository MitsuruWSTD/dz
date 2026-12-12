<?php
$name = "";
$title = "";
$titleError = "";
$sent = false;
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $title = trim($_POST["title"] ?? "");
    $titleLength = mb_strlen($title, "UTF-8");
    if ($titleLength < 5 || $titleLength > 120) {
        $titleError = "Название должно содержать от 5 до 120 символов.";
    } else {
        $sent = true;
    }
}
?>
<!doctype html><html lang="ru"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Форма — МирМест</title><link rel="stylesheet" href="style.css"></head><body>
<main class="container narrow"><section class="form-panel"><h1>Предложить достопримечательность</h1>
<form method="post" action="form.php">
<div class="form-field"><label for="name">Ваше имя</label><input id="name" name="name" type="text" value="<?php echo htmlspecialchars($name, ENT_QUOTES, "UTF-8"); ?>"></div>
<div class="form-field"><label for="title">Название достопримечательности</label><input id="title" name="title" type="text" value="<?php echo htmlspecialchars($title, ENT_QUOTES, "UTF-8"); ?>">
<?php if ($titleError !== ""): ?><p class="error-message"><?php echo htmlspecialchars($titleError, ENT_QUOTES, "UTF-8"); ?></p><?php endif; ?></div>
<button type="submit">Отправить</button></form>
<?php if ($sent): ?><div class="result"><h2>Полученные данные</h2><p>Имя: <?php echo htmlspecialchars($name, ENT_QUOTES, "UTF-8"); ?></p><p>Название: <?php echo htmlspecialchars($title, ENT_QUOTES, "UTF-8"); ?></p></div><?php endif; ?>
<p><a href="index.html">На главную</a></p></section></main></body></html>
