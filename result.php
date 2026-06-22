<?php
// ============================================================
// result.php - Recommendation Result Page
// College Course Recommendation System
// ============================================================
// Displays the recommended course, reason, student summary,
// and a print button. Fetches record by ID from the database.
// ============================================================

require_once 'db.php';

// Validate ID parameter
$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    header("Location: index.php");
    exit;
}

// Fetch the assessment record
$stmt = $conn->prepare("SELECT * FROM student_assessments WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$record = $result->fetch_assoc();
$stmt->close();

if (!$record) {
    header("Location: index.php");
    exit;
}

// Helper: level badge HTML
function levelBadge(int $level): string {
    $stars = str_repeat('⭐', $level);
    if ($level >= 4) return "<span class='level-badge high'>{$stars} High ({$level}/5)</span>";
    if ($level >= 3) return "<span class='level-badge mid'>{$stars} Mid ({$level}/5)</span>";
    return "<span class='level-badge low'>{$stars} Low ({$level}/5)</span>";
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
$icon = $courseIcons[$record['recommended_course']] ?? '🎓';
$date = date("F d, Y g:i A", strtotime($record['created_at']));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Recommendation — College Course Recommendation System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- ===== HEADER ===== -->
<header class="site-header">
    <div class="container">
        <div class="header-icon">🎓</div>
        <h1>College Course Recommendation System</h1>
        <p>Your personalized course recommendation is ready!</p>
    </div>
</header>

<!-- ===== NAVIGATION ===== -->
<nav class="nav-bar no-print">
    <div class="container">
        <a href="index.php">📝 Assessment</a>
        <a href="records.php">📋 Records</a>
    </div>
</nav>

<!-- ===== MAIN CONTENT ===== -->
<main class="main-content">
    <div class="container">

        <!-- ===== RESULT HERO CARD ===== -->
        <div class="card">
            <div class="result-hero">
                <p style="color:var(--muted);font-size:.9rem;margin-bottom:4px;">
                    Hi, <strong><?= htmlspecialchars($record['full_name']) ?></strong>! Based on your answers, we recommend:
                </p>
                <div class="course-badge">
                    <?= $icon ?> <?= htmlspecialchars($record['recommended_course']) ?>
                </div>
                <p style="color:var(--muted);font-size:.85rem;">Assessment ID #<?= $record['id'] ?> &bull; <?= $date ?></p>
            </div>

            <div class="card-body">

                <!-- Reason Box -->
                <div class="reason-box">
                    <div class="reason-icon">💬</div>
                    <p><?= nl2br(htmlspecialchars($record['recommendation_reason'])) ?></p>
                </div>

                <!-- Action Buttons -->
                <div class="action-bar no-print">
                    <button class="btn btn-success" onclick="window.print()">
                        🖨️ Print Recommendation
                    </button>
                    <a href="index.php" class="btn btn-secondary">
                        🔄 New Assessment
                    </a>
                    <a href="records.php" class="btn btn-secondary">
                        📋 View All Records
                    </a>
                </div>
            </div>
        </div>

        <!-- ===== STUDENT SUMMARY CARD ===== -->
        <div class="card">
            <div class="card-header">
                <div class="card-icon">📋</div>
                <h2>Assessment Summary</h2>
            </div>
            <div class="card-body">
                <table class="summary-table">
                    <tbody>
                        <tr>
                            <th>👤 Full Name</th>
                            <td><?= htmlspecialchars($record['full_name']) ?></td>
                        </tr>
                        <tr>
                            <th>🎂 Age</th>
                            <td><?= $record['age'] ?> years old</td>
                        </tr>
                        <tr>
                            <th>📚 Favorite Subject</th>
                            <td><?= htmlspecialchars($record['favorite_subject']) ?></td>
                        </tr>
                        <tr>
                            <th>🎯 Hobby</th>
                            <td><?= htmlspecialchars($record['hobby']) ?></td>
                        </tr>
                        <tr>
                            <th>💪 Strongest Skill</th>
                            <td><?= htmlspecialchars($record['strongest_skill']) ?></td>
                        </tr>
                        <tr>
                            <th>🧠 Personality Type</th>
                            <td><?= htmlspecialchars($record['personality_type']) ?></td>
                        </tr>
                        <tr>
                            <th>🏢 Work Preference</th>
                            <td><?= htmlspecialchars($record['work_preference']) ?></td>
                        </tr>
                        <tr>
                            <th>🎯 Future Goal</th>
                            <td><?= htmlspecialchars($record['future_goal']) ?></td>
                        </tr>
                        <tr>
                            <th>💻 Technology Interest</th>
                            <td><?= levelBadge($record['technology_interest']) ?></td>
                        </tr>
                        <tr>
                            <th>🔢 Mathematics Level</th>
                            <td><?= levelBadge($record['mathematics_level']) ?></td>
                        </tr>
                        <tr>
                            <th>🎨 Creativity Level</th>
                            <td><?= levelBadge($record['creativity_level']) ?></td>
                        </tr>
                        <tr>
                            <th>🏆 Leadership Level</th>
                            <td><?= levelBadge($record['leadership_level']) ?></td>
                        </tr>
                        <tr style="background:#f0fdf4;">
                            <th>🎓 Recommended Course</th>
                            <td><strong style="color:var(--primary);"><?= $icon ?> <?= htmlspecialchars($record['recommended_course']) ?></strong></td>
                        </tr>
                        <tr>
                            <th>📅 Date Assessed</th>
                            <td><?= $date ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ===== HOW IT WORKS CARD (Defense Explanation) ===== -->
        <div class="card no-print">
            <div class="card-header">
                <div class="card-icon">🤖</div>
                <h2>How the Recommendation Works</h2>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <strong>About the Recommendation Engine:</strong><br><br>
                    The system uses <strong>IF-ELSE statements</strong> as a simple AI decision-making process.
                    It evaluates the student's interests, hobbies, skills, personality, and career goals to
                    recommend a suitable college course. The recommendation is based on <strong>predefined decision
                    rules</strong> rather than machine learning or external AI services.<br><br>
                    Your responses were analyzed against 9 decision rules covering courses such as
                    BS Information Technology, BS Computer Science, BS Multimedia Arts,
                    BS Business Administration, BS Nursing, BS Education, BS Medical Technology,
                    BS Tourism Management, and BS Information Systems.
                </div>
            </div>
        </div>

    </div>
</main>

<footer class="site-footer no-print">
    <p>🎓 College Course Recommendation System &bull; Powered by IF-ELSE Decision Logic</p>
</footer>

</body>
</html>
