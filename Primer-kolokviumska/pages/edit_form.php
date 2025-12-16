<?php
include "../database/db_connection.php";
session_start();
require '../jwt_helper.php';
if(!isset($_SESSION['jwt']) || !decodeJWT($_SESSION['jwt'])){
    header("Location: ../pages/auth/login.php");
    exit();
}

if(isset($_GET['id'])){
    $id = $_GET['id'];

    $db = connectDatabase();

    $query = "SELECT * FROM expenses WHERE id = :id";

    $stmt = $db->prepare($query);

    $stmt->bindParam(":id", $id, SQLITE3_INTEGER);

    $result = $stmt->execute();


    $expense = $result->fetchArray(SQLITE3_ASSOC);
}
?>



<?php if ($expense): ?>
    <form action="../handlers/edit_handler.php" method="post">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($expense['id'])?>">
        <label for="name">Name:</label>
        <input type="text" name="name" id="name" value="<?php echo htmlspecialchars($expense['name'])?>" required>
        <br>
        <label for="date">Date:</label>
        <input type="date" name="date" id="date" value="<?php echo htmlspecialchars($expense['date'])?>" required>
        <br>
        <label for="price">Price:</label>
        <input type="number" name="price" id="price" value="<?php echo htmlspecialchars($expense['price'])?>" required>
        <br>
        <label for="type">Payment type</label>
        <select name="type" id="type">
            <option <?php echo htmlspecialchars($expense['type']) === 'cash' ? 'selected=true' : ''; ?> value="cash">cash</option>
            <option <?php echo htmlspecialchars($expense['type']) === 'card' ? 'selected=true' : ''; ?> value="card">card</option>
        </select>
        <br/>
        <button type="submit">Update Expense</button>
    </form>
<?php else: ?>
    <p>Expense not found.</p>
<?php endif; ?>



