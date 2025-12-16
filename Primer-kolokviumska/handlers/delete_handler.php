<?php
session_start();
include "../database/db_connection.php";
require "../jwt_helper.php";

if (!isset($_SESSION['jwt']) || !decodeJWT($_SESSION['jwt'])){
    header("Location: ../pages/auth/login.php");
    exit();
}
if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id'])){
    $id = $_POST['id'];

    $db = connectDatabase();
    $stmt = $db->prepare("SELECT price FROM expenses WHERE id = '$id'");

    $expense_delete = $stmt->execute()->fetchArray(SQLITE3_ASSOC);

    if ($expense_delete['price'] > 100){
        $_SESSION['error'] = "The amount for this expense is more than 100 and cannot be deleted";
        header("Location: ../index.php");
        exit;
    }

    $stmt = $db->prepare("DELETE FROM expenses WHERE id = :id AND price <=100");
    $stmt->bindParam(":id", $id, SQLITE3_INTEGER);

    if($stmt->execute()){
        header("Location: ../index.php");
        echo "Successfully deleted expense!";
    } else {
        echo "Cannot delete expense with!";
    }

    $db->close();
} else {
    echo "Error with requested method!";
}
?>