<?php
//
//$db = new SQLite3(__DIR__ . '/database/movies_db.sqlite');
//
//$createTableQuery = <<<SQL
//CREATE TABLE IF NOT EXISTS movies (
//    id INTEGER PRIMARY KEY AUTOINCREMENT,
//    title TEXT NOT NULL,
//    genre TEXT NOT NULL,
//    release_year INTEGER NOT NULL
//);
//SQL;
//
//if($db->exec($createTableQuery)) {
//    echo "Table created successfully.";
//} else{
//    echo "Error creating table: " . $db->lastErrorMsg();
//}
//
//$db->close();
//?>


<?php
$dbPath = __DIR__ . '/database/movies_db.sqlite';

// Create folder if it doesn't exist
if (!is_dir(dirname($dbPath))) {
    mkdir(dirname($dbPath), 0777, true);
}

$db = new SQLite3($dbPath);

// Check if DB opened successfully
if (!$db) {
    die("Failed to open DB: " . $db->lastErrorMsg());
}

$createTableQuery = <<<SQL
CREATE TABLE IF NOT EXISTS movies (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title TEXT NOT NULL,
    genre TEXT NOT NULL,
    release_year INTEGER NOT NULL
);
SQL;

// Execute query
$result = $db->exec($createTableQuery);

if (!$result) {
    die("Failed to create table: " . $db->lastErrorMsg());
} else {
    echo "Table created successfully!";
}

$db->close();
?>

