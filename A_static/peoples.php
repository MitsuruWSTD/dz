<?php
$peoples = ['Русские', 'Татары', 'Башкиры', 'Чуваши'];

echo '<!doctype html>';
echo '<html lang="ru"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">';
echo '<title>Народы России</title><link rel="stylesheet" href="style.css"></head><body>';
echo '<main class="container narrow"><section class="form-panel">';
echo '<p class="eyebrow">PHP · foreach</p><h1>Народы России</h1><ul class="people-list">';

foreach ($peoples as $people) {
    echo '<li>' . htmlspecialchars($people, ENT_QUOTES, 'UTF-8') . '</li>';
}

echo '</ul><a class="button-link" href="index.html">На главную</a>';
echo '</section></main></body></html>';
?>
