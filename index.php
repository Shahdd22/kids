<?php
require_once __DIR__ . '/../backend/config/config.php';
require_once __DIR__ . '/../backend/models/Course.php';

// Get kids courses from database
$courseModel = new Course();
$kidsCourses = $courseModel->getAll(['audience' => 'kid', 'is_published' => 1], 1, 6);
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kids Zone - Learn Coding the Fun Way! | LMS-GL</title>
    <meta name="description" content="Fun coding courses for kids! Learn Scratch, Python, and more with games and interactive lessons.">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Custom Kids CSS -->
    <link rel="stylesheet" href="assets/css/kids-style.css">
</head>
<body class="kids-body">
    
    <!-- Kids Header -->
    <nav class="navbar navbar-expand-lg kids-navbar">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="../index.html">
                <div class="logo-icon me-2">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <span class="font-cairo fw-bold">LMS-GL Kids</span>
            </a>
            <div class="d-flex align-items-center gap-2">
                <?php if (isLoggedIn()): ?>
                    <a href="dashboard.php" class="btn btn-kids btn-kids-purple">
                        <i class="fas fa-gamepad me-1"></i> My Dashboard
                    </a>
                <?php else: ?>
                    <a href="../login.html" class="btn btn-kids btn-kids-outline">Login</a>
                    <a href="../register.html" class="btn btn-kids btn-kids-purple">Start Learning!</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="kids-hero">
        <div class="hero-shapes">
            <div class="shape shape-1"></div>
            <div class="shape shape-2"></div>
            <div class="shape shape-3"></div>
        </div>
        <div class="container position-relative">
            <div class="row align-items-center min-vh-100">
                <div class="col-lg-6">
                    <div class="hero-content text-center text-lg-start">
                        <span class="badge-kids mb-3">
                            <i class="fas fa-star me-1"></i> For Ages 6-14
                        </span>
                        <h1 class="font-cairo fw-bold mb-4">
                            Learn Coding<br>
                            <span class="text-gradient">The Fun Way!</span>
                        </h1>
                        <p class="lead mb-4">
                            🎮 Create games! 🎨 Build animations! 🚀 Solve puzzles!
                            <br>Join thousands of kids learning to code!
                        </p>
                        <div class="d-flex flex-wrap gap-3 justify-content-center justify-content-lg-start">
                            <a href="#courses" class="btn btn-kids btn-kids-primary btn-lg">
                                <i class="fas fa-play me-2"></i> Start Learning
                            </a>
                            <a href="#features" class="btn btn-kids btn-kids-outline btn-lg">
                                <i class="fas fa-info-circle me-2"></i> How It Works
                            </a>
                        </div>
                        <div class="hero-stats mt-5">
                            <div class="row g-3">
                                <div class="col-4">
                                    <div class="stat-box">
                                        <h3 class="fw-bold">10K+</h3>
                                        <p>Happy Kids</p>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="stat-box">
                                        <h3 class="fw-bold">50+</h3>
                                        <p>Fun Courses</p>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="stat-box">
                                        <h3 class="fw-bold">100+</h3>
                                        <p>Games & Activities</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 d-none d-lg-block">
                    <div class="hero-mascot">
                        <div class="mascot-container">
                            <div class="mascot">
                                <div class="mascot-face">
                                    <div class="mascot-eyes">
                                        <div class="eye"></div>
                                        <div class="eye"></div>
                                    </div>
                                    <div class="mascot-smile"></div>
                                </div>
                                <div class="mascot-body"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="kids-features py-5" id="features">
        <div class="container">
            <h2 class="font-cairo fw-bold text-center mb-5">
                <i class="fas fa-magic me-2"></i>Why Kids Love Our Courses
            </h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card-kids">
                        <div class="feature-icon-kids bg-coral">
                            <i class="fas fa-gamepad"></i>
                        </div>
                        <h4 class="font-cairo fw-bold">Learn by Playing</h4>
                        <p>No boring lectures! Learn through fun games, puzzles, and interactive activities.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card-kids">
                        <div class="feature-icon-kids bg-purple">
                            <i class="fas fa-puzzle-piece"></i>
                        </div>
                        <h4 class="font-cairo fw-bold">Block-Based Coding</h4>
                        <p>Drag and drop colorful blocks to create amazing projects - no typing needed!</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card-kids">
                        <div class="feature-icon-kids bg-teal">
                            <i class="fas fa-trophy"></i>
                        </div>
                        <h4 class="font-cairo fw-bold">Earn Rewards</h4>
                        <p>Collect badges, earn XP, and level up as you complete lessons and challenges!</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Courses Section -->
    <section class="kids-courses py-5" id="courses">
        <div class="container">
            <div class="text-center mb-5">
                <span class="badge-kids mb-2">
                    <i class="fas fa-fire me-1"></i> Most Popular
                </span>
                <h2 class="font-cairo fw-bold">Fun Courses for You!</h2>
                <p>Pick a course and start your adventure!</p>
            </div>
            
            <div class="row g-4" id="kidsCoursesContainer">
                <?php if (!empty($kidsCourses['courses'])): ?>
                    <?php foreach ($kidsCourses['courses'] as $course): ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="course-card-kids">
                                <div class="course-image">
                                    <img src="<?php echo $course['thumbnail'] ?? 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=400&h=250&fit=crop'; ?>" 
                                         alt="<?php echo htmlspecialchars($course['title']); ?>">
                                    <div class="course-badge">
                                        <i class="fas fa-star"></i> <?php echo $course['rating'] ?? '4.9'; ?>
                                    </div>
                                </div>
                                <div class="course-content">
                                    <h5 class="font-cairo fw-bold"><?php echo htmlspecialchars($course['title']); ?></h5>
                                    <p class="text-muted small"><?php echo htmlspecialchars($course['short_description'] ?? ''); ?></p>
                                    <div class="course-meta">
                                        <span><i class="fas fa-clock me-1"></i> <?php echo $course['duration_hours'] ?? 0; ?>h</span>
                                        <span><i class="fas fa-play-circle me-1"></i> <?php echo $course['lessons_count'] ?? 0; ?> lessons</span>
                                    </div>
                                    <a href="course-details.php?id=<?php echo $course['id']; ?>" class="btn btn-kids btn-kids-primary w-100">
                                        <i class="fas fa-play me-2"></i> Start Learning!
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- Fallback sample courses -->
                    <div class="col-md-6 col-lg-4">
                        <div class="course-card-kids">
                            <div class="course-image">
                                <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=400&h=250&fit=crop" alt="Scratch">
                                <div class="course-badge"><i class="fas fa-star"></i> 4.9</div>
                            </div>
                            <div class="course-content">
                                <h5 class="font-cairo fw-bold">🎮 Scratch for Kids</h5>
                                <p class="text-muted small">Learn coding with colorful blocks!</p>
                                <div class="course-meta">
                                    <span><i class="fas fa-clock me-1"></i> 8h</span>
                                    <span><i class="fas fa-play-circle me-1"></i> 12 lessons</span>
                                </div>
                                <a href="course-details.php?id=1" class="btn btn-kids btn-kids-primary w-100">
                                    <i class="fas fa-play me-2"></i> Start Learning!
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="course-card-kids">
                            <div class="course-image">
                                <img src="https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?w=400&h=250&fit=crop" alt="Python">
                                <div class="course-badge"><i class="fas fa-star"></i> 4.8</div>
                            </div>
                            <div class="course-content">
                                <h5 class="font-cairo fw-bold">🐍 Python for Kids</h5>
                                <p class="text-muted small">Write your first code!</p>
                                <div class="course-meta">
                                    <span><i class="fas fa-clock me-1"></i> 10h</span>
                                    <span><i class="fas fa-play-circle me-1"></i> 15 lessons</span>
                                </div>
                                <a href="course-details.php?id=2" class="btn btn-kids btn-kids-primary w-100">
                                    <i class="fas fa-play me-2"></i> Start Learning!
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="course-card-kids">
                            <div class="course-image">
                                <img src="https://images.unsplash.com/photo-1461749280684-dccba630e2f6?w=400&h=250&fit=crop" alt="Web">
                                <div class="course-badge"><i class="fas fa-star"></i> 4.7</div>
                            </div>
                            <div class="course-content">
                                <h5 class="font-cairo fw-bold">🌐 Web for Kids</h5>
                                <p class="text-muted small">Create awesome web pages!</p>
                                <div class="course-meta">
                                    <span><i class="fas fa-clock me-1"></i> 6h</span>
                                    <span><i class="fas fa-play-circle me-1"></i> 10 lessons</span>
                                </div>
                                <a href="course-details.php?id=3" class="btn btn-kids btn-kids-primary w-100">
                                    <i class="fas fa-play me-2"></i> Start Learning!
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="text-center mt-5">
                <a href="courses.php" class="btn btn-kids btn-kids-purple btn-lg">
                    <i class="fas fa-th-large me-2"></i> View All Courses
                </a>
            </div>
        </div>
    </section>

    <!-- Games Section -->
    <section class="kids-games py-5">
        <div class="container">
            <h2 class="font-cairo fw-bold text-center mb-5">
                <i class="fas fa-gamepad me-2"></i>Play & Learn!
            </h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="game-card-kids game-quiz">
                        <div class="game-icon">
                            <i class="fas fa-question-circle"></i>
                        </div>
                        <h4 class="font-cairo fw-bold">Quiz Time!</h4>
                        <p>Test your knowledge with fun quizzes!</p>
                        <a href="games.php?game=quiz" class="btn btn-kids btn-kids-white">
                            <i class="fas fa-play me-1"></i> Play Now
                        </a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="game-card-kids game-match">
                        <div class="game-icon">
                            <i class="fas fa-cards"></i>
                        </div>
                        <h4 class="font-cairo fw-bold">Match Pairs</h4>
                        <p>Find matching pairs of cards!</p>
                        <a href="games.php?game=match" class="btn btn-kids btn-kids-white">
                            <i class="fas fa-play me-1"></i> Play Now
                        </a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="game-card-kids game-drag">
                        <div class="game-icon">
                            <i class="fas fa-puzzle-piece"></i>
                        </div>
                        <h4 class="font-cairo fw-bold">Drag & Drop</h4>
                        <p>Drag the correct answer!</p>
                        <a href="games.php?game=drag" class="btn btn-kids btn-kids-white">
                            <i class="fas fa-play me-1"></i> Play Now
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="kids-cta py-5">
        <div class="container text-center">
            <h2 class="font-cairo fw-bold text-white mb-3">
                <i class="fas fa-rocket me-2"></i>Ready to Start Your Adventure?
            </h2>
            <p class="text-white mb-4">Join thousands of kids learning to code the fun way!</p>
            <?php if (!isLoggedIn()): ?>
                <a href="../register.html" class="btn btn-kids btn-kids-white btn-lg">
                    <i class="fas fa-user-plus me-2"></i> Sign Up Free!
                </a>
            <?php else: ?>
                <a href="dashboard.php" class="btn btn-kids btn-kids-white btn-lg">
                    <i class="fas fa-gamepad me-2"></i> Go to Dashboard
                </a>
            <?php endif; ?>
        </div>
    </section>

    <!-- Footer -->
    <footer class="kids-footer py-4">
        <div class="container text-center">
            <p class="mb-2">
                <a href="../index.html" class="text-white">Back to Main Site</a> | 
                <a href="#" class="text-white">Privacy</a> | 
                <a href="#" class="text-white">Terms</a>
            </p>
            <p class="mb-0">&copy; 2024 LMS-GL Kids. All rights reserved.</p>
        </div>
    </footer>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Kids JS -->
    <script src="assets/js/kids-main.js"></script>
</body>
</html>
