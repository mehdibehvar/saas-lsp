<?php
$conn = new mysqli('localhost', 'root', '', 'lsp');
$result = $conn->query('SELECT id, name_en, name_fa, is_active FROM core_themes');
echo "Themes in database:\n";
while ($row = $result->fetch_assoc()) {
    echo "ID: " . $row['id'] . ", EN: " . $row['name_en'] . ", FA: " . $row['name_fa'] . ", Active: " . $row['is_active'] . "\n";
}
echo "Total: " . $result->num_rows . " themes\n";
$conn->close();
