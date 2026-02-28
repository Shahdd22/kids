<?php
require_once __DIR__ . '/../../backend/config/config.php';
require_once __DIR__ . '/../../backend/models/Course.php';

$courseId = (int)($_GET['id'] ?? 0);

if (!$courseId) {
    header('Location: courses.php');
    exit;
}

$courseModel = new Course();
$course = $courseModel->getById($courseId);

if (!$course || $course['audience'] != 'kid') {
    header('Location: courses.php');
    exit;
}

// Get lessons
$lessons = db()->fetchAll("SELECT * FROM lessons WHERE course_id = ? ORDER BY order_num", [$courseId]);

// Check if enrolled
$isEnrolled = false;
if (isLoggedIn()) {
    $enrollment = db()->fetchOne(
        "SELECT * FROM enrollments WHERE user_id = ? AND course_id = ?",
        [getCurrentUserId(), $courseId]
    );
    $isEnrolled = !empty($enrollment);
}
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($course['title']); ?> - LMS-GL Kids</title>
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
            <div class="d-flex gap-2">
                <a href="courses.php" class="btn btn-kids btn-kids-outline">All Courses</a>
                <?php if (isLoggedIn()): ?>
                    <a href="dashboard.php" class="btn btn-kids btn-kids-purple">My Dashboard</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <section class="kids-course-header">
        <div class="container py-4">
            <div class="row">
                <div class="col-lg-8">
                    <span class="badge-kids mb-2">
                        <i class="fas fa-folder me-1"></i><?php echo htmlspecialchars($course['category_name'] ?? 'Kids Course'); ?>
                    </span>
                    <h1 class="font-cairo fw-bold"><?php echo htmlspecialchars($course['title']); ?></h1>
                    <p class="lead"><?php echo htmlspecialchars($course['short_description'] ?? ''); ?></p>
                    <div class="d-flex flex-wrap gap-3 mt-3">
                        <span class="badge-kids bg-rating">
                            <i class="fas fa-star text-warning me-1"></i><?php echo $course['rating'] ?? '4.9'; ?>
                        </span>
                        <span class="badge-kids"><i class="fas fa-users me-1"></i><?php echo $course['students_count'] ?? 0; ?> kids</span>
                        <span class="badge-kids"><i class="fas fa-clock me-1"></i><?php echo $course['duration_hours'] ?? 0; ?> hours</span>
                        <span class="badge-kids"><i class="fas fa-play-circle me-1"></i><?php echo count($lessons); ?> lessons</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="course-detail-card mb-4">
                        <div class="course-thumbnail">
                            <img src="<?php echo $course['thumbnail'] ?? 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=800&h=400&fit=crop'; ?>" 
                                 alt="<?php echo htmlspecialchars($course['title']); ?>" class="img-fluid rounded">
                        </div>
                    </div>

                    <div class="course-detail-card mb-4">
                        <h4 class="font-cairo fw-bold mb-3"><i class="fas fa-list me-2"></i>What You'll Learn</h4>
                        <p><?php echo nl2br(htmlspecialchars($course['description'] ?? 'Fun coding adventures await!')); ?></p>
                    </div>

                    <div class="course-detail-card">
                        <h4 class="font-cairo fw-bold mb-3"><i class="fas fa-bookmark me-2"></i>Course Content</h4>
                        <div class="lessons-list">
                            <?php if (!empty($lessons)): ?>
                                <?php foreach ($lessons as $index => $lesson): ?>
                                    <div class="lesson-item-kids">
                                        <div class="d-flex align-items-center">
                                            <div class="lesson-number"><?php echo $index + 1; ?></div>
                                            <div class="flex-grow-1">
                                                <h6 class="mb-1"><?php echo htmlspecialchars($lesson['title']); ?></h6>
                                                <small class="text-muted">
                                                    <i class="fas fa-clock me-1"></i><?php echo $lesson['duration_minutes'] ?? 0; ?> min
                                                </small>
                                            </div>
                                            <?php if ($isEnrolled || $lesson['is_preview']): ?>
                                                <a href="lesson.php?id=<?php echo $lesson['id']; ?>" class="btn btn-sm btn-kids btn-kids-primary">
                                                    <i class="fas fa-play"></i>
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p class="text-muted">Coming soon!</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="course-sidebar">
                        <div class="enroll-card">
                            <?php if ($isEnrolled): ?>
                                <div class="text-center mb-3">
                                    <i class="fas fa-check-circle text-success fa-3x"></i>
                                    <h5 class="mt-2">You're Enrolled!</h5>
                                </div>
                                <a href="lesson.php?id=<?php echo $lessons[0]['id'] ?? ''; ?>" class="btn btn-kids btn-kids-primary w-100 btn-lg">
                                    <i class="fas fa-play me-2"></i>Continue Learning
                                </a>
                            <?php elseif (isLoggedIn()): ?>
                                <div class="text-center mb-3">
                                    <i class="fas fa-gift fa-3x text-purple"></i>
                                    <h5 class="mt-2">Free for Kids!</h5>
                                </div>
                                <button class="btn btn-kids btn-kids-primary w-100 btn-lg" onclick="enrollCourse(<?php echo $courseId; ?>)">
                                    <i class="fas fa-plus me-2"></i>Enroll Now - Free!
                                </button>
                            <?php else: ?>
                                <div class="text-center mb-3">
                                    <i class="fas fa-lock fa-3x text-muted"></i>
                                    <h5 class="mt-2">Login to Start</h5>
                                </div>
                                <a href="../../login.html?redirect=kids/course-details.php?id=<?php echo $courseId; ?>" 
                                   class="btn btn-kids btn-kids-primary w-100 btn-lg">
                                    <i class="fas fa-sign-in-alt me-2"></i>Login to Enroll
                                </a>
                            <?php endif; ?>
                        </div>

                        <div class="includes-card mt-4">
                            <h6 class="fw-bold mb-3"><i class="fas fa-check me-2"></i>This course includes:</h6>
                            <ul class="list-unstyled">
                                <li class="mb-2"><i class="fas fa-video text-purple me-2"></i><?php echo count($lessons); ?> fun lessons</li>
                                <li class="mb-2"><i class="fas fa-gamepad text-purple me-2"></i>Interactive exercises</li>
                                <li class="mb-2"><i class="fas fa-certificate text-purple me-2"></i>Certificate</li>
                                <li class="mb-2"><i class="fas fa-infinity text-purple me-2"></i>Lifetime access</li>
                            </ul>
                        </div>
                    </div>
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
    <script>
    function enrollCourse(courseId) {
        fetch('../../backend/api/api.php?route=enroll', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ course_id: courseId })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert(data.message || 'Could not enroll');
            }
        });
    }
    </script>
</body>
</html>
