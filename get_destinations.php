<?php
require 'config/db.php';

$stmt = $pdo->query("SELECT id, name FROM destinations ORDER BY name");
$options = '';

while ($row = $stmt->fetch()) {
    $options .= "<option value=\"{$row['id']}\">" . htmlspecialchars($row['name']) . "</option>\n";
}

echo $options;
?>
