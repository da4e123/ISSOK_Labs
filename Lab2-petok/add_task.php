<?php
include "db_connection.php";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $title = $_POST["title"] ?? '';
    $deadline = $_POST["deadline"] ?? '';
    $priority = $_POST["priority"] ?? '';
    $status = $_POST["status"] ?? '';

    $validPriorities = ['Low', 'Medium', 'High'];
    $validStatus = ['Pending', 'Done'];

    if(empty($title) || empty($deadline) || empty($priority) || empty($status)) {
        echo "Please fill all the fields";
    }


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

    $stmt = $db->prepare("INSERT INTO tasks (title, deadline, priority, status) VALUES (:title, :deadline, :priority, :status)");
    $stmt->bindParam(':title', $title);
    $stmt->bindParam(':deadline', $deadline);
    $stmt->bindParam(':priority', $priority);
    $stmt->bindParam("status", $status);

    if($stmt->execute()){
        header("Location:index.php");
    } else {
        echo "Error adding task" . $db->lastErrorMsg();
    }

    $db->close();
    header("Location: index.php");
    exit();

} else {
    echo "Invalid POST request. Please submit the form to add a task.";
}
?>