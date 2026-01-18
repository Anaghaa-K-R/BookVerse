<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include('includes/header.php');
include('includes/db_connect.php');

if(isset($_POST['register'])){
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $occupation = mysqli_real_escape_string($conn, $_POST['occupation']);
    $membership_type = mysqli_real_escape_string($conn, $_POST['membership_type']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Hash password

    // Check if username or email already exists
    $check = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' OR email='$email'");
    if(mysqli_num_rows($check) > 0){
        echo "<p style='color:red; text-align:center;'>Username or Email already exists!</p>";
    } else {
        $sql = "INSERT INTO users (username, name, email, occupation, membership_type, password) VALUES ('$username','$name','$email','$occupation','$membership_type','$password')";
        if(mysqli_query($conn, $sql)){
            echo "<p style='color:green; text-align:center;'>Registration successful! <a href='login.php'>Login here</a></p>";
        } else {
            echo "<p style='color:red; text-align:center;'>Error: " . mysqli_error($conn) . "</p>";
        }
    }
}
?>

<h2 style="text-align:center; color:#3b5998;">Register</h2>
<form method="POST" style="max-width:450px; margin:20px auto; background:#f0f8ff; padding:25px; border-radius:15px; box-shadow:0 4px 10px rgba(0,0,0,0.1);">
    <label>Username</label>
    <input type="text" name="username" placeholder="Enter your username" required style="width:100%; padding:12px; margin:5px 0 15px 0; border-radius:10px; border:1px solid #ccc;">

    <label>Full Name</label>
    <input type="text" name="name" placeholder="Enter your full name" required style="width:100%; padding:12px; margin:5px 0 15px 0; border-radius:10px; border:1px solid #ccc;">

    <label>Email</label>
    <input type="email" name="email" placeholder="Enter your email" required style="width:100%; padding:12px; margin:5px 0 15px 0; border-radius:10px; border:1px solid #ccc;">

    <label>Occupation</label>
    <input type="text" name="occupation" placeholder="Enter your occupation" style="width:100%; padding:12px; margin:5px 0 15px 0; border-radius:10px; border:1px solid #ccc;">

    <label>Membership Type</label>
    <select name="membership_type" required style="width:100%; padding:12px; margin:5px 0 15px 0; border-radius:10px; border:1px solid #ccc;">
        <option value="">--Select Membership--</option>
        <option value="Golden">Golden</option>
        <option value="Silver">Silver</option>
        <option value="Platinum">Platinum</option>
        <option value="Student">Student</option>
    </select>

    <label>Password</label>
    <input type="password" name="password" placeholder="Enter your password" required style="width:100%; padding:12px; margin:5px 0 15px 0; border-radius:10px; border:1px solid #ccc;">

    <button type="submit" name="register" style="width:100%; padding:14px; border:none; border-radius:10px; background:#3b5998; color:white; font-size:16px; cursor:pointer;">Register</button>
</form>

<?php include('includes/footer.php'); ?>
