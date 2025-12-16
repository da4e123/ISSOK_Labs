<?php

session_start();
require '../jwt_helper.php';

if (!isset($_SESSION['jwt']) || !decodeJWT($_SESSION['jwt'])) {
    echo 'Немате пристап';
    header("Location: ../pages/auth/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Event</title>
</head>
<body>
<h1>Add Event</h1>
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
    <label for="type">Type:
        <select name="type">
            <option value="">Select Type</option>
            <option value="Public">Public</option>
            <option value="Private">Private</option>
        </select></label><br><br>
    <button type="submit">Add Event</button>
</form>
</body>