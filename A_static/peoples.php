<?php
$peoples = ["Русские", "Татары", "Башкиры", "Чуваши"];
echo "<ul>";
foreach ($peoples as $people) { echo "<li>" . htmlspecialchars($people, ENT_QUOTES, "UTF-8") . "</li>"; }
echo "</ul>";
?>