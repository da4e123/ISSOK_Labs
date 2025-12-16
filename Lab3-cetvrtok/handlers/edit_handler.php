<?php
session_start();
include '../database/db_connection.php';
include "../jwt_helper.php";

if (!isset($_SESSION['jwt']) || !decodeJWT($_SESSION['jwt'])) {
    header("Location: ../../index.php");
    exit;
}
if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id'])){
    $id = intval($_POST['id']);
    $name = $_POST['name'];
    $location = $_POST['location'];
    $date = $_POST['date'];
    $price = $_POST['price'];
    $type = $_POST['type'];

    $db = connectDatabase();

    $stmt = $db->prepare("UPDATE cameras SET name = :name, location = :location, date = :date, price = :price, type = :type WHERE id = :id");
    $stmt->bindParam(":id", $id, SQLITE3_INTEGER);
    $stmt->bindParam(":name", $name, SQLITE3_TEXT);
    $stmt->bindParam(":location", $location, SQLITE3_TEXT);
    $stmt->bindParam(":date", $date);
    $stmt->bindParam(":price", $price, SQLITE3_FLOAT);
    $stmt->bindParam(":type", $type, SQLITE3_TEXT);

    if ($stmt->execute()){
        header("Location: ../index.php");
//        echo "Successfully updated the camera";
    } else {
        echo "Error updating the camera" . $db->lastErrorMsg();
    }

    $db->close();


} else {
    echo "Invalid requested method";
}
?>