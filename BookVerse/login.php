<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include('includes/header.php');
include('includes/db_connect.php');

if(isset($_POST['login'])){
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username='$username'";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) == 1){
        $user = mysqli_fetch_assoc($result);
        if(password_verify($password, $user['password'])){
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            echo "<p style='color:green; text-align:center;'>Login successful! <a href='index.php'>Go to Home</a></p>";
        } else {
            echo "<p style='color:red; text-align:center;'>Incorrect password.</p>";
        }
    } else {
        echo "<p style='color:red; text-align:center;'>Username not found.</p>";
    }
}
?>

<h2 style="text-align:center; color:#3b5998;">Login</h2>
<form method="POST" style="max-width:400px; margin:20px auto; background:#f0f8ff; padding:25px; border-radius:15px; box-shadow:0 4px 10px rgba(0,0,0,0.1);">
    <label>Username</label>
    <input type="text" name="username" placeholder="Enter your username" required style="width:100%; padding:12px; margin:5px 0 15px 0; border-radius:10px; border:1px solid #ccc;">

    <label>Password</label>
    <input type="password" name="password" placeholder="Enter your password" required style="width:100%; padding:12px; margin:5px 0 15px 0; border-radius:10px; border:1px solid #ccc;">

    <button type="submit" name="login" style="width:100%; padding:14px; border:none; border-radius:10px; background:#3b5998; color:white; font-size:16px; cursor:pointer;">Login</button>
</form>

<?php include('includes/footer.php'); ?>
