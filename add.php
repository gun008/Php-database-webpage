<?php
include 'db.php';

if(isset($_POST['submit'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $sql = "INSERT INTO users(name, email, phone)
            VALUES('$name', '$email', '$phone')";

    mysqli_query($conn, $sql);

    header("Location: index.php");  //is used for redirecting the user to another page.
    //So after the form is submitted and data is inserted into the database, the user is automatically sent to the homepage (or index page).
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add User</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Add User</h2>

<form method="POST">

    <input type="text" name="name" placeholder="Enter Name" required>

    <input type="email" name="email" placeholder="Enter Email" required>

    <input type="text" name="phone" placeholder="Enter Phone Number" required>

    <button type="submit" name="submit">Save</button>

</form>

</body>
</html>