<?php
session_start();
include "../jwt_helper.php";
if (!isset($_SESSION['jwt']) || !decodeJWT($_SESSION['jwt'])) {
    header("Location: ../../index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Camera</title>
</head>
<body>
<h1>Add Camera</h1>
<form action="../handlers/create_handler.php" method="POST">
    <label for="name">Name:  </label>
    <input type="text" name="name" id="name" required>
    <br />
    <br />
    <label for="location">Location:  </label>
    <input type="text" name="location" id="location" required>
    <br />
    <br />
    <label for="date">Date:  </label>
    <input type="date" name="date" id="date" required>
    <br />
    <br />
    <label for="price">Price:  </label>
    <input type="number" name="price" id="price" required>
    <br />
    <br />
    <label for="type">Type:
        <select name="type">
            <option value="">Select Type</option>
            <option value="Internal">Internal</option>
            <option value="External">External</option>
        </select></label><br><br>
    <button type="submit">Add Camera</button>
</form>
</body>
