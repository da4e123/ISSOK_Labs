<?php

include '../database/db_connection.php';
session_start();
require '../jwt_helper.php';

if (!isset($_SESSION['jwt']) || !decodeJWT($_SESSION['jwt'])) {
    echo 'Немате пристап';
    header("Location: ../pages/auth/login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id'])) {
    $id = intval($_POST['id']);

    $db = connectDatabase();

    $stmt_delete = $db->prepare("SELECT type FROM `events` WHERE `id` = '$id'");
    $stmt_delete->bindValue(":id", $id,SQLITE3_INTEGER);
    $event = $stmt_delete->execute()->fetchArray(SQLITE3_ASSOC);

    if ($event['type'] == 'Private'){
        $_SESSION['error'] =  "Приватен настан неможе да биде избришан";
        header("Location: ../index.php");
        exit();
    }

    $stmt = $db->prepare("DELETE FROM events WHERE id = :id AND type = 'Public' ");
    $stmt->bindParam(":id", $id, SQLITE3_INTEGER);

    if ($stmt->execute()) {
        header('Location: ../index.php');
    } else {
        echo "Error deleting event: " . $db->lastErrorMsg();
    }

    $db->close();

} else {
    echo "Invalid request method";
}
?>
