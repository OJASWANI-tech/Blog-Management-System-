<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}
require_once '../config.php';

if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit;
}
$id = intval($_GET['id']);

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $short_desc = trim($_POST['short_description']);
    $content = trim($_POST['content']);
    $category_id = intval($_POST['category_id']);
    
    // Handle image upload if a new one is selected
    $imageName = $_POST['existing_image'];
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['image']['name'];
        $filetype = pathinfo($filename, PATHINFO_EXTENSION);
        
        if (in_array(strtolower($filetype), $allowed)) {
            $imageName = time() . '_' . $filename;
            if(!is_dir('../assets/img')) {
                mkdir('../assets/img', 0777, true);
            }
            move_uploaded_file($_FILES['image']['tmp_name'], '../assets/img/' . $imageName);
        } else {
            $error = "Only JPG, JPEG, PNG, and GIF files are allowed.";
        }
    }

    if (empty($error)) {
        $sql = "UPDATE blogs SET title=?, short_description=?, content=?, image=?, category_id=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssii", $title, $short_desc, $content, $imageName, $category_id, $id);
        
        if ($stmt->execute()) {
            $success = "Blog updated successfully!";
        } else {
            $error = "Failed to update blog.";
        }
    }
}

// Fetch current blog data
$stmt = $conn->prepare("SELECT * FROM blogs WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$blog_result = $stmt->get_result();
if ($blog_result->num_rows == 0) {
    header("Location: dashboard.php");
    exit;
}
$blog = $blog_result->fetch_assoc();

$cat_query = "SELECT * FROM categories";
$cat_result = $conn->query($cat_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Blog - BlogHub</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .form-container {
            background: var(--surface);
            padding: 30px;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            margin-top: 30px;
        }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 500; }
        .form-group input[type="text"], 
        .form-group select, 
        .form-group textarea {
            width: 100%; padding: 12px; border: 1px solid var(--border); border-radius: 8px; font-family: inherit; font-size: 1rem;
        }
        .form-group textarea { resize: vertical; min-height: 100px; }
        .content-area { min-height: 300px !important; }
        .msg { padding: 15px; border-radius: 8px; margin-bottom: 20px; }
        .msg.success { background: #dcfce7; color: #166534; }
        .msg.error { background: #fee2e2; color: #991b1b; }
        .current-img { max-width: 200px; margin-top: 10px; border-radius: 8px; }
    </style>
</head>
<body>

<header>
    <div class="container">
        <h1>Admin<span>Dashboard</span></h1>
        <a href="dashboard.php" class="admin-btn">Back to Dashboard</a>
    </div>
</header>

<div class="container">
    <div class="form-container">
        <h2>Edit Blog</h2>
        <?php if($error): ?><div class="msg error"><?php echo $error; ?></div><?php endif; ?>
        <?php if($success): ?><div class="msg success"><?php echo $success; ?></div><?php endif; ?>
        
        <form method="POST" action="" enctype="multipart/form-data">
            <div class="form-group">
                <label>Title</label>
                <input type="text" name="title" value="<?php echo htmlspecialchars($blog['title']); ?>" required>
            </div>
            
            <div class="form-group">
                <label>Category</label>
                <select name="category_id" required>
                    <?php while($cat = $cat_result->fetch_assoc()): ?>
                        <option value="<?php echo $cat['id']; ?>" <?php echo ($cat['id'] == $blog['category_id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat['name']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Change Image (Leave blank to keep current)</label>
                <input type="file" name="image" accept="image/*">
                <input type="hidden" name="existing_image" value="<?php echo htmlspecialchars($blog['image']); ?>">
                <?php if(!empty($blog['image'])): ?>
                    <div><img src="../assets/img/<?php echo htmlspecialchars($blog['image']); ?>" class="current-img"></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label>Short Description</label>
                <textarea name="short_description" required><?php echo htmlspecialchars($blog['short_description']); ?></textarea>
            </div>

            <div class="form-group">
                <label>Full Content</label>
                <textarea name="content" class="content-area" required><?php echo htmlspecialchars($blog['content']); ?></textarea>
            </div>

            <button type="submit" class="admin-btn">Update Blog</button>
        </form>
    </div>
</div>

</body>
</html>
