<?php

include "db_connection.php";

if(isset($_GET['id'])){
    $id = intval($_GET['id']);
    $db = connectDatabase();

    $stmt = $db->prepare("SELECT * FROM tasks WHERE id = :id");
    $stmt->bindParam(":id", $id, SQLITE3_INTEGER);
    $result = $stmt->execute();
    $task = $result->fetchArray(SQLITE3_ASSOC);

    $db->close();

} else {
    die("Invalid task ID");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Task</title>
</head>
<body>
<h1>Update Task</h1>

<?php if ($task): ?>
    <form action="update_task.php" method="post">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($task['id']); ?>">
        <label for="title">Title:  </label>
        <input type="text" name="title" value="<?php echo htmlspecialchars($task['title']); ?>" required><br><br>
        <label for="deadline">Deadline:  </label>
        <input type="date" name="deadline" value="<?php echo htmlspecialchars($task['deadline']); ?>" required><br><br>
<!--        <label for="priority">Priority:  </label>-->
<!--        <input type="text" name="priority" value="--><?php //echo htmlspecialchars($task['priority']); ?><!--" required><br><br>-->
<!--        <label for="status">Status:  </label>-->
<!--        <input type="text" name="status" value="--><?php //echo htmlspecialchars($task['status']); ?><!--" required><br><br>-->
        <label for="priority">Priority:
            <select name="priority">
                <option value="">Select Priority</option>
                <option value="Low" <?= ($task['priority'] === 'Low') ? 'selected' : '' ?>>Low</option>
                <option value="Medium" <?= ($task['priority'] === 'Medium') ? 'selected' : '' ?>>Medium</option>
                <option value="High" <?= ($task['priority'] === 'High') ? 'selected' : '' ?>>High</option>
                <option value=""> </option>
            </select>
        </label><br><br>

        <label for="status">Status:
            <select name="status">
                <option value="">Select Status</option>
                <option value="Pending" <?= ($task['status'] === 'Pending') ? 'selected' : '' ?>>Pending</option>
                <option value="Done" <?= ($task['status'] === 'Done') ? 'selected' : '' ?>>Done</option>
                <option value=""> </option>
            </select>
        </label><br><br>
        <button type="submit">Update Task</button>
    </form>
<?php else: ?>
    <p>Task not found.</p>
<?php endif; ?>
</body>
</html>
