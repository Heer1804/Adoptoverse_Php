<?php
include 'UHeader.php';
include 'connect.php';

// Get logged-in username
$username = $_SESSION['username'] ?? null;
$loggedin = isset($username);

// Handle comment submission
if ($loggedin && isset($_POST['add_comment'])) {
    $blog_id = (int)$_POST['blog_id'];
    $comment = mysqli_real_escape_string($con, $_POST['comment']);

    // Update comments_count in tbl_blog
    mysqli_query($con, "UPDATE tbl_blog SET comments_count = comments_count + 1 WHERE blog_id = $blog_id");

    // Optionally store comment text elsewhere if needed

    // Refresh page to show updated comment count
    header("Location: ".$_SERVER['PHP_SELF']."#blog$blog_id");
    exit;
}

// Fetch all blogs
$query = "SELECT * FROM tbl_blog ORDER BY date_posted DESC";
$result = mysqli_query($con, $query);

$arr = [];
while ($row = mysqli_fetch_assoc($result)) {
    $arr[] = $row;
}
?>

<style>
/* Card hover effect */
.blog-card { transition: transform 0.3s, box-shadow 0.3s; border-radius: 12px; overflow: hidden; }
.blog-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,0,0,0.12); }
.blog-card img { height: 220px; object-fit: cover; border-bottom: 1px solid #e2e8f0; }
.blog-card .card-body { display: flex; flex-direction: column; padding: 15px; }
.blog-card .card-title { font-size: 1.25rem; font-weight: 600; margin-bottom: 0.5rem; }
.blog-card .card-text { flex-grow: 1; font-size: 0.95rem; color: #4b5563; }
.blog-card .card-meta { font-size: 0.85rem; color: #6b7280; margin-bottom: 10px; }
.blog-card .card-meta i { margin-right: 5px; }
.comment-form textarea { margin-bottom: 8px; }
.blog-card .card-text { display: -webkit-box; -webkit-line-clamp: 4; -webkit-box-orient: vertical; overflow: hidden; text-overflow: ellipsis; }
@media (max-width: 768px) { .blog-card img { height: 180px; } }
</style>

<div class="container mt-4">
    <h1 class="fw-bolder mb-4 text-success text-center">Our Blogs</h1>

    <div class="row g-4">
        <?php if (count($arr) > 0): ?>
            <?php foreach ($arr as $b): ?>
                <?php $blog_id = (int)$b['blog_id']; ?>
                <div class="col-lg-4 col-md-6 mb-4" id="blog<?= $blog_id ?>">
                    <div class="card h-100 shadow-sm blog-card">
                        <img src="<?= htmlspecialchars($b['image']) ?>" class="card-img-top" alt="Blog Image">

                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title text-success"><?= htmlspecialchars($b['title']) ?></h5>
                            <p class="card-meta">
                                <i class="bi bi-calendar"></i> <?= htmlspecialchars($b['date_posted']) ?> &nbsp; | &nbsp;
                                <i class="bi bi-person"></i> <?= htmlspecialchars($b['author']) ?> &nbsp; | &nbsp;
                                <i class="bi bi-chat"></i> <?= (int)$b['comments_count'] ?> Comments
                            </p>
                            <p class="card-text"><?= htmlspecialchars($b['content']) ?></p>

                            <?php if ($loggedin): ?>
                                <!-- Add Comment Form -->
                                <form method="post" class="comment-form mt-auto">
                                    <input type="hidden" name="blog_id" value="<?= $blog_id ?>">
                                    <textarea name="comment" class="form-control form-control-sm" rows="2" placeholder="Add a comment..." required></textarea>
                                    <button type="submit" name="add_comment" class="btn btn-success btn-sm mt-1">
                                        Post Comment
                                    </button>
                                </form>
                            <?php else: ?>
                                <p class="text-muted mt-auto">Log in to post a comment.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="text-muted text-center">No blogs available.</p>
        <?php endif; ?>
    </div>
</div>

<?php include 'UFooter.php'; ?>
