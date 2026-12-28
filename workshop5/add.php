
<?php
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/connect.php';

$errors = [];

$title = '';
$description = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($title === '') {
        $errors[] = 'Course name is required.';
    }

    if ($description === '') {
        $errors[] = 'Description is required.';
    }

    $imageFile = null;

    if (!isset($_FILES['file']) ||
        $_FILES['file']['error'] === UPLOAD_ERR_NO_FILE) {

        $errors[] = 'Please select a course image.';

    } else {

        $file = $_FILES['file'];
        $maxSize = 2 * 1024 * 1024;

        $allowed = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp'
        ];

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'Image upload failed.';

        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'Maximum image size is 2 MB.';

        } else {

            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);

            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG and WEBP images allowed.';

            } else {

                $imageFile = bin2hex(random_bytes(16))
                    . '.' . $allowed[$mime];

                $imagePath = __DIR__ . '/uploads/' . $imageFile;

                if (!move_uploaded_file(
                    $file['tmp_name'],
                    $imagePath
                )) {
                    $errors[] = 'Image could not be saved.';
                    $imageFile = null;
                }
            }
        }
    }

    if (empty($errors)) {

        try {

            $stmt = $pdo->prepare(
                "INSERT INTO Courses
                (CourseName, Description, CourseImage)
                VALUES (:title, :description, :image)"
            );

            $stmt->execute([
                'title' => $title,
                'description' => $description,
                'image' => $imageFile
            ]);

            header('Location: index.php');
            exit;

        } catch (PDOException $e) {

            if ($imageFile !== null) {
                $path = __DIR__ . '/uploads/' . $imageFile;

                if (is_file($path)) {
                    unlink($path);
                }
            }

            error_log($e->getMessage());
            $errors[] = 'Course could not be saved.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Course</title>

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

    <h2>Add New Course</h2>

    <?php foreach ($errors as $error): ?>
        <p class="error">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endforeach; ?>

    <form method="POST" enctype="multipart/form-data">

        <label>Course Name</label>

        <input
            type="text"
            name="title"
            value="<?= htmlspecialchars($title) ?>"
            required
        >

        <label>Description</label>

        <textarea
            name="description"
            rows="5"
            required
        ><?= htmlspecialchars($description) ?></textarea>

        <label>Course Image (JPG, PNG or WEBP)</label>

        <input
            type="file"
            name="file"
            accept="image/jpeg,image/png,image/webp"
            required
        >

        <button type="submit">Save Course</button>

    </form>

    <p><a href="index.php">Back to Courses</a></p>

</div>

</body>
</html>
