<?php
include __DIR__ . "/../db_connection.php";

$db = connectDatabase();

$query = <<<SQL
CREATE TABLE IF NOT EXISTS users(
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    username TEXT NOT NULL,
    password TEXT NOT NULL
);
SQL;

if($db->exec($query)){
    echo "Users table has been created";
} else {
    echo "Error creating table users: " . $db->lastErrorMsg();
}



?>
