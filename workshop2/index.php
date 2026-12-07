
<?php
require_once 'functions.php';
require_once 'functions.php';

$featuredCourses = [
    [
        "title" => "Web Development Basics",
        "description" => "Learn HTML, CSS and JavaScript to build modern websites.",
        "image" => "images/html.png",
        "alt" => "HTML code displayed on a computer screen",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6"
        ]
    ],
    [
        "title" => "PHP Programming",
        "description" => "Learn server-side programming and dynamic websites using PHP.",
        "image" => "images/php.png",
        "alt" => "PHP programming logo",
        "category" => [
            "Level" => "Beginner",
            "Length" => "5"
        ]
    ],
    [
        "title" => "Advanced JavaScript",
        "description" => "Explore advanced JavaScript concepts and interactive applications.",
        "image" => "images/javascript.png",
        "alt" => "JavaScript logo",
        "category" => [
            "Level" => "Advanced",
            "Length" => "8"
        ]
    ],
    [
        "title" => "Database Management",
        "description" => "Understand databases, SQL queries and data management.",
        "image" => "images/database.png",
        "alt" => "Database illustration",
        "category" => [
            "Level" => "Beginner",
            "Length" => "4"
        ]
    ]
];

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");

$courseSummaries = getCourseSummaries($featuredCourses);

$totalWeeks = getTotalWeeks($featuredCourses);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Featured Courses</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 30px;
            background: #f4f6f9;
            color: #222;
        }

        h1, h2 {
            text-align: center;
        }

        .course-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 25px;
            max-width: 1100px;
            margin: 30px auto;
        }

        .course {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 3px 12px rgba(0,0,0,0.1);
            padding-bottom: 20px;
        }

        .course img {
            width: 100%;
            height: 170px;
            object-fit: cover;
        }

        .course h3 {
            padding: 0 15px;
            color: #2563eb;
        }

        .course p {
            padding: 0 15px;
            line-height: 1.6;
        }

        .category {
            display: inline-block;
            margin: 0 15px;
            padding: 6px 12px;
            background: #dbeafe;
            color: #1d4ed8;
            border-radius: 20px;
            font-size: 13px;
        }

        .info {
            max-width: 900px;
            margin: 30px auto;
            padding: 25px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.08);
        }

        li {
            margin: 12px 0;
        }
    </style>
</head>

<body>

    <h1>Our Featured Courses</h1>

    <div class="course-container">
        <?php foreach ($featuredCourses as $course): ?>
            <article class="course">
                <img
                    src="<?= htmlspecialchars($course["image"]) ?>"
                    alt="<?= htmlspecialchars($course["alt"]) ?>"
                >

                <h3><?= htmlspecialchars($course["title"]) ?></h3>

                <p><?= htmlspecialchars($course["description"]) ?></p>

                <span class="category">
                    <?= htmlspecialchars($course["category"]["Level"]) ?>
                </span>

                <p>
                    Duration:
                    <?= formatDuration((int)$course["category"]["Length"]) ?>
                </p>
            </article>
        <?php endforeach; ?>
    </div>

    <section class="info">
        <h2>Beginner Courses</h2>

        <div class="course-container">
            <?php foreach ($beginnerCourses as $course): ?>
                <article class="course">
                    <img
                        src="<?= htmlspecialchars($course["image"]) ?>"
                        alt="<?= htmlspecialchars($course["alt"]) ?>"
                    >

                    <h3><?= htmlspecialchars($course["title"]) ?></h3>

                    <p><?= htmlspecialchars($course["description"]) ?></p>

                    <span class="category">
                        <?= htmlspecialchars($course["category"]["Level"]) ?>
                    </span>

                    <p>
                        Duration:
                        <?= formatDuration((int)$course["category"]["Length"]) ?>
                    </p>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="info">
        <h2>Course at a Glance</h2>

        <ul>
            <?php foreach ($courseSummaries as $summary): ?>
                <li><?= htmlspecialchars($summary) ?></li>
            <?php endforeach; ?>
        </ul>
    </section>

    <section class="info">
        <h2>Total Study Time</h2>

        <p>
            Total study time:
            <strong><?= $totalWeeks ?> weeks</strong>
        </p>
    </section>

</body>
</html>
