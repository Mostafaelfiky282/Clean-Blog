<?php
// Database connection
$conn = mysqli_connect("localhost", "root", "", "clean_blog");
if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}

// Assume $post_id is set to the current post's ID
$post_id = $_GET['id']; // or retrieve from context

// Fetch comments related to the post
$sql = "SELECT users.username, comments.content, comments.created_at 
        FROM comments 
        JOIN users ON comments.user_id = users.id 
        WHERE comments.post_id = '$post_id' 
        ORDER BY comments.created_at DESC";

$result = mysqli_query($conn, $sql);

?>

<!-- Bootstrap comments section -->
<div class="container mt-5">
    <h3>Comments</h3>
    
    <?php
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            ?>
            <!-- Comment card -->
            <div class="card mb-3">
                <div class="card-body">
                    <h5 class="card-title"><?php echo htmlspecialchars($row['username']); ?></h5>
                    <p class="card-text"><?php echo htmlspecialchars($row['content']); ?></p>
                    <p class="card-text">
                        <small class="text-muted">Posted on <?php echo date("F j, Y, g:i a", strtotime($row['created_at'])); ?></small>
                    </p>
                </div>
            </div>
            <?php
        }
    } else {
        echo "<p>No comments yet. Be the first to comment!</p>";
    }
    
    mysqli_close($conn);
    ?>
</div>
