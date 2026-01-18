<?php
session_start();
include('includes/header.php');
include('includes/db_connect.php');

$alert = "";

// Handle form submission
if(isset($_POST['submit'])){
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $author = mysqli_real_escape_string($conn, $_POST['author']);
    $genre = mysqli_real_escape_string($conn, $_POST['genre']);
    
    $anonymous = isset($_POST['anonymous']) ? 1 : 0;

    if($anonymous){
        $contributor_name = NULL;
        $contributor_email = NULL;
    } else {
        $contributor_name = mysqli_real_escape_string($conn, $_POST['contributor_name']);
        $contributor_email = mysqli_real_escape_string($conn, $_POST['contributor_email']);
    }

    if(empty($title) || empty($author) || empty($genre) || (!$anonymous && (empty($contributor_name) || empty($contributor_email)))){
        $alert = "Please fill in all required fields.";
    } else {
        $sql = "INSERT INTO books (title, author, genre, contributor_name, contributor_email, anonymous) 
                VALUES ('$title', '$author', '$genre', ";
        $sql .= $anonymous ? "NULL, NULL, 1)" : "'$contributor_name', '$contributor_email', 0)";
        
        if(mysqli_query($conn, $sql)){
            $alert = "Book contributed successfully!";
        } else {
            $alert = "Error: " . mysqli_error($conn);
        }
    }
}
?>

<h2 style="text-align:center; color:#3b5998;">Contribute a Book</h2>

<?php if($alert != ""): ?>
    <p style="text-align:center; color:<?php echo strpos($alert,'Error')!==false?'red':'green'; ?>;"><?php echo $alert; ?></p>
<?php endif; ?>

<form method="POST" style="max-width:500px; margin:20px auto; background:#f0f8ff; padding:25px; border-radius:15px; box-shadow:0 4px 10px rgba(0,0,0,0.1);">
    <label>Book Title</label>
    <input type="text" name="title" placeholder="Enter book title" required style="width:100%; padding:12px; margin:5px 0 15px 0; border-radius:10px; border:1px solid #ccc;">

    <label>Author</label>
    <input type="text" name="author" placeholder="Enter author name" required style="width:100%; padding:12px; margin:5px 0 15px 0; border-radius:10px; border:1px solid #ccc;">

    <label>Genre</label>
    <input type="text" name="genre" placeholder="Enter genre" required style="width:100%; padding:12px; margin:5px 0 15px 0; border-radius:10px; border:1px solid #ccc;">

    <input type="checkbox" name="anonymous" id="anonymous" style="margin-right:5px;" onclick="toggleContributorFields(this)">
    <label for="anonymous">Submit anonymously</label><br><br>

    <div id="contributorFields">
        <label>Your Name</label>
        <input type="text" name="contributor_name" placeholder="Enter your name" style="width:100%; padding:12px; margin:5px 0 15px 0; border-radius:10px; border:1px solid #ccc;">

        <label>Your Email</label>
        <input type="email" name="contributor_email" placeholder="Enter your email" style="width:100%; padding:12px; margin:5px 0 15px 0; border-radius:10px; border:1px solid #ccc;">
    </div>

    <button type="submit" name="submit" style="width:100%; padding:14px; border:none; border-radius:10px; background:#3b5998; color:white; font-size:16px; cursor:pointer;">Add Book</button>
</form>

<script>
function toggleContributorFields(checkbox){
    document.getElementById('contributorFields').style.display = checkbox.checked ? 'none' : 'block';
}

// Initialize based on checkbox status
toggleContributorFields(document.getElementById('anonymous'));
</script>

<?php include('includes/footer.php'); ?>
