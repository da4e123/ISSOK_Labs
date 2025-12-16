<?php
include 'db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET["status"])) {
    $status = $_GET['status'];
    $db = connectDatabase();

    $stmt = $db->prepare("SELECT * FROM tasks WHERE status = :status");
    $stmt->bindParam(':status', $status, SQLITE3_TEXT);
    $result = $stmt->execute();

    $hasTasks = false;

    echo "<!DOCTYPE html>
    <html lang='en'>
    <head>
        <meta charset='UTF-8'>
        <title>Tasks with status: {$status}</title>
        <style>
            body { font-family: Arial; background-color: #f5f5f5; padding: 20px; }
            .task-card {
                background: white; padding: 20px; border-radius: 10px;
                box-shadow: 0 2px 5px rgba(0,0,0,0.1); max-width: 400px;
                margin-bottom: 15px;
            }
            .task-card h2 { color: #2c3e50; }
            .task-card p { margin: 5px 0; }
        </style>
    </head>
    <body>
        <h1>Tasks with status: {$status}</h1>
    ";

    while ($task = $result->fetchArray(SQLITE3_ASSOC)) {
        $hasTasks = true;
        echo "
        <div class='task-card'>
            <h2>{$task['title']}</h2>
            <p><strong>Status: </strong> {$task['status']}</p>
            <p><strong>Date: </strong> {$task['deadline']}</p>
            <p><strong>Priority: </strong>{$task['priority']}</p>
        </div>
        ";
    }

    if (!$hasTasks) {
        echo "<p>No tasks found with that status.</p>";
    }

    echo "</body></html>";

    $db->close();
} else {
    echo "<p>No status provided.</p>";
}
?>
