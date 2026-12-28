
<?php
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/connect.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    exit('Invalid course ID.');
}

$stmt = $pdo->prepare(
    "SELECT * FROM Courses WHERE CourseID = ?"
);
$stmt->execute([$id]);

$course = $stmt->fetch();

if (!$course) {
    exit('Course not found.');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['CourseName'] ?? '');
    $description = trim($_POST['Description'] ?? '');

    if ($name === '') {
        $errors[] = 'Course name is required.';
    }

    if ($description === '') {
        $errors[] = 'Description is required.';
    }

    $imageFile = $course['CourseImage'];
    $newImagePath = null;

    if (isset($_FILES['file']) &&
        $_FILES['file']['error'] !== UPLOAD_ERR_NO_FILE) {

        $file = $_FILES['file'];

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'Upload failed.';

        } elseif ($file['size'] > 2 * 1024 * 1024) {
            $errors[] = 'Image must be below 2 MB.';

        } else {

            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);

            $allowed = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp'
            ];

            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG and WEBP allowed.';

            } else {

                $newImage = bin2hex(random_bytes(16))
                    . '.' . $allowed[$mime];

                $newImagePath = __DIR__ . '/uploads/' . $newImage;

                if (move_uploaded_file(
                    $file['tmp_name'],
                    $newImagePath
                )) {
                    $imageFile = $newImage;
                } else {
                    $errors[] = 'Could not save image.';
                    $newImagePath = null;
                }
            }
        }
    }

    if (empty($errors)) {

        try {

            $update = $pdo->prepare(
                "UPDATE Courses
                 SET CourseName = ?,
                     Description = ?,
                     CourseImage = ?
                 WHERE CourseID = ?"
            );

            $update->execute([
                $name,
                $description,
                $imageFile,
                $id
            ]);

            if ($imageFile !== $course['CourseImage']
                && !empty($course['CourseImage'])) {

                $oldPath = __DIR__ . '/uploads/' .
                    basename($course['CourseImage']);

                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

            header('Location: index.php');
            exit;

        } catch (PDOException $e) {

            if ($newImagePath && is_file($newImagePath)) {
                unlink($newImagePath);
            }

            error_log($e->getMessage());
            $errors[] = 'Course could not be updated.';
        }
    }

    $course['CourseName'] = $name;
    $course['Description'] = $description;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Course</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 30px;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        input, textarea {
            width: 100%;
            padding: 10px;
            margin: 10px 0 20px;
            box-sizing: border-box;
        }

        button {
            background: #2563eb;
            color: white;
            border: none;
            padding: 12px 20px;
            cursor: pointer;
        }

        .error {
            color: red;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Edit Course</h2>

    <?php foreach ($errors as $error): ?>
        <p class="error">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endforeach; ?>

    <form method="POST" enctype="multipart/form-data">

        <label>Course Name</label>

        <input
            type="text"
            name="CourseName"
            value="<?= htmlspecialchars($course['CourseName']) ?>"
            required
        >

        <label>Description</label>

        <textarea
            name="Description"
            rows="5"
            required
        ><?= htmlspecialchars($course['Description']) ?></textarea>

        <label>Change Course Image (optional)</label>

        <input
            type="file"
            name="file"
            accept="image/jpeg,image/png,image/webp"
        >

        <button type="submit">Update Course</button>

    </form>

    <p><a href="index.php">Back to Courses</a></p>

</div>

</body>
</html>
