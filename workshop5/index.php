
<?php
require_once __DIR__ . '/session_config.php';
require_once __DIR__ . '/connect.php';

$search = trim($_GET['search'] ?? '');
$filter = trim($_GET['filter'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;

$where = [];
$params = [];

if ($search !== '') {
    $where[] = '(CourseName LIKE :search1 OR Description LIKE :search2)';
    $params['search1'] = '%' . $search . '%';
    $params['search2'] = '%' . $search . '%';
}

if ($filter !== '') {
    $where[] = 'CourseName = :filter';
    $params['filter'] = $filter;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';

$count = $pdo->prepare('SELECT COUNT(*) FROM Courses' . $whereSql);
$count->execute($params);

$totalRecords = (int)$count->fetchColumn();
$totalPages = max(1, (int)ceil($totalRecords / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT CourseID, CourseName, Description, CourseImage
        FROM Courses' . $whereSql .
        ' ORDER BY CourseID DESC LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);

foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();

$courses = $stmt->fetchAll();

$filterStmt = $pdo->query(
    'SELECT DISTINCT CourseName FROM Courses ORDER BY CourseName'
);
$filterOptions = $filterStmt->fetchAll(PDO::FETCH_COLUMN);

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Course Management</title>

<style>
* {
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #f4f6f9;
    color: #222;
    margin: 0;
    padding: 30px;
}

.container {
    max-width: 1100px;
    margin: auto;
}

h1 {
    text-align: center;
    color: #2563eb;
}

.top-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    margin: 25px 0;
}

.search-form {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

input, select, button, .add-button {
    padding: 11px;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 14px;
}

button, .add-button {
    background: #2563eb;
    color: white;
    border: none;
    cursor: pointer;
    text-decoration: none;
}

.reset-button {
    color: #2563eb;
    text-decoration: none;
    padding: 10px;
}

.auth-links {
    text-align: right;
    margin-bottom: 20px;
}

.auth-links a {
    display: inline-block;
    padding: 9px 14px;
    margin-left: 6px;
    background: #2563eb;
    color: white;
    text-decoration: none;
    border-radius: 5px;
}

.course-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
}

.course-card {
    background: white;
    border-radius: 10px;
    padding: 18px;
    box-shadow: 0 2px 8px #00000012;
}

.course-card img {
    width: 100%;
    height: 170px;
    object-fit: cover;
    border-radius: 7px;
}

.course-card h2 {
    color: #2563eb;
    font-size: 20px;
}

.actions {
    display: flex;
    gap: 10px;
    margin-top: 15px;
    align-items: center;
}

.edit-button {
    background: #16a34a;
    color: white;
    padding: 9px 13px;
    border-radius: 5px;
    text-decoration: none;
}

.delete-button {
    background: #dc2626;
}

.empty-message {
    text-align: center;
    padding: 30px;
    background: white;
    border-radius: 8px;
}

.pagination {
    text-align: center;
    margin: 30px;
}

.pagination a {
    display: inline-block;
    padding: 9px 13px;
    margin: 4px;
    background: white;
    color: #2563eb;
    border: 1px solid #2563eb;
    border-radius: 5px;
    text-decoration: none;
}

.pagination a.active {
    background: #2563eb;
    color: white;
}

@media(max-width: 600px) {
    body {
        padding: 15px;
    }
}
</style>
</head>

<body>
<div class="container">

<h1>Course Management</h1>

<div class="auth-links">

<?php if (isset($_SESSION['user_id'])): ?>

    Welcome, <?= e($_SESSION['username']) ?> |
    <a href="logout.php">Logout</a>

<?php else: ?>

    <a href="register.php">Register</a>
    <a href="login.php">Login</a>

<?php endif; ?>

</div>

<div class="top-bar">

<form class="search-form" method="get" action="index.php">

<input
    type="search"
    name="search"
    placeholder="Search courses..."
    value="<?= e($search) ?>"
>

<select name="filter">
    <option value="">All Courses</option>

    <?php foreach ($filterOptions as $option): ?>
        <option value="<?= e($option) ?>"
            <?= $filter === $option ? 'selected' : '' ?>>
            <?= e($option) ?>
        </option>
    <?php endforeach; ?>
</select>

<button type="submit">Search</button>
<a class="reset-button" href="index.php">Reset</a>

</form>

<a class="add-button" href="add.php">+ Add Course</a>

</div>

<?php if ($courses): ?>

<div class="course-grid">

<?php foreach ($courses as $course): ?>

<article class="course-card">

<?php if (!empty($course['CourseImage'])): ?>
<img
    src="uploads/<?= e(basename($course['CourseImage'])) ?>"
    alt="<?= e($course['CourseName']) ?>"
>
<?php endif; ?>

<h2><?= e($course['CourseName']) ?></h2>

<p><?= nl2br(e($course['Description'])) ?></p>

<div class="actions">

<a class="edit-button"
   href="edit.php?id=<?= (int)$course['CourseID'] ?>">
   Edit
</a>

<form action="delete.php" method="post"
      onsubmit="return confirm('Are you sure you want to delete this course?');">

<input type="hidden" name="id"
       value="<?= (int)$course['CourseID'] ?>">

<button class="delete-button" type="submit">Delete</button>

</form>

</div>
</article>

<?php endforeach; ?>

</div>

<?php else: ?>

<p class="empty-message">No courses found.</p>

<?php endif; ?>

<div class="pagination">

<?php for ($i = 1; $i <= $totalPages; $i++): ?>

<?php
$linkParams = ['page' => $i];

if ($search !== '') {
    $linkParams['search'] = $search;
}

if ($filter !== '') {
    $linkParams['filter'] = $filter;
}

$url = 'index.php?' . http_build_query($linkParams);
?>

<a class="<?= $page === $i ? 'active' : '' ?>"
   href="<?= e($url) ?>">
   <?= $i ?>
</a>

<?php endfor; ?>

</div>

</div>
</body>
</html>
