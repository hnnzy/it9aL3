<?php
include "db.php";

if(isset($_POST['register'])){
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if(empty($username) || empty($password)){
        $error = "All fields are required!";
    } else {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("INSERT INTO users(username, password) VALUES(?, ?)");
        if(!$stmt){
            die("Prepare failed: " . $conn->error);
        }

        $stmt->bind_param("ss", $username, $hashedPassword);

        if($stmt->execute()){
            header("Location: login.php");
            exit();
        } else {
            $error = "Username already exists or database error!";
        }
    }
}
?>

<h2>Register</h2>

<?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

<form method="POST">
    Username: <input type="text" name="username" required><br>
    Password: <input type="password" name="password" required><br>
    <button name="register">Register</button>
</form>
<a href="login.php">Already have an account? Login here</a>