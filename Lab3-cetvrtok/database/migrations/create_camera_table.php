<?php
include __DIR__ . '/../db_connection.php';


$db = connectDatabase();

$query = <<<SQL
CREATE TABLE IF NOT EXISTS cameras (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    location TEXT NOT NULL,
    date DATE NOT NULL,
    price INTEGER NOT NULL,
    type TEXT NOT NULL
);
SQL;

if($db->exec($query)){
    echo "Table created successfully";
} else {
    echo "Error creating table: " . $db->lastErrorMsg();
}


?>