<?php
// ============================================================
// records.php - Assessment History & Search
// College Course Recommendation System
// ============================================================
// Lists all student assessment records stored in the database.
// Supports search by student name and shows summary statistics.
// ============================================================

require_once 'db.php';

// --- Search input ---
$search = trim($_GET['search'] ?? '');

// --- Stats: Total assessments ---
$totalResult = $conn->query("SELECT COUNT(*) AS total FROM student_assessments");
$totalRow    = $totalResult->fetch_assoc();
$totalCount  = $totalRow['total'];

// --- Stats: Most recommended course ---
$popResult   = $conn->query("SELECT recommended_course, COUNT(*) AS cnt FROM student_assessments GROUP BY recommended_course ORDER BY cnt DESC LIMIT 1");
$popRow      = $popResult->fetch_assoc();
$topCourse   = $popRow ? $popRow['recommended_course'] : 'N/A';

// --- Stats: Today's assessments ---
$todayResult = $conn->query("SELECT COUNT(*) AS cnt FROM student_assessments WHERE DATE(created_at) = CURDATE()");
$todayRow    = $todayResult->fetch_assoc();
$todayCount  = $todayRow['cnt'];

// --- Fetch records (with optional search) ---
if (!empty($search)) {
    $stmt = $conn->prepare("
        SELECT * FROM student_assessments
        WHERE full_name LIKE ?
        ORDER BY created_at DESC
    ");
    $like = "%" . $search . "%";
    $stmt->bind_param("s", $like);
    $stmt->execute();
    $records = $stmt->get_result();
    $stmt->close();
} else {
    $records = $conn->query("SELECT * FROM student_assessments ORDER BY created_at DESC");
}

// Course emoji map
$courseIcons = [
    'BS Information Technology'        => '💻',
    'BS Computer Science'              => '🖥️',
    'BS Multimedia Arts'               => '🎨',
    'BS Business Administration'       => '📈',
    'BS Nursing'                       => '🏥',
    'BS Education'                     => '📚',
    'BS Medical Technology'            => '🔬',
    'BS Tourism Management'            => '✈️',
    'BS Information Systems'           => '🗄️',
    'Bachelor of Science in Information Systems' => '🗄️',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assessment Records — College Course Recommendation System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- ===== HEADER ===== -->
<header class="site-header">
    <div class="container">
        <div class="header-icon">📋</div>
        <h1>Assessment Records</h1>
        <p>View and search all student course recommendation history.</p>
    </div>
</header>

<!-- ===== NAVIGATION ===== -->
<nav class="nav-bar">
    <div class="container">
        <a href="index.php">📝 Assessment</a>
        <a href="records.php" class="active">📋 Records</a>
    </div>
</nav>

<!-- ===== MAIN CONTENT ===== -->
<main class="main-content">
    <div class="container">

        <!-- ===== STATS ===== -->
        <div class="stats-row">
            <div class="stat-card">
                <div class="stat-num"><?= $totalCount ?></div>
                <div class="stat-label">Total Assessments</div>
            </div>
            <div class="stat-card">
                <div class="stat-num"><?= $todayCount ?></div>
                <div class="stat-label">Today's Assessments</div>
            </div>
            <div class="stat-card">
                <div class="stat-num" style="font-size:1rem;padding-top:8px;"><?= htmlspecialchars($topCourse) ?></div>
                <div class="stat-label">Top Recommended Course</div>
            </div>
        </div>

        <!-- ===== RECORDS CARD ===== -->
        <div class="card">
            <div class="card-header">
                <div class="card-icon">🔍</div>
                <h2>All Records <?php if (!empty($search)): ?><span style="font-weight:400;color:var(--muted)"> — searching for "<?= htmlspecialchars($search) ?>"</span><?php endif; ?></h2>
            </div>
            <div class="card-body">

                <!-- Search Bar -->
                <form method="GET" style="display:flex;gap:10px;margin-bottom:24px;">
                    <input type="text" name="search"
                        placeholder="🔍 Search by student name..."
                        value="<?= htmlspecialchars($search) ?>"
                        style="flex:1;padding:10px 16px;border:1.5px solid var(--border);border-radius:8px;font-size:.95rem;color:var(--text);">
                    <button type="submit" class="btn btn-primary" style="width:auto;padding:10px 20px;">
                        Search
                    </button>
                    <?php if (!empty($search)): ?>
                    <a href="records.php" class="btn btn-secondary" style="padding:10px 20px;">
                        Clear
                    </a>
                    <?php endif; ?>
                </form>

                <!-- Records Table -->
                <?php if ($records && $records->num_rows > 0): ?>
                <div class="records-table-wrap">
                    <table class="records-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Student Name</th>
                                <th>Age</th>
                                <th>Subject</th>
                                <th>Hobby</th>
                                <th>Recommended Course</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $records->fetch_assoc()):
                                $icon = $courseIcons[$row['recommended_course']] ?? '🎓';
                                $date = date("M d, Y", strtotime($row['created_at']));
                            ?>
                            <tr>
                                <td><?= $row['id'] ?></td>
                                <td><?= htmlspecialchars($row['full_name']) ?></td>
                                <td><?= $row['age'] ?></td>
                                <td><?= htmlspecialchars($row['favorite_subject']) ?></td>
                                <td><?= htmlspecialchars($row['hobby']) ?></td>
                                <td>
                                    <span class="course-tag">
                                        <?= $icon ?> <?= htmlspecialchars($row['recommended_course']) ?>
                                    </span>
                                </td>
                                <td><?= $date ?></td>
                                <td>
                                    <a href="result.php?id=<?= $row['id'] ?>"
                                       class="btn btn-secondary btn-sm">
                                       👁️ View
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="empty-state">
                    <div class="empty-icon">
                        <?= !empty($search) ? '🔍' : '📭' ?>
                    </div>
                    <p>
                        <?php if (!empty($search)): ?>
                            No records found for "<strong><?= htmlspecialchars($search) ?></strong>".
                            <a href="records.php">Clear search</a>
                        <?php else: ?>
                            No assessment records yet.
                            <a href="index.php">Take the first assessment!</a>
                        <?php endif; ?>
                    </p>
                </div>
                <?php endif; ?>

            </div>
        </div>

        <div style="text-align:center;">
            <a href="index.php" class="btn btn-primary" style="display:inline-flex;width:auto;">
                ➕ New Assessment
            </a>
        </div>

    </div>
</main>

<footer class="site-footer">
    <p>🎓 College Course Recommendation System &bull; Powered by IF-ELSE Decision Logic</p>
</footer>

</body>
</html>
