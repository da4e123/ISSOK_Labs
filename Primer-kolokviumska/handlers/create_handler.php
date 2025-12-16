<?php
include "../database/db_connection.php";

require "../jwt_helper.php";
session_start();
if (!isset($_SESSION['jwt']) || !decodeJWT($_SESSION['jwt'])){
    header("Location: ../pages/auth/login.php");
    exit();
}

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $name = $_POST["name"];
    $date = $_POST["date"];
    $price = $_POST["price"];
    $type = $_POST["type"];

    $db = connectDatabase();

    $stmt = $db->prepare("INSERT INTO expenses (name, date, price, type) VALUES (:name, :date, :price, :type)");
    $stmt->bindValue(":name", $name);
    $stmt->bindValue(":date", $date);
    $stmt->bindValue(":price", $price);
    $stmt->bindValue(":type", $type);

    if($stmt->execute()){
        header("Location: ../index.php");
        echo "Successfully added new expense!";
    } else {
        echo "Cannot add new expense!";
        exit();
    }

    $db->close();
} else {
    echo "Error with requested method!";
}

?>
