<?php

session_start();
require '../jwt_helper.php';

if (!isset($_SESSION['jwt']) || !decodeJWT($_SESSION['jwt'])) {
    echo 'Немате пристап';
    header("Location: ../pages/auth/login.php");
    exit;
}

include '../database/db_connection.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $db = connectDatabase();

    $stmt = $db->prepare("SELECT * FROM events WHERE id = :id");
    $stmt->bindParam(":id", $id, SQLITE3_INTEGER);
    $result = $stmt->execute();
    $event = $result->fetchArray(SQLITE3_ASSOC);

    $db-> close();
} else {
    die("Invalid event id");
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

<?php if ($event): ?>
    <form action="../handlers/edit_handler.php" method="post">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($event['id']); ?>">
        <label for="text">Name:  </label>
        <input type="text" name="name" value="<?php echo htmlspecialchars($event['name']); ?>" required><br><br>
        <label for="location">Location:  </label>
        <input type="text" name="location" value="<?php echo htmlspecialchars($event['location']); ?>" required><br><br>
        <label for="date">Date:  </label>
        <input type="date" name="date" value="<?php echo htmlspecialchars($event['date']); ?>" required><br><br>
        <label for="type">Type:
            <select name="type">
                <option value="">Select Type</option>
                <option value="Public" <?= ($event['type'] === 'Public') ? 'selected' : '' ?>>Public</option>
                <option value="Private" <?= ($event['type'] === 'Private') ? 'selected' : '' ?>>Private</option>
<!--                <option value=""> </option>-->
            </select>
        </label><br><br>

        <button type="submit">Update Event</button>
    </form>
<?php else: ?>
    <p>Event not found.</p>
<?php endif; ?>
</body>
</html>
