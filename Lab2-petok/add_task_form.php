<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Task</title>
</head>
<body>
<h1>Add Task</h1>
<form action="add_task.php" method="POST">
    <label for="name">Title:  </label>
    <input type="text" name="title" id="title" required>
    <br />
    <br />
    <label for="deadline">Deadline:  </label>
    <input type="date" name="deadline" id="deadline" required>
    <br />
    <br />
<!--    <label for="priority">Priority:  </label>-->
<!--    <input type="text" name="priority" id="priority" required>-->
<!--    <label for="status">Status:  </label>-->
<!--    <input type="text" name="status" id="status" required>-->
    <label for="priority">Priority:
    <select name="priority">
        <option value="">Select Priority</option>
        <option value="Low">Low</option>
        <option value="Medium">Medium</option>
        <option value="High">High</option>
    </select></label><br><br>
    <label for="status">Status:
        <select name="status">
            <option value="">Select Status</option>
            <option value="Pending">Pending</option>
            <option value="Done">Done</option>
        </select></label><br><br>
    <button type="submit">Add Task</button>
</form>
</body>