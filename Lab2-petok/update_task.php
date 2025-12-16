<?php
include "db_connection.php";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["id"])) {
    $id = intval($_POST["id"]);
    $title = $_POST["title"];
    $deadline = $_POST["deadline"];
    $priority = $_POST["priority"];
    $status = $_POST["status"];

    $validPriorities = ['Low', 'Medium', 'High'];
    if(!in_array($priority, $validPriorities)){
        echo "Please select a valid priority";
        exit;
    }

    $validStatus = ['Pending', 'Done'];
    if(!in_array($status, $validStatus)){
        echo "Please select a valid status";
        exit;
    }

    $db = connectDatabase();

    $stmt = $db->prepare("UPDATE tasks SET title = :title, deadline = :deadline, priority = :priority, status = :status WHERE id = :id");
    $stmt->bindParam(":id", $id, SQLITE3_INTEGER);
    $stmt->bindParam(":title", $title, SQLITE3_TEXT);
    $stmt->bindParam(":deadline", $deadline);
    $stmt->bindParam(":priority", $priority, SQLITE3_TEXT);
    $stmt->bindParam(":status", $status, SQLITE3_TEXT);

    $stmt->execute();

    $db->close();

    echo "Successfully updated task!";
    header("Location: index.php");
    exit();
} else {
    echo "The request is invalid!";
}
?>
