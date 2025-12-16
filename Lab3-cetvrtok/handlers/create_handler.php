<?php
session_start();
include '../database/db_connection.php';
include "../jwt_helper.php";
if (!isset($_SESSION['jwt']) || !decodeJWT($_SESSION['jwt'])) {
    header("Location: ../../index.php");
    exit;
}

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $name = $_POST["name"];
    $location = $_POST["location"];
    $date = $_POST["date"];
    $price = $_POST["price"];
    $type = $_POST["type"];

    $db = connectDatabase();

    $stmt = $db->prepare("INSERT INTO cameras (name,location,date,price,type) VALUES (:name, :location, :date, :price, :type)");
    $stmt->bindParam(":name", $name);
    $stmt->bindParam(":location", $location);
    $stmt->bindParam(":date", $date);
    $stmt->bindParam(":price", $price);
    $stmt->bindParam(":type", $type);

    if($stmt->execute()){
        echo "Successfully added new camera";
        header("Location: ../index.php");
    } else {
        echo "There was an error adding the camera";
    }

    $db->close();


} else {
    echo "Problem with requested method";
}

?>