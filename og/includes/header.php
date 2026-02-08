<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle : 'Openly'; ?></title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <?php if (isset($extraStyles)) echo $extraStyles; ?>
</head>
<body>
    <div class="bg-blobs">
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
    </div>

    <!-- Navigation Header -->
    <nav class="navbar">
        <a href="dashboard.php" class="nav-brand">
            <div class="brand-icon">
                <i class="fas fa-code"></i>
            </div>
            <span>Openly</span>
        </a>

        <?php if ($pageTitle !== 'Openly | Welcome'): ?>
        <div class="nav-links">
            <a href="dashboard.php" class="nav-link <?php echo ($pageTitle == 'Openly | Dashboard') ? 'active' : ''; ?>">Home</a>
            <a href="courses.php" class="nav-link <?php echo ($pageTitle == 'Openly | Courses') ? 'active' : ''; ?>">Courses</a>
            <a href="aptitude.php" class="nav-link <?php echo ($pageTitle == 'Openly | Aptitude Training') ? 'active' : ''; ?>">Interview Prep</a>
            <a href="experiments.php" class="nav-link <?php echo ($pageTitle == 'Openly | Experiment Space') ? 'active' : ''; ?>">Experiments</a>
            <a href="resume_analyzer.php" class="nav-link <?php echo ($pageTitle == 'Openly | AI Resume Analyzer') ? 'active' : ''; ?>">Resume Review</a>
            <a href="ai_quiz.php" class="nav-link <?php echo ($pageTitle == 'Openly | AI Quiz') ? 'active' : ''; ?>">Quizzes</a>
            <a href="games.php" class="nav-link <?php echo ($pageTitle == 'Openly | Gamification') ? 'active' : ''; ?>">Games</a>
            <a href="performance.php" class="nav-link <?php echo ($pageTitle == 'Openly | Performance') ? 'active' : ''; ?>">Profile</a>
        </div>

        <div class="user-profile">
            <div class="user-info">
                <span class="user-name" id="displayUserName">Guest User</span>
                <span class="user-status" id="displayUserRole">GUEST</span>
            </div>
            <div class="user-avatar" id="displayUserAvatar">GU</div>
        </div>
        <?php endif; ?>
    </nav>
