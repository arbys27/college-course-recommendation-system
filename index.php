<?php
// ============================================================
// index.php - Student Assessment Form
// College Course Recommendation System
// ============================================================
// This page collects the student's personal info, interests,
// skills, and preferences. On submission, it runs the IF-ELSE
// recommendation engine and saves results to the database.
// ============================================================

require_once 'db.php';

$errors  = [];
$success = false;
$result_id = null;

// ============================================================
// PROCESS FORM SUBMISSION
// ============================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // --- Sanitize & collect inputs ---
    $full_name          = trim(htmlspecialchars($_POST['full_name'] ?? ''));
    $age                = intval($_POST['age'] ?? 0);
    $favorite_subject   = trim($_POST['favorite_subject'] ?? '');
    $hobby              = trim($_POST['hobby'] ?? '');
    $strongest_skill    = trim($_POST['strongest_skill'] ?? '');
    $personality_type   = trim($_POST['personality_type'] ?? '');
    $work_preference    = trim($_POST['work_preference'] ?? '');
    $future_goal        = trim($_POST['future_goal'] ?? '');
    $technology_interest = intval($_POST['technology_interest'] ?? 0);
    $mathematics_level   = intval($_POST['mathematics_level'] ?? 0);
    $creativity_level    = intval($_POST['creativity_level'] ?? 0);
    $leadership_level    = intval($_POST['leadership_level'] ?? 0);

    // --- Input Validation ---
    if (empty($full_name))         $errors[] = "Full name is required.";
    if ($age < 14 || $age > 25)    $errors[] = "Age must be between 14 and 25.";
    if (empty($favorite_subject))  $errors[] = "Please select a favorite subject.";
    if (empty($hobby))             $errors[] = "Please select a hobby.";
    if (empty($strongest_skill))   $errors[] = "Please select your strongest skill.";
    if (empty($personality_type))  $errors[] = "Please select a personality type.";
    if (empty($work_preference))   $errors[] = "Please select a work preference.";
    if (empty($future_goal))       $errors[] = "Please select a future goal.";
    if ($technology_interest < 1 || $technology_interest > 5) $errors[] = "Technology interest must be 1–5.";
    if ($mathematics_level   < 1 || $mathematics_level   > 5) $errors[] = "Mathematics level must be 1–5.";
    if ($creativity_level    < 1 || $creativity_level    > 5) $errors[] = "Creativity level must be 1–5.";
    if ($leadership_level    < 1 || $leadership_level    > 5) $errors[] = "Leadership level must be 1–5.";

    // ============================================================
    // IF-ELSE RECOMMENDATION ENGINE
    // ============================================================
    // "The system uses IF-ELSE statements as a simple AI decision-
    //  making process. It evaluates the student's interests, hobbies,
    //  skills, personality, and career goals to recommend a suitable
    //  college course. The recommendation is based on predefined
    //  decision rules rather than machine learning or external
    //  AI services."
    // ============================================================

    if (empty($errors)) {

        // RULE 1: ICT/Computer + Coding + High Tech Interest → BS IT
        if ($favorite_subject === 'ICT/Computer'
            && $hobby === 'Coding'
            && $technology_interest >= 4
        ) {
            $recommended_course   = 'BS Information Technology';
            $recommendation_reason = 'You enjoy technology, computers, and software-related activities. '
                . 'Your passion for coding and strong interest in technology make BS Information Technology '
                . 'the ideal course for you. This program will sharpen your software development, networking, '
                . 'and systems administration skills.';

        // RULE 2: Mathematics + Problem Solving + High Math Level → BS CS
        } elseif ($favorite_subject === 'Mathematics'
            && $strongest_skill === 'Problem Solving'
            && $mathematics_level >= 4
        ) {
            $recommended_course   = 'BS Computer Science';
            $recommendation_reason = 'You have strong analytical and logical thinking skills. '
                . 'Your love for mathematics and natural aptitude for problem solving align perfectly '
                . 'with BS Computer Science, a program focused on algorithms, data structures, and '
                . 'computational theory.';

        // RULE 3: Drawing OR Video Editing + High Creativity → BS Multimedia Arts
        } elseif (($hobby === 'Drawing' || $hobby === 'Video Editing')
            && $creativity_level >= 4
        ) {
            $recommended_course   = 'BS Multimedia Arts';
            $recommendation_reason = 'You are highly creative and interested in digital design and visual '
                . 'content creation. BS Multimedia Arts will allow you to channel your artistic talents '
                . 'into animation, graphic design, video production, and interactive media.';

        // RULE 4: Own Business + High Leadership → BS Business Administration
        } elseif ($future_goal === 'Own Business'
            && $leadership_level >= 4
        ) {
            $recommended_course   = 'BS Business Administration';
            $recommendation_reason = 'You show leadership potential and entrepreneurial interest. '
                . 'BS Business Administration equips you with essential skills in management, marketing, '
                . 'finance, and operations — everything you need to build and run your own enterprise.';

        // RULE 5: Helping People + Work in Healthcare → BS Nursing
        } elseif ($hobby === 'Helping People'
            && $work_preference === 'Work in Healthcare'
        ) {
            $recommended_course   = 'BS Nursing';
            $recommendation_reason = 'You are interested in healthcare and helping others. '
                . 'BS Nursing combines your compassion with clinical training, preparing you to care for '
                . 'patients and make a meaningful difference in people\'s lives.';

        // RULE 6: Communication + Work with People → BS Education
        } elseif ($strongest_skill === 'Communication'
            && $work_preference === 'Work with People'
        ) {
            $recommended_course   = 'BS Education';
            $recommendation_reason = 'You communicate well and may enjoy teaching and mentoring. '
                . 'BS Education will hone your ability to inspire, guide, and shape the minds of the '
                . 'next generation — a truly rewarding career path.';

        // RULE 7: Science + Work in Healthcare → BS Medical Technology
        } elseif ($favorite_subject === 'Science'
            && $work_preference === 'Work in Healthcare'
        ) {
            $recommended_course   = 'BS Medical Technology';
            $recommendation_reason = 'You are interested in science and healthcare. '
                . 'BS Medical Technology blends laboratory science with clinical practice, enabling you '
                . 'to perform diagnostic tests and support patient care behind the scenes.';

        // RULE 8: Photography OR Traveling → BS Tourism Management
        } elseif ($hobby === 'Photography' || $hobby === 'Traveling') {
            $recommended_course   = 'BS Tourism Management';
            $recommendation_reason = 'You enjoy travel, culture, and interacting with people. '
                . 'BS Tourism Management opens doors to the exciting world of hospitality, event planning, '
                . 'tour operations, and cultural exchange.';

        // RULE 9: Work with Data + High Math Level → BS Information Systems
        } elseif ($work_preference === 'Work with Data'
            && $mathematics_level >= 4
        ) {
            $recommended_course   = 'BS Information Systems';
            $recommendation_reason = 'You enjoy organizing information and working with data-driven solutions. '
                . 'BS Information Systems focuses on database management, business analytics, and bridging '
                . 'the gap between technology and organizational needs.';

        // DEFAULT RULE: Fallback when no specific rule matches
        } else {
            $recommended_course   = 'Bachelor of Science in Information Systems';
            $recommendation_reason = 'Based on your interests and skills, Information Systems offers a '
                . 'balanced combination of technology, business, and problem-solving opportunities. '
                . 'This versatile program prepares graduates for a wide range of careers in both the '
                . 'private and public sectors.';
        }

        // ============================================================
        // Save assessment to database
        // ============================================================
        $stmt = $conn->prepare("
            INSERT INTO student_assessments
                (full_name, age, favorite_subject, hobby, strongest_skill,
                 personality_type, work_preference, future_goal,
                 technology_interest, mathematics_level, creativity_level,
                 leadership_level, recommended_course, recommendation_reason)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->bind_param(
            "siisssssiiiiss",
            $full_name, $age, $favorite_subject, $hobby, $strongest_skill,
            $personality_type, $work_preference, $future_goal,
            $technology_interest, $mathematics_level, $creativity_level,
            $leadership_level, $recommended_course, $recommendation_reason
        );

        if ($stmt->execute()) {
            $result_id = $stmt->insert_id;
            // Redirect to result page
            header("Location: result.php?id=" . $result_id);
            exit;
        } else {
            $errors[] = "Database error: " . $stmt->error;
        }

        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course Assessment — College Course Recommendation System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- ===== HEADER ===== -->
<header class="site-header">
    <div class="container">
        <div class="header-icon">🎓</div>
        <h1>College Course Recommendation System</h1>
        <p>Answer a few questions about yourself and we'll recommend the best college course for you.</p>
    </div>
</header>

<!-- ===== NAVIGATION ===== -->
<nav class="nav-bar">
    <div class="container">
        <a href="index.php" class="active">📝 Assessment</a>
        <a href="records.php">📋 Records</a>
    </div>
</nav>

<!-- ===== MAIN CONTENT ===== -->
<main class="main-content">
    <div class="container">

        <!-- Validation Errors -->
        <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <strong>⚠️ Please fix the following errors:</strong>
            <ul style="margin-top:8px;padding-left:20px;">
                <?php foreach ($errors as $e): ?>
                    <li><?= htmlspecialchars($e) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>

        <form method="POST" id="assessmentForm" novalidate>

            <!-- ===== PERSONAL INFORMATION ===== -->
            <div class="card">
                <div class="card-header">
                    <div class="card-icon">👤</div>
                    <h2>Personal Information</h2>
                </div>
                <div class="card-body">
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="full_name">Full Name</label>
                            <input type="text" id="full_name" name="full_name"
                                placeholder="e.g. Juan Dela Cruz"
                                value="<?= htmlspecialchars($_POST['full_name'] ?? '') ?>"
                                required>
                            <span class="field-error" id="err_name"></span>
                        </div>
                        <div class="form-group">
                            <label for="age">Age</label>
                            <input type="number" id="age" name="age"
                                placeholder="e.g. 17"
                                min="14" max="25"
                                value="<?= htmlspecialchars($_POST['age'] ?? '') ?>"
                                required>
                            <span class="field-error" id="err_age"></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ===== INTERESTS & HOBBIES ===== -->
            <div class="card">
                <div class="card-header">
                    <div class="card-icon">💡</div>
                    <h2>Interests &amp; Hobbies</h2>
                </div>
                <div class="card-body">
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="favorite_subject">Favorite Subject</label>
                            <select id="favorite_subject" name="favorite_subject" required>
                                <option value="">-- Select Subject --</option>
                                <?php
                                $subjects = ['ICT/Computer','Mathematics','Science','English','Business','Arts'];
                                foreach ($subjects as $s):
                                    $sel = (($_POST['favorite_subject'] ?? '') === $s) ? 'selected' : '';
                                ?>
                                <option value="<?= $s ?>" <?= $sel ?>><?= $s ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="hobby">Hobby</label>
                            <select id="hobby" name="hobby" required>
                                <option value="">-- Select Hobby --</option>
                                <?php
                                $hobbies = ['Coding','Gaming','Drawing','Reading','Writing','Photography',
                                            'Video Editing','Public Speaking','Sports','Helping People',
                                            'Selling Products','Traveling'];
                                foreach ($hobbies as $h):
                                    $sel = (($_POST['hobby'] ?? '') === $h) ? 'selected' : '';
                                ?>
                                <option value="<?= $h ?>" <?= $sel ?>><?= $h ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ===== SKILLS & PERSONALITY ===== -->
            <div class="card">
                <div class="card-header">
                    <div class="card-icon">🧠</div>
                    <h2>Skills &amp; Personality</h2>
                </div>
                <div class="card-body">
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="strongest_skill">Strongest Skill</label>
                            <select id="strongest_skill" name="strongest_skill" required>
                                <option value="">-- Select Skill --</option>
                                <?php
                                $skills = ['Problem Solving','Creativity','Communication','Leadership',
                                           'Technical Skills','Mathematics','Critical Thinking','Teamwork'];
                                foreach ($skills as $sk):
                                    $sel = (($_POST['strongest_skill'] ?? '') === $sk) ? 'selected' : '';
                                ?>
                                <option value="<?= $sk ?>" <?= $sel ?>><?= $sk ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="personality_type">Personality Type</label>
                            <select id="personality_type" name="personality_type" required>
                                <option value="">-- Select Type --</option>
                                <?php
                                $personalities = ['Introvert','Extrovert','Ambivert'];
                                foreach ($personalities as $p):
                                    $sel = (($_POST['personality_type'] ?? '') === $p) ? 'selected' : '';
                                ?>
                                <option value="<?= $p ?>" <?= $sel ?>><?= $p ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="work_preference">Work Preference</label>
                            <select id="work_preference" name="work_preference" required>
                                <option value="">-- Select Preference --</option>
                                <?php
                                $work_prefs = ['Work with Computers','Work with People','Work with Data',
                                              'Work Outdoors','Work in Business','Work in Healthcare'];
                                foreach ($work_prefs as $wp):
                                    $sel = (($_POST['work_preference'] ?? '') === $wp) ? 'selected' : '';
                                ?>
                                <option value="<?= $wp ?>" <?= $sel ?>><?= $wp ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="future_goal">Future Goal</label>
                            <select id="future_goal" name="future_goal" required>
                                <option value="">-- Select Goal --</option>
                                <?php
                                $goals = ['High Salary','Own Business','Help People','Government Job',
                                          'Technology Career','Creative Career','Remote Work'];
                                foreach ($goals as $g):
                                    $sel = (($_POST['future_goal'] ?? '') === $g) ? 'selected' : '';
                                ?>
                                <option value="<?= $g ?>" <?= $sel ?>><?= $g ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ===== SKILL LEVELS ===== -->
            <div class="card">
                <div class="card-header">
                    <div class="card-icon">📊</div>
                    <h2>Skill Level Assessment <span style="font-size:.8rem;font-weight:400;color:var(--muted)">(1 = Low, 5 = High)</span></h2>
                </div>
                <div class="card-body">
                    <div class="form-grid">
                        <?php
                        $levels = [
                            ['technology_interest', '💻 Technology Interest'],
                            ['mathematics_level',   '🔢 Mathematics Comfort'],
                            ['creativity_level',    '🎨 Creativity Level'],
                            ['leadership_level',    '🏆 Leadership Level'],
                        ];
                        foreach ($levels as [$fname, $flabel]):
                            $val = $_POST[$fname] ?? '';
                        ?>
                        <div class="form-group level-group">
                            <label for="<?= $fname ?>"><?= $flabel ?></label>
                            <select id="<?= $fname ?>" name="<?= $fname ?>" required>
                                <option value="">-- Select Level --</option>
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                <option value="<?= $i ?>" <?= ($val == $i) ? 'selected' : '' ?>>
                                    <?= $i ?> <?= str_repeat('⭐', $i) ?>
                                </option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- ===== SUBMIT ===== -->
            <button type="submit" class="btn btn-primary" id="submitBtn">
                🔍 Get My Course Recommendation
            </button>

        </form>
    </div>
</main>

<footer class="site-footer">
    <p>🎓 College Course Recommendation System &bull; Powered by IF-ELSE Decision Logic</p>
</footer>

<!-- ===== CLIENT-SIDE VALIDATION ===== -->
<script>
document.getElementById('assessmentForm').addEventListener('submit', function(e) {
    let valid = true;

    const name = document.getElementById('full_name');
    const age  = document.getElementById('age');
    const errName = document.getElementById('err_name');
    const errAge  = document.getElementById('err_age');

    // Reset
    [name, age].forEach(el => el.classList.remove('invalid'));
    errName.textContent = '';
    errAge.textContent  = '';

    if (!name.value.trim()) {
        name.classList.add('invalid');
        errName.textContent = 'Full name is required.';
        valid = false;
    }
    const ageVal = parseInt(age.value);
    if (!age.value || ageVal < 14 || ageVal > 25) {
        age.classList.add('invalid');
        errAge.textContent = 'Please enter a valid age (14–25).';
        valid = false;
    }

    // Check all selects
    document.querySelectorAll('select[required]').forEach(sel => {
        if (!sel.value) {
            sel.classList.add('invalid');
            valid = false;
        } else {
            sel.classList.remove('invalid');
        }
    });

    if (!valid) {
        e.preventDefault();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    } else {
        document.getElementById('submitBtn').textContent = '⏳ Processing...';
        document.getElementById('submitBtn').disabled = true;
    }
});

// Remove invalid class on change
document.querySelectorAll('input, select').forEach(el => {
    el.addEventListener('change', () => el.classList.remove('invalid'));
    el.addEventListener('input',  () => el.classList.remove('invalid'));
});
</script>

</body>
</html>
