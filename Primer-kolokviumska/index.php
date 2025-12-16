<?php

include "./database/db_connection.php";
require './jwt_helper.php';
session_start();

if(!isset($_SESSION['jwt']) || !decodeJWT($_SESSION['jwt'])){
    header("Location: ./pages/auth/login.php");
    exit;
}

$db = connectDatabase();

$query = "SELECT * FROM expenses";

$result = $db->query($query);

if (!$result) {
    die ("Error fetching expenses: " . $db->lastErrorMsg());
}

$expense = $result->fetchArray(SQLITE3_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Expenses</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid #ddd;
            padding: 8px;
        }
        th {
            background-color: #f2f2f2;
            text-align: left;
        }
    </style>
</head>
<body>
<div style="display: flex; align-items: center; justify-content: space-between">
    <h1>Expenses List</h1>
    <form action="./pages/create_form.php" method="post" style="display: inline">
        <input type="hidden" name="id" value="<?php echo $expense['id']?>">
        <button type="submit">Add Expense</button>
    </form>
</div>
<table>
    <thead>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Date</th>
        <th>Price</th>
        <th>Type</th>
    </tr>
    </thead>
    <tbody>
    <?php if($result): ?>
        <?php while($expense = $result->fetchArray(SQLITE3_ASSOC)): ?>
            <tr>
                <td><?php echo htmlspecialchars($expense['id']); ?></td>
                <td><?php echo htmlspecialchars($expense['name']); ?></td>
                <td><?php echo htmlspecialchars($expense['date'])?></td>
                <td><?php echo htmlspecialchars($expense['price'])?> $</td>
                <td><?php echo htmlspecialchars($expense['type'])?></td>
                <td>
                    <form action="./handlers/delete_handler.php" method="post" style="display: inline" >
                        <input type="hidden" name="id" value="<?php echo $expense['id']; ?>">
                        <button type="submit">Delete</button>
                    </form>
                    <form action="./pages/edit_form.php" method="get" style="display: inline">
                        <input type="hidden" name="id" value="<?php echo $expense['id']; ?>">
                        <button type="submit">Update</button>
                    </form>
                </td>
            </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr>
            <td colspan="5">No cameras found.</td>
        </tr>
    <?php endif; ?>
    </tbody>
</table>
</body>
<br />
<br />
<?php if (isset($_SESSION['error'])):
    echo $_SESSION['error']
    ?>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>

</html>
