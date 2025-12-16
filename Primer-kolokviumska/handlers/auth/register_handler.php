<?php
session_start();
include "../../database/db_connection.php";
require "../../jwt_helper.php";
if ($_SERVER["REQUEST_METHOD"] == "POST"){
    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    $db = connectDatabase();

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $db->prepare("INSERT INTO users (username, password) VALUES (:username, :password)");
    $stmt->bindParam(":username", $username);
    $stmt->bindParam(":password", $hashedPassword);


    if($stmt->execute()){
        echo "Success<a href='../../pages/auth/login.php'>Login here</a>";
    } else {
        die("Грешка: " . $db->lastErrorMsg());
    }
//    try {
//        $stmt->bindValue(':username', $username);
//        $stmt->bindValue(':password', $hashedPassword);
//
//        $stmt->execute();
//
//        echo "Success<a href='../../pages/auth/login.php'>Login here</a>";
//    } catch (PDOException $e) {
//        if ($e->getCode() == 23000) {
//            die("Корисничкото име веќе постои.");
//        } else {
//            die("Грешка: " . $e->getMessage());
//        }
//    }
} else {
    echo "Error with requested method";
}
?>
