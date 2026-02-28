<?php
require_once __DIR__ . '/../../backend/config/config.php';
require_once __DIR__ . '/../../backend/models/Course.php';
require_once __DIR__ . '/../../backend/models/Enrollment.php';

if (!isLoggedIn()) {
    header('Location: ../../login.html?redirect=kids/dashboard.php');
    exit;
}

$userId = getCurrentUserId();
$courseModel = new Course();

// Get enrolled kids courses
$sql = "SELECT c.*, e.enrolled_at, e.is_completed,
        (SELECT COUNT(*) FROM lessons WHERE course_id = c.id) as total_lessons
        FROM enrollments e
        JOIN courses c ON e.course_id = c.id
        WHERE e.user_id = ? AND c.audience = 'kid'
        ORDER BY e.enrolled_at DESC";

$enrolledCourses = db()->fetchAll($sql, [$userId]);

// Get kids profile for XP/level
$kidsProfile = db()->fetchOne("SELECT * FROM kids_profiles WHERE user_id = ?", [$userId]);

// If no profile, create one
if (!$kidsProfile) {
    db()->query("INSERT INTO kids_profiles (user_id) VALUES (?)", [$userId]);
    $kidsProfile = ['xp' => 0, 'level' => 1, 'streak_days' => 0];
}
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Dashboard - LMS-GL Kids</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/kids-style.css">
</head>
<body class="kids-body">
    <nav class="navbar navbar-expand-lg kids-navbar">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-graduation-cap me-2"></i>LMS-GL Kids
            </a>
            <div class="d-flex align-items-center gap-2">
                <div class="user-info me-3">
                    <span class="badge-kids bg-xp">
                        <i class="fas fa-star me-1"></i><?php echo $kidsProfile['xp'] ?? 0; ?> XP
                    </span>
                    <span class="badge-kids bg-level">
                        <i class="fas fa-level-up-alt me-1"></i>Level <?php echo $kidsProfile['level'] ?? 1; ?>
                    </span>
                </div>
                <a href="../../login.html?action=logout" class="btn btn-kids btn-kids-outline btn-sm">
                    <i class="fas fa-sign-out-alt"></i>
                </a>
            </div>
        </div>
    </nav>

    <section class="kids-dashboard-header">
        <div class="container py-4">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="font-cairo fw-bold">
                        <i class="fas fa-gamepad me-2"></i>Welcome back, <?php echo htmlspecialchars(getCurrentUser()['name'] ?? 'Coder'); ?>!
                    </h1>
                    <p>Ready for more coding adventures?</p>
                </div>
                <div class="col-lg-6 text-lg-end">
                    <a href="courses.php" class="btn btn-kids btn-kids-white btn-lg">
                        <i class="fas fa-plus me-2"></i>Browse More Courses
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <!-- Stats Cards -->
            <div class="row g-4 mb-5">
                <div class="col-md-4">
                    <div class="stat-card-kids">
                        <div class="stat-icon-kids bg-coral">
                            <i class="fas fa-book-open"></i>
                        </div>
                        <div>
                            <h3 class="fw-bold mb-0"><?php echo count($enrolledCourses); ?></h3>
                            <p class="mb-0">My Courses</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card-kids">
                        <div class="stat-icon-kids bg-purple">
                            <i class="fas fa-trophy"></i>
                        </div>
                        <div>
                            <h3 class="fw-bold mb-0"><?php echo $kidsProfile['xp'] ?? 0; ?></h3>
                            <p class="mb-0">Total XP</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card-kids">
                        <div class="stat-icon-kids bg-teal">
                            <i class="fas fa-fire"></i>
                        </div>
                        <div>
                            <h3 class="fw-bold mb-0"><?php echo $kidsProfile['streak_days'] ?? 0; ?></h3>
                            <p class="mb-0">Day Streak</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Level Progress -->
            <div class="level-progress-card mb-5">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="fw-bold">Level <?php echo $kidsProfile['level'] ?? 1; ?></span>
                    <span class="text-muted">Level <?php echo ($kidsProfile['level'] ?? 1) + 1; ?></span>
                </div>
                <div class="progress-kids">
                    <div class="progress-bar-kids" style="width: <?php echo (($kidsProfile['xp'] ?? 0) % 100); ?>%"></div>
                </div>
                <p class="text-muted small mt-2 mb-0"><?php echo 100 - (($kidsProfile['xp'] ?? 0) % 100); ?> XP to next level!</p>
            </div>

            <!-- Enrolled Courses -->
            <h3 class="font-cairo fw-bold mb-4">
                <i class="fas fa-bookmark me-2"></i>My Courses
            </h3>
            
            <?php if (!empty($enrolledCourses)): ?>
                <div class="row g-4">
                    <?php foreach ($enrolledCourses as $course): ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="course-card-kids">
                                <div class="course-image">
                                    <img src="<?php echo $course['thumbnail'] ?? 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=400&h=250&fit=crop'; ?>" 
                                         alt="<?php echo htmlspecialchars($course['title']); ?>">
                                </div>
                                <div class="course-content">
                                    <h5 class="font-cairo fw-bold"><?php echo htmlspecialchars($course['title']); ?></h5>
                                    <div class="course-meta mb-3">
                                        <span><i class="fas fa-play-circle"></i> <?php echo $course['total_lessons'] ?? 0; ?> lessons</span>
                                    </div>
                                    <a href="course-details.php?id=<?php echo $course['id']; ?>" class="btn btn-kids btn-kids-primary w-100">
                                        <i class="fas fa-play me-2"></i>Continue Learning
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-state text-center py-5">
                    <i class="fas fa-book-open fa-4x text-muted mb-3"></i>
                    <h4>No courses yet!</h4>
                    <p>Start your coding adventure today!</p>
                    <a href="courses.php" class="btn btn-kids btn-kids-purple">
                        <i class="fas fa-search me-2"></i>Find a Course
                    </a>
                </div>
            <?php endif; ?>

            <!-- Quick Links -->
            <h3 class="font-cairo fw-bold mt-5 mb-4">
                <i class="fas fa-bolt me-2"></i>Quick Play
            </h3>
            <div class="row g-4">
                <div class="col-md-4">
                    <a href="games.php?game=quiz" class="quick-link-card">
                        <i class="fas fa-question-circle"></i>
                        <span>Quiz Time!</span>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="games.php?game=match" class="quick-link-card">
                        <i class="fas fa-cards"></i>
                        <span>Match Pairs</span>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="achievements.php" class="quick-link-card">
                        <i class="fas fa-trophy"></i>
                        <span>My Badges</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <footer class="kids-footer py-3">
        <div class="container text-center">
            <a href="index.php" class="text-white me-3">Home</a>
            <a href="courses.php" class="text-white">Courses</a>
            <p class="mt-2 mb-0">&copy; 2024 LMS-GL Kids</p>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
