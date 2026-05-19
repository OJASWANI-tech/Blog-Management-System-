<?php
require_once 'config.php';

$where_clauses = ["1=1"];
$params = [];
$types = "";

if (isset($_POST['search']) && !empty(trim($_POST['search']))) {
    $search = "%" . trim($_POST['search']) . "%";
    $where_clauses[] = "(blogs.title LIKE ? OR blogs.content LIKE ?)";
    $types .= "ss";
    $params[] = &$search;
    $params[] = &$search;
}

if (isset($_POST['category']) && !empty($_POST['category'])) {
    $category_id = intval($_POST['category']);
    $where_clauses[] = "blogs.category_id = ?";
    $types .= "i";
    $params[] = &$category_id;
}

if (isset($_POST['date_filter']) && !empty($_POST['date_filter'])) {
    $filter = $_POST['date_filter'];
    if ($filter == 'today') {
        $where_clauses[] = "DATE(blogs.created_at) = CURDATE()";
    } elseif ($filter == 'week') {
        $where_clauses[] = "YEARWEEK(blogs.created_at, 1) = YEARWEEK(CURDATE(), 1)";
    } elseif ($filter == 'month') {
        $where_clauses[] = "MONTH(blogs.created_at) = MONTH(CURDATE()) AND YEAR(blogs.created_at) = YEAR(CURDATE())";
    }
}

$where_sql = implode(" AND ", $where_clauses);
$sql = "SELECT blogs.*, categories.name as category_name FROM blogs LEFT JOIN categories ON blogs.category_id = categories.id WHERE $where_sql ORDER BY blogs.created_at DESC";

$stmt = $conn->prepare($sql);

if ($types) {
    // Dynamically bind params
    $bind_names[] = $types;
    for ($i=0; $i<count($params);$i++) {
        $bind_name = 'bind' . $i;
        $$bind_name = $params[$i];
        $bind_names[] = &$$bind_name;
    }
    call_user_func_array(array($stmt, 'bind_param'), $bind_names);
}

$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $imagePath = !empty($row['image']) ? 'assets/img/' . htmlspecialchars($row['image']) : 'https://placehold.co/600x400?text=No+Image';
        echo '
        <div class="blog-card">
            <img src="'.$imagePath.'" alt="Blog Image" class="blog-img">
            <div class="blog-content">
                <span class="blog-category">'.htmlspecialchars($row['category_name']).'</span>
                <h3 class="blog-title">'.htmlspecialchars($row['title']).'</h3>
                <p class="blog-desc">'.htmlspecialchars($row['short_description']).'</p>
                <div class="blog-footer">
                    <span class="blog-date">'.date("M d, Y", strtotime($row['created_at'])).'</span>
                    <a href="blog.php?id='.$row['id'].'" class="read-more">Read More &rarr;</a>
                </div>
            </div>
        </div>
        ';
    }
} else {
    echo '<div style="grid-column: 1/-1; text-align:center; padding: 40px; color: var(--text-secondary);">No blogs found matching your criteria.</div>';
}

$stmt->close();
?>
