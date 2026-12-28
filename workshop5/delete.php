<?php
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit('Invalid request.');
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    exit('Invalid course ID.');
}

try {

    $stmt = $pdo->prepare(
        "SELECT CourseImage FROM Courses WHERE CourseID = ?"
    );

    $stmt->execute([$id]);
    $course = $stmt->fetch();

    if (!$course) {
        exit('Course not found.');
    }

    $delete = $pdo->prepare(
        "DELETE FROM Courses WHERE CourseID = ?"
    );

    $delete->execute([$id]);

    if (!empty($course['CourseImage'])) {

        $imagePath = __DIR__ . '/uploads/' .
            basename($course['CourseImage']);

        if (is_file($imagePath)) {
            unlink($imagePath);
        }
    }

    header('Location: index.php');
    exit;

} catch (PDOException $e) {

    error_log($e->getMessage());
    exit('Course could not be deleted.');
}