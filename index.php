<?php
require_once 'config.php';

// Fetch categories for the filter dropdown
$cat_query = "SELECT * FROM categories";
$cat_result = $conn->query($cat_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Premium Blog Hub</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>

<header>
    <div class="container">
        <h1>Blog<span>Hub</span></h1>
        <a href="admin/login.php" class="admin-btn">Admin Login</a>
    </div>
</header>

<div class="container">
    <div class="filters-section">
        <div class="filter-group">
            <label for="search">Search</label>
            <input type="text" id="search" placeholder="Search blogs by title...">
        </div>
        <div class="filter-group">
            <label for="category">Category</label>
            <select id="category">
                <option value="">All Categories</option>
                <?php while($cat = $cat_result->fetch_assoc()): ?>
                    <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="filter-group">
            <label for="date_filter">Date</label>
            <select id="date_filter">
                <option value="">Any Time</option>
                <option value="today">Today</option>
                <option value="week">This Week</option>
                <option value="month">This Month</option>
            </select>
        </div>
    </div>

    <div class="blog-grid" id="blog-container">
        <!-- Blogs will be loaded here via AJAX -->
    </div>
</div>

<script src="assets/js/script.js"></script>
</body>
</html>
