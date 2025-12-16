<?php
session_start();
include "../../database/db_connection.php";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    if (strlen($username) < 3 && strlen($password) < 6){
        die("Username must be least 3 characters long and password must be at least 6 characters");
    }
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $db = connectDatabase();

    $stmt = $db->prepare("INSERT INTO users (username, password) VALUES (:username, :password)");
    try {
        $stmt->bindParam(":username", $username, SQLITE3_TEXT);
        $stmt->bindParam("password", $hashedPassword, SQLITE3_TEXT);

        if ($stmt->execute()){
            echo "Success <a href='../../pages/auth/login.php'>Login here</a>";
        } else {
            echo "Error registering user: " . $db->lastErrorMsg();

        }
    } catch (SQLiteException $e){
        if ($e->getCode() == 23000){
            die ("Username already taken");
        } else {
            die("Error: ". $e->getMessage()) ;
        }
    }


} else {
    echo "Error with requested method";
}

?>