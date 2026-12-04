<?php
require_once 'functions.php';
require_once 'functions.php';

$featuredCourses = [
    [
        "title" => "Web Development",
        "description" => "Learn the basics of HTML and CSS.",
        "image" => "assets/laptop.jpg",
        "alt" => "Laptop used for web development",
        "link" => "https://www.codecademy.com/catalog/subject/web-development",
        "category" => [
            "Name" => "Programming",
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],
    [
        "title" => "Mathematics",
        "description" => "Improve your problem-solving skills.",
        "image" => "assets/math.jpg",
        "alt" => "Mathematics study material",
        "link" => "https://www.khanacademy.org/math",
        "category" => [
            "Name" => "Problem Solving",
            "Level" => "Beginner",
            "Length" => "8 weeks"
        ]
    ],
    [
        "title" => "Academic Writing",
        "description" => "Learn how to write clear assignments.",
        "image" => "assets/writing.jpg",
        "alt" => "Notebook and pen on a desk",
        "link" => "https://owl.purdue.edu/",
        "category" => [
            "Name" => "Writing",
            "Level" => "Intermediate",
            "Length" => "5 weeks"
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
    <title>StudyHub - Student Learning Platform</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <h1 id="webtop">StudynnHub</h1>

        <nav>
            <a href="#home">Home</a>
            <a href="#courses">Courses</a>
            <a href="#resources">Resources</a>
            <a href="#media">Media</a>
        </nav>

        <a href="#about" class="about">About us</a>
    </header>

    <main>
        <div class="top-row">
            <section id="home">
                <h2>Welcome to StudynnHub</h2>
                <p>Find useful study materials, tutorials and learning resources in one place.</p>
                <figure>
                    <img src="assests/booksinlibrary.jpg" alt="Books arranged in a library" class="booksinlibrary">
                    <figcaption>Build your knowledge one step at a time.</figcaption>
                </figure>
            </section>

            <aside id="about">
                <h2>Study Tips</h2>
                <ul>
                    <li>Make a daily study plan.</li>
                    <li>Take short breaks.</li>
                    <li>Practise what you learn.</li>
                    <li>Revise your notes regularly.</li>
                </ul>

                <h2>Latest Announcement</h2>
                <p>New HTML and CSS learning resources are now available.</p>
            </aside>
        </div>

        <section id="courses">
            <h2>Popular Courses</h2>

            <div class="course-row">
                <?php foreach ($featuredCourses as $course): ?>
                    <article>
                        <h3><?= $course["title"] ?></h3>
                        <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
                        <p><?= $course["description"] ?></p>
                        <span><?= $course["category"]["Name"] ?></span>
                        <a href="<?= $course["link"] ?>" target="_blank">Learn more</a>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <section id="beginner-courses">
            <h2>Beginner Courses</h2>

            <div class="course-row">
                <?php foreach ($beginnerCourses as $course): ?>
                    <article>
                        <h3><?= $course["title"] ?></h3>
                        <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
                        <p><?= $course["description"] ?></p>
                        <span><?= $course["category"]["Level"] ?></span>
                        <a href="<?= $course["link"] ?>" target="_blank">Learn more</a>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <section id="course-glance">
            <h2>Course at a glance</h2>
            <ul>
                <?php foreach ($courseSummaries as $summary): ?>
                    <li><?= $summary ?></li>
                <?php endforeach; ?>
            </ul>
            <p>Total study time: <?= formatDuration($totalWeeks) ?></p>
        </section>

        <section id="resources">
            <h2>Study Resources</h2>
            <ul>
                <li><a href="https://www.codecademy.com/catalog/subject/web-development" target="_blank">Codecademy</a> - Web development tutorials.</li>
                <li><a href="https://www.khanacademy.org/" target="_blank">Khan Academy</a> - Free lessons and exercises.</li>
                <li><a href="https://www.w3schools.com/" target="_blank">W3Schools</a> - Beginner-friendly coding examples.</li>
            </ul>
        </section>

        <section id="media">
            <h2>Video Lesson</h2>
            <p>Watch this sample video using the player controls.</p>
            <video controls>
                <source src="assets/vido.mp4" type="video.mp4">
                Your browser does not support video.
            </video>

            <h2>Audio Resource</h2>
            <p>Listen to this sample audio.</p>
            <audio controls>
                <source src="assets/audio.mp3" type="audio.mpeg">
                Your browser does not support audio.
            </audio>
        </section>
    </main>

    <footer>
        <p>2026 StudyHub. Created for students.</p>
    </footer>

</body>
</html>