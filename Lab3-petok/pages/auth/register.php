<?php
session_start();

require '../../jwt_helper.php';

if(isset($_SESSION['jwt']) && decodeJWT($_SESSION['jwt'])){
    header('Location: ../../index.php');
    exit;
}

?>

<div>
    <h2>Register</h2>
    <form action="../../handlers/auth/register_handler.php" method="post">
        <div class="mb-4">
            <label for="username">Username</label>
            <input type="text" name="username" id="username" required>
        </div>
        <br />
        <div class="mb-4">
            <label for="password">Password</label>
            <input type="text" name="password" id="password" required>
        </div>
        <button type="submit">Register</button>
        <br />
        <p>
            <a href="login.php">Login here</a>
        </p>

    </form>
</div>
