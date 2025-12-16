<?php
include '../database/db_connection.php';
session_start();

include "../jwt_helper.php";
if (!isset($_SESSION['jwt']) || !decodeJWT($_SESSION['jwt'])) {
    header("Location: ../../index.php");
    exit;
}

if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["id"])){
    $id = $_POST['id'];

    $db = connectDatabase();
    $stmt = $db->prepare("SELECT date FROM cameras WHERE id = :id");
    $stmt->bindParam(':id', $id, SQLITE3_INTEGER);
    $result = $stmt->execute()->fetchArray(SQLITE3_ASSOC);


    if ($result){
        $installationDate = new DateTime($result['date']);
        $currentDate = new DateTime();
        $diff = $installationDate->diff($currentDate)->days;

        if ($diff < 7){
            $stmt = $db->prepare("DELETE FROM cameras WHERE id = :id ");
            $stmt->bindParam(":id", $id, SQLITE3_INTEGER);

            if($stmt->execute()){
                header("Location: ../index.php");
            } else {
                echo "Error deleting camera" . $db->lastErrorMsg();
            }
        } else {
            $_SESSION['error'] = "Camera cannot be deleted because it is older than 7 days.";
            header("Location: ../index.php");
            exit();
        }
    }


    $db->close();
} else {
    echo "The requested method is invalid";
}
?>
