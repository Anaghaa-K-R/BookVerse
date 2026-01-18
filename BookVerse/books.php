<?php
include('includes/header.php');
include('includes/db_connect.php');
?>

<h2 style="text-align:center; color:#3b5998; margin-top:20px;">Books</h2>

<div style="max-width:900px; margin:20px auto; overflow-x:auto;">
    <table style="width:100%; border-collapse:collapse; background:#f0f8ff; border-radius:15px; box-shadow:0 4px 10px rgba(0,0,0,0.1);">
        <thead>
            <tr style="background:#d6e6ff; text-align:left;">
                <th style="padding:12px; border-bottom:1px solid #ccc;">ID</th>
                <th style="padding:12px; border-bottom:1px solid #ccc;">Book Name</th>
                <th style="padding:12px; border-bottom:1px solid #ccc;">Genre</th>
                <th style="padding:12px; border-bottom:1px solid #ccc;">Author</th>
                <th style="padding:12px; border-bottom:1px solid #ccc;">Status</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $sql = "SELECT * FROM books";
        $result = mysqli_query($conn, $sql);

        if(mysqli_num_rows($result) > 0){
            while($book = mysqli_fetch_assoc($result)){
                $statusColor = $book['status'] == 'Available' ? 'green' : 'red';
                echo '<tr style="background:#f0f8ff;">';
                echo '<td style="padding:12px; border-bottom:1px solid #ccc;">' . $book['id'] . '</td>';
                echo '<td style="padding:12px; border-bottom:1px solid #ccc;">' . htmlspecialchars($book['title']) . '</td>';
                echo '<td style="padding:12px; border-bottom:1px solid #ccc;">' . htmlspecialchars($book['genre']) . '</td>';
                echo '<td style="padding:12px; border-bottom:1px solid #ccc;">' . htmlspecialchars($book['author']) . '</td>';
                echo '<td style="padding:12px; border-bottom:1px solid #ccc; color:'.$statusColor.';">' . htmlspecialchars($book['status']) . '</td>';
                echo '</tr>';
            }
        } else {
            echo '<tr><td colspan="5" style="text-align:center; padding:15px; color:red;">No books available.</td></tr>';
        }
        ?>
        </tbody>
    </table>
</div>

<?php include('includes/footer.php'); ?>
