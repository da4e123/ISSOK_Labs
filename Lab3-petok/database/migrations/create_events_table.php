<?php

include __DIR__ . '/../db_connection.php';

$db = connectDatabase();

$query = <<<SQL
CREATE TABLE IF NOT EXISTS events (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    location TEXT NOT NULL,
    date DATE NOT NULL,
    type TEXT NOT NULL
);
SQL;

if($db->exec($query)){
    echo "Table successfully created";
} else {
    echo "Error creating table: " . $db->lastErrorMsg();
}

