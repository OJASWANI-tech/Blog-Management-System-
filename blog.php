<?php
require_once 'config.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$blog_id = intval($_GET['id']);
$sql = "SELECT blogs.*, categories.name as category_name FROM blogs LEFT JOIN categories ON blogs.category_id = categories.id WHERE blogs.id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $blog_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Blog not found.");
}

$blog = $result->fetch_assoc();
$imagePath = !empty($blog['image']) ? 'assets/img/' . htmlspecialchars($blog['image']) : 'https://placehold.co/1200x500?text=No+Image';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($blog['title']); ?> - BlogHub</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header>
    <div class="container">
        <h1><a href="index.php" style="color:inherit">Blog<span>Hub</span></a></h1>
    </div>
</header>

<div class="container">
    <div class="single-blog-header">
        <span class="blog-category" style="font-size:1rem;"><?php echo htmlspecialchars($blog['category_name']); ?></span>
        <h1 class="single-blog-title"><?php echo htmlspecialchars($blog['title']); ?></h1>
        <div class="single-blog-meta">
            Published on <?php echo date("F j, Y", strtotime($blog['created_at'])); ?>
        </div>
    </div>

    <img src="<?php echo $imagePath; ?>" alt="Blog Image" class="single-blog-img">

    <div class="single-blog-content">
        <?php echo nl2br(htmlspecialchars($blog['content'])); ?>
    </div>
</div>

</body>
</html>
