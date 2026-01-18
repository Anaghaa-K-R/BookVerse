<?php
session_start();
include('includes/header.php');
include('includes/db_connect.php');

$verified = false;
$alert = "";

// Handle user verification
if(isset($_POST['verify'])){
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username='$username'";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) == 1){
        $user = mysqli_fetch_assoc($result);
        if(password_verify($password, $user['password'])){
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $verified = true;
        } else {
            $alert = "Incorrect password.";
        }
    } else {
        $alert = "Username not found.";
    }
}

// Handle feedback submission
if(isset($_POST['submit']) && isset($_SESSION['user_id'])){
    $type = mysqli_real_escape_string($conn, $_POST['type']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    $anonymous = isset($_POST['anonymous']);
    $user_id = $anonymous ? "NULL" : $_SESSION['user_id'];

    if(empty($type) || empty($message)){
        $alert = "Please fill in all fields.";
    } else {
        $sql = "INSERT INTO feedback (user_id, type, message) VALUES ($user_id, '$type', '$message')";
        if(mysqli_query($conn, $sql)){
            $alert = "Feedback submitted successfully!";
        } else {
            $alert = "Error: " . mysqli_error($conn);
        }
    }
}
?>

<h2 style="text-align:center; color:#3b5998;">Submit Feedback</h2>

<?php if($alert != ""): ?>
    <p style="text-align:center; color:red;"><?php echo $alert; ?></p>
<?php endif; ?>

<?php if(!$verified && !isset($_SESSION['user_id'])): ?>
<form method="POST" style="max-width:400px; margin:20px auto; background:#f0f8ff; padding:25px; border-radius:15px; box-shadow:0 4px 10px rgba(0,0,0,0.1);">
    <label>Username</label>
    <input type="text" name="username" placeholder="Enter your username" required style="width:100%; padding:12px; margin:5px 0 15px 0; border-radius:10px; border:1px solid #ccc;">

    <label>Password</label>
    <input type="password" name="password" placeholder="Enter your password" required style="width:100%; padding:12px; margin:5px 0 15px 0; border-radius:10px; border:1px solid #ccc;">

    <button type="submit" name="verify" style="width:100%; padding:14px; border:none; border-radius:10px; background:#3b5998; color:white; font-size:16px; cursor:pointer;">Verify User</button>
</form>
<?php else: ?>
<form method="POST" style="max-width:500px; margin:20px auto; background:#f0f8ff; padding:25px; border-radius:15px; box-shadow:0 4px 10px rgba(0,0,0,0.1);">
    <label>Feedback Type</label>
    <select name="type" required style="width:100%; padding:12px; margin:5px 0 15px 0; border-radius:10px; border:1px solid #ccc;">
        <option value="">--Select Type--</option>
        <option value="Complaint">Complaint</option>
        <option value="Suggestion">Suggestion</option>
        <option value="Other">Other</option>
    </select>

    <label>Your Feedback</label>
    <textarea name="message" placeholder="Type your feedback here..." required style="width:100%; padding:12px; margin:5px 0 15px 0; border-radius:10px; border:1px solid #ccc; min-height:120px;"></textarea>

    <input type="checkbox" name="anonymous" id="anonymous" style="margin-right:5px;">
    <label for="anonymous">Submit anonymously</label><br><br>

    <button type="submit" name="submit" style="width:100%; padding:14px; border:none; border-radius:10px; background:#3b5998; color:white; font-size:16px; cursor:pointer;">Submit Feedback</button>
</form>
<?php endif; ?>

<?php include('includes/footer.php'); ?>
