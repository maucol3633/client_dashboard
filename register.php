<?php
include "db.php";

$message = "";

if (isset($_POST['submit'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (name, email, password) 
            VALUES ('$name', '$email', '$password')";

    if ($conn->query($sql) === TRUE) {
        $message = "Registration successful!";
    } else {
        $message = "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
</head>
<body>

<h2>Create Account</h2>

<?php if ($message != "") echo "<p>$message</p>"; ?>

<form action="" method="POST">
    <input type="text" name="name" placeholder="Full Name" required><br><br>
    
    <input type="email" name="email" placeholder="Email" required><br><br>
    
    <input type="password" name="password" placeholder="Password" required><br><br>

    <button type="submit" name="submit">Register</button>
</form>

</body>
</html>