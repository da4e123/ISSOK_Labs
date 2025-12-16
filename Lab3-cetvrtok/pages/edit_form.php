<?php
session_start();
include '../database/db_connection.php';
include "../jwt_helper.php";
if (!isset($_SESSION['jwt']) || !decodeJWT($_SESSION['jwt'])) {
    header("Location: ../../index.php");
    exit;
}
if(isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $db = connectDatabase();

    $stmt = $db->prepare("SELECT * FROM cameras WHERE id = :id");
    $stmt -> bindParam(':id', $id, PDO::PARAM_INT);
    $result = $stmt->execute();

    $camera = $result->fetchArray(SQLITE3_ASSOC);

    $db->close();
} else {
    die("Invalid camera id");
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Event</title>
</head>
<body>
<h1>Update Event</h1>

<?php if ($camera): ?>
    <form action="../handlers/edit_handler.php" method="post">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($camera['id']); ?>">
        <label for="text">Name:  </label>
        <input type="text" name="name" value="<?php echo htmlspecialchars($camera['name']); ?>" required><br><br>
        <label for="location">Location:  </label>
        <input type="text" name="location" value="<?php echo htmlspecialchars($camera['location']); ?>" required><br><br>
        <label for="date">Date:  </label>
        <input type="date" name="date" value="<?php echo htmlspecialchars($camera['date']); ?>" required><br><br>
        <label for="price">Price:  </label>
        <input type="number" name="price" value="<?php echo htmlspecialchars($camera['price']); ?>" required><br><br>
        <label for="type">Type:
            <select name="type">
                <option value="">Select Type</option>
                <option value="Internal" <?= ($camera['type'] === 'Internal') ? 'selected' : '' ?>>Internal</option>
                <option value="External" <?= ($camera['type'] === 'External') ? 'selected' : '' ?>>External</option>
                <!--                <option value=""> </option>-->
            </select>
        </label><br><br>

        <button type="submit">Update Camera</button>
    </form>
<?php else: ?>
    <p>Event not found.</p>
<?php endif; ?>
</body>
</html>


