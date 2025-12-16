<?php
include './database/db_connection.php';
include './jwt_helper.php';


session_start();
$db = connectDatabase();

if (!isset($_SESSION['jwt']) || !decodeJWT($_SESSION['jwt'])) {
    header("Location: ../pages/auth/login.php");
    exit;
}

$query = "SELECT * FROM cameras";

$result = $db->query($query);

if(!$result){
    die("Database query failed." . $db->lastErrorMsg());
}

$camera = $result->fetchArray(SQLITE3_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Cameras</title>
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
    <h1>Cameras List</h1>
    <form action="./pages/create_form.php" method="post" style="display: inline">
        <input type="hidden" name="id" value="<?php echo $camera['id']; ?>">
        <button type="submit">Add Camera</button>
    </form>
</div>
<table>
    <thead>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Location</th>
        <th>Date</th>
        <th>Price</th>
        <th>Type</th>
    </tr>
    </thead>
    <tbody>
    <?php if($result): ?>
        <?php while($camera = $result->fetchArray(SQLITE3_ASSOC)): ?>
            <tr>
                <td><?php echo htmlspecialchars($camera['id']); ?></td>
                <td><?php echo htmlspecialchars($camera['name']); ?></td>
                <td><?php echo htmlspecialchars($camera['location']); ?></td>
                <td><?php echo htmlspecialchars($camera['date'])?></td>
                <td><?php echo htmlspecialchars($camera['price'])?> $</td>
                <td><?php echo htmlspecialchars($camera['type'])?></td>
                <td>
                    <form action="./handlers/delete_handler.php" method="post" style="display: inline" >
                        <input type="hidden" name="id" value="<?php echo $camera['id']; ?>">
                        <button type="submit">Delete</button>
                    </form>
                    <form action="./pages/edit_form.php" method="get" style="display: inline">
                        <input type="hidden" name="id" value="<?php echo $camera['id']; ?>">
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
<?php if (isset($_SESSION['error'])): ?>
    <br />
    <div style="background-color: #ffdddd; padding: 10px; border: 1px solid red; margin-bottom: 15px;">
        <strong><?php echo $_SESSION['error']; ?></strong>
    </div>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>
<br />
<br />

</html>
