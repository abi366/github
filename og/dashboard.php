<?php 
$pageTitle = 'Openly | Dashboard';
include 'includes/header.php'; 
?>

    <main class="main-content" id="dashboardSection" style="max-width: 1400px; margin: 0 auto; padding: 4rem 4rem;">
        <header style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 3rem;">
            <div>
                <h1 id="roleGreeting" style="font-size: 3rem; margin-bottom: 0.5rem; letter-spacing: -1px;">Welcome back!</h1>
                <p style="color: var(--text-muted); font-size: 1.1rem;">Ready to level up your skills today?</p>
            </div>
            <div style="display: flex; gap: 1rem; align-items: center;">
                <div class="hero-badge" style="margin-bottom: 0;">
                    <i class="fas fa-fire" style="color: #f97316;"></i> 5 Day Streak
                </div>
            </div>
        </header>

        <div class="courses-grid animate-fade-in" style="grid-template-columns: repeat(3, 1fr);">
            <!-- Stats Overview -->
            <div class="quiz-card" style="padding: 2rem;">
                <p style="color: var(--text-muted); font-size: 0.875rem;">Course Progress</p>
                <h3 style="font-size: 1.75rem; margin: 0.75rem 0;">4 Active Courses</h3>
                <div style="width: 100%; height: 6px; background: rgba(255,255,255,0.05); border-radius: 3px; overflow: hidden; margin-top: 1rem;">
                    <div style="width: 65%; height: 100%; background: var(--primary);"></div>
                </div>
            </div>

            <div class="quiz-card" style="padding: 2rem;">
                <p style="color: var(--text-muted); font-size: 0.875rem;">Total Points</p>
                <h3 style="font-size: 1.75rem; margin: 0.75rem 0;">1,250 XP</h3>
                <p style="color: var(--accent-emerald); font-size: 0.85rem; font-weight: 600;"><i class="fas fa-arrow-up"></i> 12% boost</p>
            </div>

            <div class="quiz-card" style="padding: 2rem;">
                <p style="color: var(--text-muted); font-size: 0.875rem;">Daily Goal</p>
                <h3 style="font-size: 1.75rem; margin: 0.75rem 0;">80% Complete</h3>
                <p style="color: var(--accent-blue); font-size: 0.85rem; font-weight: 600;">Next: Quiz Session</p>
            </div>
        </div>

        <!-- Feature Spotlight: Resume AI -->
        <section class="animate-fade-in" style="margin-top: 4rem; animation-delay: 0.2s;">
            <div class="quiz-card" style="max-width: none; border: 1px solid rgba(0, 229, 255, 0.2); padding: 4rem;">
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 4rem;">
                    <div style="flex: 1; min-width: 400px;">
                        <span class="category-badge badge-programming" style="background: var(--primary); color: #050a18;">New Module</span>
                        <h2 style="font-size: 3rem; margin-bottom: 1.5rem; letter-spacing: -1px;">AI Resume Coach</h2>
                        <p style="color: var(--text-muted); margin-bottom: 2.5rem; line-height: 1.8; font-size: 1.1rem;">
                            Prepare for your next big role with our custom AI interviewer. Upload your resume for deep insights and interview simulations.
                        </p>
                        <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                            <a href="resume_analyzer.php" class="btn btn-primary" style="padding: 1.25rem 2rem; font-size: 1rem;">
                                Launch AI Coach <i class="fas fa-rocket" style="margin-left: 0.5rem;"></i>
                            </a>
                            <a href="ai_quiz.php" class="btn btn-outline" style="padding: 1.25rem 2rem; font-size: 1rem;">Try Quizzes</a>
                            <a href="games.php" class="btn btn-outline" style="padding: 1.25rem 2rem; font-size: 1rem; border-color: var(--secondary); color: var(--secondary);">Play Games</a>
                        </div>
                    </div>
                    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.5rem;">
                        <div class="stat-box" style="width: 180px; padding: 2rem;">
                            <i class="fas fa-file-invoice" style="font-size: 2.5rem; color: var(--accent-blue); margin-bottom: 1rem;"></i>
                            <h4 style="font-size: 1rem;">Resume AI</h4>
                        </div>
                        <div class="stat-box" style="width: 180px; padding: 2rem;">
                            <i class="fas fa-robot" style="font-size: 2.5rem; color: var(--secondary); margin-bottom: 1rem;"></i>
                            <h4 style="font-size: 1rem;">Mock Prep</h4>
                        </div>
                        <div class="stat-box" style="width: 180px; padding: 2rem;">
                            <i class="fas fa-bolt" style="font-size: 2.5rem; color: var(--accent-gold); margin-bottom: 1rem;"></i>
                            <h4 style="font-size: 1rem;">Fast Track</h4>
                        </div>
                        <div class="stat-box" style="width: 180px; padding: 2rem;">
                            <i class="fas fa-chart-pie" style="font-size: 2.5rem; color: var(--accent-emerald); margin-bottom: 1rem;"></i>
                            <h4 style="font-size: 1rem;">Analytics</h4>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Continue Learning -->
        <section style="margin-top: 6rem;">
            <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 3rem;">
                <div>
                    <h2 style="font-size: 2.5rem; letter-spacing: -1px;">Continue Learning</h2>
                    <p style="color: var(--text-muted); margin-top: 0.5rem;">Pick up exactly where you left off</p>
                </div>
                <a href="courses.php" class="nav-link" style="font-weight: 600;">View Library <i class="fas fa-chevron-right" style="font-size: 0.8rem; margin-left: 0.5rem;"></i></a>
            </div>
            
            <div class="quiz-grid" style="justify-content: flex-start; padding: 0; gap: 2rem;">
                <div class="quiz-card" style="max-width: 440px; padding: 0; overflow: hidden; border-radius: 2rem;">
                    <img src="https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=800&auto=format&fit=crop" style="width: 100%; height: 240px; object-fit: cover;">
                    <div style="padding: 2.5rem;">
                        <span class="category-badge badge-programming">Python</span>
                        <h3 style="font-size: 1.75rem; margin-bottom: 1rem;">Python Foundations</h3>
                        <p style="color: var(--text-muted); margin-bottom: 2rem;">Advanced data structures and algorithmic thinking.</p>
                        <button onclick="navigateTo('course_content.php')" class="btn btn-primary" style="width: 100%; justify-content: center;">Resume Lecture <i class="fas fa-play" style="margin-left: 0.75rem; font-size: 0.8rem;"></i></button>
                    </div>
                </div>

                <div class="quiz-card" style="max-width: 440px; padding: 0; overflow: hidden; border-radius: 2rem;">
                    <img src="https://images.unsplash.com/photo-1507721999472-8ed4421c4af2?w=800&auto=format&fit=crop" style="width: 100%; height: 240px; object-fit: cover;">
                    <div style="padding: 2.5rem;">
                        <span class="category-badge badge-programming">JavaScript</span>
                        <h3 style="font-size: 1.75rem; margin-bottom: 1rem;">Frontend Mastery</h3>
                        <p style="color: var(--text-muted); margin-bottom: 2rem;">Building reactive components with modern ES6+.</p>
                        <button onclick="navigateTo('course_content.php')" class="btn btn-primary" style="width: 100%; justify-content: center;">Resume Lecture <i class="fas fa-play" style="margin-left: 0.75rem; font-size: 0.8rem;"></i></button>
                    </div>
                </div>
            </div>
        </section>

        <!-- Dynamic Recommendations -->
        <section style="margin-top: 6rem; padding-bottom: 6rem;">
            <header style="margin-bottom: 3rem;">
                <div style="display: flex; gap: 1rem; align-items: center; margin-bottom: 1rem;">
                    <i class="fas fa-sparkles" style="color: var(--primary); font-size: 1.5rem;"></i>
                    <h2 style="font-size: 2.5rem; letter-spacing: -1px;">AI Curated For You</h2>
                </div>
                <p style="color: var(--text-muted);">Subjects chosen by iSpy AI to help you reach your goals faster</p>
            </header>
            <div class="quiz-grid" id="recommendationsGrid" style="justify-content: flex-start; padding: 0; gap: 2rem;">
                <!-- Replaced by script.js -->
            </div>
        </section>
    </main>

<?php include 'includes/footer.php'; ?>
