<?php
require __DIR__ . '/connect.php';

$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

$where = [];
$params = [];

if ($search !== '') {
    $where[] = 'c.title LIKE :search';
    $params['search'] = '%' . $search . '%';
}

if ($filter !== '') {
    // Replace c.level with your real filter column (e.g. Level or CategoryName).
    $where[] = 'c.level = :filter';
    $params['filter'] = $filter;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql = ' FROM courses c'; // Replace with your MainTable name (and JOIN if needed).

$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages = max(1, (int) ceil($totalRecords / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT c.course_id, c.title, c.description, c.image, c.level'
     . $fromSql . $whereSql
     . ' ORDER BY c.course_id DESC LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();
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
        <h1 id="webtop">StudyHub</h1>

        <nav>
            <a href="index.php">Home</a>
            <a href="#courses">Courses</a>
            <a href="#resources">Resources</a>
            <a href="#media">Media</a>
            <a href="add.php">Add Course</a>
        </nav>

        <a href="#about" class="about">About us</a>
    </header>

    <main>
        <div class="top-row">
            <section id="home">
                <h2>Welcome to StudyHub</h2>
                <p>Find useful study materials, tutorials and learning resources in one place.</p>
                <figure>
                    <img src="assets/booksinlibrary.jpg" alt="Books arranged in a library" class="booksinlibrary">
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
            <h2>Courses</h2>

            <form method="get" action="index.php" class="search-form">
                <input type="search" name="q" placeholder="Search courses"
                       value="<?= htmlspecialchars($search) ?>">
                <select name="filter">
                    <option value="">All levels</option>
                    <option value="Beginner" <?= $filter === 'Beginner' ? 'selected' : '' ?>>Beginner</option>
                    <option value="Intermediate" <?= $filter === 'Intermediate' ? 'selected' : '' ?>>Intermediate</option>
                </select>
                <button type="submit">Search</button>
                <a href="index.php">Reset</a>
            </form>

            <div class="course-row resource-grid">
                <?php if (!$rows): ?>
                    <p>No records found.</p>
                <?php endif; ?>

                <?php foreach ($rows as $row): ?>
                    <article class="card">
                        <?php if (!empty($row['image'])): ?>
                            <img src="uploads/<?= rawurlencode($row['image']) ?>" alt="<?= htmlspecialchars($row['title']) ?>">
                        <?php endif; ?>
                        <h3><?= htmlspecialchars($row['title']) ?></h3>
                        <p><?= htmlspecialchars($row['description'] ?? '') ?></p>
                        <?php if (!empty($row['level'])): ?>
                            <span><?= htmlspecialchars($row['level']) ?></span>
                        <?php endif; ?>
                        <div class="card-actions">
                            <a href="edit.php?id=<?= (int) $row['course_id'] ?>">Edit</a>
                            <a href="delete.php?id=<?= (int) $row['course_id'] ?>">Delete</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <nav class="pagination" aria-label="Pagination">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <?php
                    $linkParams = ['page' => $i];
                    if ($search !== '') {
                        $linkParams['q'] = $search;
                    }
                    if ($filter !== '') {
                        $linkParams['filter'] = $filter;
                    }
                    $url = 'index.php?' . http_build_query($linkParams);
                    ?>
                    <a href="<?= htmlspecialchars($url) ?>"<?= $i === $page ? ' aria-current="page"' : '' ?>><?= $i ?></a>
                <?php endfor; ?>
            </nav>
        </section>

        <section id="resources">
            <h2>Study Resources</h2>
            <ul>
                <li><a href="https://www.codecademy.com/catalog/subject/web-development" target="_blank" rel="noopener noreferrer">Codecademy</a> - Web development tutorials.</li>
                <li><a href="https://www.khanacademy.org/" target="_blank" rel="noopener noreferrer">Khan Academy</a> - Free lessons and exercises.</li>
                <li><a href="https://www.w3schools.com/" target="_blank" rel="noopener noreferrer">W3Schools</a> - Beginner-friendly coding examples.</li>
            </ul>
        </section>

        <section id="media">
            <h2>Video Lesson</h2>
            <p>Watch this sample video using the player controls.</p>
            <video controls>
                <source src="assets/vido.mp4" type="video/mp4">
                Your browser does not support video.
            </video>

            <h2>Audio Resource</h2>
            <p>Listen to this sample audio.</p>
            <audio controls>
                <source src="assets/audio.mp3" type="audio/mpeg">
                Your browser does not support audio.
            </audio>
        </section>
    </main>

    <footer>
        <p>2026 StudyHub. Created for students.</p>
    </footer>

</body>
</html>