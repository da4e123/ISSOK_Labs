<?php

include "../database/db_connection.php";
session_start();
require "../jwt_helper.php";
if (!isset($_SESSION['jwt']) || !decodeJWT($_SESSION['jwt'])){
    header("Location: ../pages/auth/login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id'])){
    $id = intval($_POST['id']);
    $name = $_POST['name'];
    $date = $_POST['date'];
    $price = $_POST['price'];
    $type = $_POST['type'];


    $db = connectDatabase();

    $stmt = $db->prepare("UPDATE expenses SET name = :name, date = :date, price = :price, type = :type WHERE id = :id");
    $stmt->bindParam(":id", $id);
    $stmt->bindParam(":name", $name);
    $stmt->bindParam(":date", $date);
    $stmt->bindParam(":price", $price);
    $stmt->bindParam(":type", $type);

    if($stmt->execute()){
        header("Location: ../index.php");
        echo "Successfully updated expense!";
    } else {
        echo "Cannot update new expense!";
        exit();
    }

    $db->close();

} else {
    echo "Error with requested method!";
}
?>
