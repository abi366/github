<aside class="sidebar glass">
    <h2 class="auth-title" style="font-size: 1.5rem; margin-bottom: 2rem;">Openly</h2>
    <nav style="display: flex; flex-direction: column; gap: 0.5rem; flex: 1;">
        <a href="dashboard.php" class="btn btn-outline"
            style="justify-content: flex-start; background: var(--glass-border);"><i class="fas fa-home"></i>
            Home</a>
        <a href="courses.php" class="btn btn-outline" style="justify-content: flex-start;"><i
                class="fas fa-book-open"></i> Courses</a>
        <a href="experiments.php" class="btn btn-outline" style="justify-content: flex-start;"><i
                class="fas fa-vial"></i> Experiments</a>
        <a href="games.php" class="btn btn-outline" style="justify-content: flex-start;"><i
                class="fas fa-gamepad"></i> Gamification</a>
        <a href="ai_quiz.php" class="btn btn-outline" style="justify-content: flex-start;"><i
                class="fas fa-magic"></i> AI Quizzes</a>
        <a href="aptitude.php" class="btn btn-outline" style="justify-content: flex-start;"><i
                class="fas fa-brain"></i> Aptitude</a>
        <a href="resume_analyzer.php" class="btn btn-outline" style="justify-content: flex-start;"><i
                class="fas fa-file-invoice"></i> Resume AI</a>
        <a href="performance.php" class="btn btn-outline" style="justify-content: flex-start;"><i
                class="fas fa-chart-line"></i> Performance</a>

        <div class="teacher-only"
            style="margin-top: 1.5rem; border-top: 1px solid var(--glass-border); padding-top: 1.5rem;">
            <p style="font-size: 0.75rem; color: var(--text-muted); margin-bottom: 0.5rem; padding-left: 1rem;">
                TEACHER TOOLS</p>
            <a href="#" class="btn btn-outline" style="justify-content: flex-start; width: 100%;"><i
                    class="fas fa-plus-circle"></i> Create Course</a>
        </div>

        <div class="admin-only" style="margin-top: 1rem;">
            <p style="font-size: 0.75rem; color: var(--text-muted); margin-bottom: 0.5rem; padding-left: 1rem;">
                ADMIN PANEL</p>
            <a href="#" class="btn btn-outline" style="justify-content: flex-start; width: 100%;"><i
                    class="fas fa-users-cog"></i> Users</a>
        </div>
    </nav>
    <button onclick="logout()" class="btn btn-outline"
        style="margin-top: auto; color: var(--accent-rose); border-color: rgba(244, 63, 94, 0.2);"><i
            class="fas fa-sign-out-alt"></i> Logout</button>
</aside>
