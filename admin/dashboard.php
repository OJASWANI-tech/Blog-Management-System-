<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}
require_once '../config.php';

$sql = "SELECT blogs.id, blogs.title, categories.name as category, blogs.created_at FROM blogs LEFT JOIN categories ON blogs.category_id = categories.id ORDER BY blogs.created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - BlogHub</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 30px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: var(--surface);
            box-shadow: var(--shadow);
            border-radius: var(--border-radius);
            overflow: hidden;
        }
        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid var(--border);
        }
        th {
            background: #f1f5f9;
            font-weight: 600;
        }
        .action-links a {
            margin-right: 10px;
            font-weight: 500;
        }
        .delete-btn { color: #ef4444; }
        .edit-btn { color: var(--primary-color); }
    </style>
</head>
<body>

<header>
    <div class="container">
        <h1>Admin<span>Dashboard</span></h1>
        <div>
            <a href="../index.php" class="admin-btn" style="background:#64748b; margin-right:10px;">View Site</a>
            <a href="logout.php" class="admin-btn" style="background:#ef4444;">Logout</a>
        </div>
    </div>
</header>

<div class="container">
    <div class="admin-header">
        <h2>Manage Blogs</h2>
        <a href="add_blog.php" class="admin-btn">Add New Blog</a>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Category</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['title']); ?></td>
                    <td><?php echo htmlspecialchars($row['category']); ?></td>
                    <td><?php echo date("M d, Y", strtotime($row['created_at'])); ?></td>
                    <td class="action-links">
                        <a href="edit_blog.php?id=<?php echo $row['id']; ?>" class="edit-btn">Edit</a>
                        <a href="delete_blog.php?id=<?php echo $row['id']; ?>" class="delete-btn" onclick="return confirm('Are you sure you want to delete this blog?');">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="5" style="text-align:center;">No blogs found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>
