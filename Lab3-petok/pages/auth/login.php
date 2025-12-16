<?php

session_start();

require '../../jwt_helper.php';

if (isset($_SESSION['jwt']) && decodeJWT($_SESSION['jwt'])) {
    header('Location: ../../index.php');
    exit;
}
?>

<div>
    <h2>Login</h2>
    <form action="../../handlers/auth/login_handler.php" method="post">
        <div>
            <label for="username">Username</label>
            <input type="text" name="username" id="username" required>
        </div>
        <br />
        <div>
            <label for="password">Password</label>
            <input type="text" name="password" id="password" required>
        </div>
        <br />
        <button type="submit">Login</button>
        <p>
            <a href="register.php">Register here</a>
        </p>

        <form>

        </form>
    </form>
</div>
