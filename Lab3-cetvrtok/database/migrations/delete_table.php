<?php
include __DIR__ . "/../db_connection.php";

$db = connectDatabase();

$query = "DROP TABLE IF EXISTS users";
$db->exec($query);

echo "Table deleted successfully.";
?>