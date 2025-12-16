<?php
include __DIR__ . "/../db_connection.php";

$query = <<< SQL
CREATE TABLE IF NOT EXISTS expenses (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    date DATE NOT NULL,
    price FLOAT NOT NULL,
    type TEXT NOT NULL
);
SQL;

$db = connectDatabase();

if($db->exec($query)){
    echo "Table created";
} else {
    echo "Error creating table: " . $db->lastErrorMsg();
 }

?>