<?php
include 'db.php';

$result = mysqli_query($conn, "SELECT * FROM users");  //This PHP line runs a SQL query using MySQLi and stores the result
// $conn → your database connection object/resource
// mysqli_query() → executes the SQL query
// "SELECT * FROM users" → fetches all columns and rows from the users table
// $result → contains the query result set
?>

<!DOCTYPE html>
<html>
<head>
    <title>CRUD Application</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>User List</h2>

<a href="add.php" class="btn">Add User</a>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Action</th>
    </tr>

    <?php while($row = mysqli_fetch_assoc($result)) { ?> 
    <!-- This line starts a PHP while loop that fetches one row at a time from the query result and Returns it as an associative array. -->
    <!-- mysqli_fetch_assoc() is a very important PHP function used when working with MySQL databases. It is used to fetch one row at a time from a result set and return it as an associative array. -->
    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['name']; ?></td>
        <td><?php echo $row['email']; ?></td>
        <td><?php echo $row['phone']; ?></td>
        <td>
            <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a> 
            <!-- edit.php?id= This sends data to another page using a query string. -->
            |
            <a href="delete.php?id=<?php echo $row['id']; ?>"
               onclick="return confirm('Delete this user?')">
               Delete
            </a>
        </td>
    </tr>

    <?php } ?>

</table>

</body>
</html>