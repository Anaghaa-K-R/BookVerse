<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include('includes/header.php');
include('includes/db_connect.php');
?>

<section class="welcome" style="text-align:center; padding:20px;">
    <h2 style="color:#3b5998;">Welcome to BookVerse</h2>
    <p>“The only thing that you absolutely have to know, is the location of the library.” – Albert Einstein</p>
</section>

<section class="search" style="text-align:center; margin:20px;">
    <form method="GET" style="display:inline-block; background:#f0f8ff; padding:20px; border-radius:15px; box-shadow:0 4px 10px rgba(0,0,0,0.1);">
        <input type="text" name="search" placeholder="Search books by title or author" style="width:250px; padding:12px; border-radius:10px; border:1px solid #ccc; margin-bottom:10px;">
        <br>
        <select name="genre" style="width:260px; padding:12px; border-radius:10px; border:1px solid #ccc; margin-bottom:10px;">
            <option value="">All Genres</option>
            <option value="Fiction / Novels">Fiction / Novels</option>
            <option value="Short Stories">Short Stories</option>
            <option value="Poetry">Poetry</option>
            <option value="Drama / Plays">Drama / Plays</option>
            <option value="Historical / Biographies">Historical / Biographies</option>
            <option value="Science / Technology">Science / Technology</option>
            <option value="Children’s Literature">Children’s Literature</option>
            <option value="Spiritual / Philosophical">Spiritual / Philosophical</option>
            <option value="Mystery / Thriller">Mystery / Thriller</option>
            <option value="Essays / Non-fiction">Essays / Non-fiction</option>
        </select>
        <br>
        <button type="submit" style="width:100%; padding:12px; border:none; border-radius:10px; background:#3b5998; color:white; cursor:pointer;">Search</button>
    </form>
</section>

<section class="results" style="max-width:600px; margin:20px auto; text-align:left;">
<?php
if(isset($_GET['search'])){
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $genre = mysqli_real_escape_string($conn, $_GET['genre']);

    $sql = "SELECT * FROM books WHERE (title LIKE '%$search%' OR author LIKE '%$search%')";
    if($genre != ""){
        $sql .= " AND genre='$genre'";
    }
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) > 0){
        while($book = mysqli_fetch_assoc($result)){
            $statusColor = $book['status'] == 'Available' ? 'green' : 'red';
            echo '<div style="background:#f0f8ff; padding:15px; border-radius:15px; margin-bottom:15px; box-shadow:0 4px 8px rgba(0,0,0,0.1);">';
            echo '<h3 style="color:#3b5998; margin:0 0 5px 0;">'.$book['title'].'</h3>';
            echo '<p style="margin:0;">Author: '.$book['author'].'</p>';
            echo '<p style="margin:0;">Genre: '.$book['genre'].'</p>';
            echo '<p style="margin:0; color:'.$statusColor.';">Status: '.$book['status'].'</p>';
            echo '</div>';
        }
    } else {
        echo '<p style="text-align:center; color:red;">Book not found.</p>';
    }
}
?>
</section>

<?php include('includes/footer.php'); ?>
