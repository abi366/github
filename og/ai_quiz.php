<?php 
$pageTitle = 'Openly | AI Quiz';
include 'includes/header.php'; 
?>

    <main class="content-wrapper" style="max-width: 1400px; margin: 0 auto; padding: 0 4rem;">
        <!-- Hero Section -->
        <section class="hero-section animate-fade-in" style="padding-top: 5rem;">
            <div class="hero-badge">
                <i class="fas fa-trophy"></i> Test Your Knowledge & Earn Points
            </div>
            <h1 class="hero-title">Skill <span>Quizzes</span></h1>
            <p class="hero-subtitle">
                Challenge yourself with interactive quizzes and earn points to climb the leaderboard
            </p>
        </section>

        <!-- Programming Section -->
        <section class="quiz-section animate-fade-in" style="margin-bottom: 6rem;">
            <h2 style="font-size: 2.5rem; margin-bottom: 3rem; letter-spacing: -1px; display: flex; align-items: center; gap: 1rem;">
                <i class="fas fa-terminal" style="color: var(--secondary);"></i> Programming <span>Foundations</span>
            </h2>
            <div class="quiz-grid" style="justify-content: flex-start; padding: 0; gap: 2rem;">
                <!-- Python -->
                <div class="quiz-card" style="max-width: 440px;">
                    <span class="category-badge badge-programming">Programming</span>
                    <h2 class="quiz-card-title">Python Core</h2>
                    <p class="quiz-card-subtitle">Data types, loops, and OOP concepts</p>
                    <div class="quiz-stats-container">
                        <div class="stat-box">
                            <i class="fas fa-bullseye stat-icon"></i>
                            <span class="stat-value">10</span>
                            <span class="stat-label">Questions</span>
                        </div>
                        <div class="stat-box">
                            <i class="far fa-clock stat-icon"></i>
                            <span class="stat-value">15 min</span>
                            <span class="stat-label">Time</span>
                        </div>
                        <div class="stat-box">
                            <i class="fas fa-award stat-icon"></i>
                            <span class="stat-value">100</span>
                            <span class="stat-label">Points</span>
                        </div>
                    </div>
                    <div class="quiz-footer">
                        <div class="difficulty-tag">Difficulty: <span class="difficulty-pill pill-easy">Easy</span></div>
                    </div>
                    <button onclick="startSpecificQuiz('python')" class="btn btn-primary quiz-start-btn">Start Quiz <i class="fas fa-chevron-right"></i></button>
                </div>


            </div>
        </section>

        <!-- Data & AI Section -->
        <section class="quiz-section animate-fade-in" style="margin-bottom: 6rem; animation-delay: 0.2s;">
            <h2 style="font-size: 2.5rem; margin-bottom: 3rem; letter-spacing: -1px; display: flex; align-items: center; gap: 1rem;">
                <i class="fas fa-brain" style="color: var(--primary);"></i> Data <span>& AI</span>
            </h2>
            <div class="quiz-grid" style="justify-content: flex-start; padding: 0; gap: 2rem;">


                <!-- SQL -->
                <div class="quiz-card" style="max-width: 440px;">
                    <span class="category-badge badge-cloud">Database</span>
                    <h2 class="quiz-card-title">SQL for Pro's</h2>
                    <p class="quiz-card-subtitle">Complex joins and query optimization</p>
                    <div class="quiz-stats-container">
                        <div class="stat-box">
                            <i class="fas fa-bullseye stat-icon"></i>
                            <span class="stat-value">10</span>
                            <span class="stat-label">Questions</span>
                        </div>
                        <div class="stat-box">
                            <i class="far fa-clock stat-icon"></i>
                            <span class="stat-value">15 min</span>
                            <span class="stat-label">Time</span>
                        </div>
                        <div class="stat-box">
                            <i class="fas fa-award stat-icon"></i>
                            <span class="stat-value">120</span>
                            <span class="stat-label">Points</span>
                        </div>
                    </div>
                    <div class="quiz-footer">
                        <div class="difficulty-tag">Difficulty: <span class="difficulty-pill pill-easy">Easy</span></div>
                    </div>
                    <button onclick="startSpecificQuiz('sql')" class="btn btn-primary quiz-start-btn">Start Quiz <i class="fas fa-chevron-right"></i></button>
                </div>
            </div>
        </section>

        <!-- Web Development Section -->
        <section class="quiz-section animate-fade-in" style="margin-bottom: 6rem; animation-delay: 0.4s;">
            <h2 style="font-size: 2.5rem; margin-bottom: 3rem; letter-spacing: -1px; display: flex; align-items: center; gap: 1rem;">
                <i class="fas fa-globe" style="color: #fb7185;"></i> Web <span>Development</span>
            </h2>
            <div class="quiz-grid" style="justify-content: flex-start; padding: 0; gap: 2rem;">
                <!-- JavaScript -->
                <div class="quiz-card" style="max-width: 440px;">
                    <span class="category-badge badge-web">Web Dev</span>
                    <h2 class="quiz-card-title">Modern JavaScript</h2>
                    <p class="quiz-card-subtitle">Async/Await, Closures and ESNext</p>
                    <div class="quiz-stats-container">
                        <div class="stat-box">
                            <i class="fas fa-bullseye stat-icon"></i>
                            <span class="stat-value">10</span>
                            <span class="stat-label">Questions</span>
                        </div>
                        <div class="stat-box">
                            <i class="far fa-clock stat-icon"></i>
                            <span class="stat-value">20 min</span>
                            <span class="stat-label">Time</span>
                        </div>
                        <div class="stat-box">
                            <i class="fas fa-award stat-icon"></i>
                            <span class="stat-value">180</span>
                            <span class="stat-label">Points</span>
                        </div>
                    </div>
                    <div class="quiz-footer">
                        <div class="difficulty-tag">Difficulty: <span class="difficulty-pill pill-medium">Medium</span></div>
                    </div>
                    <button onclick="startSpecificQuiz('javascript')" class="btn btn-primary quiz-start-btn">Start Quiz <i class="fas fa-chevron-right"></i></button>
                </div>


            </div>
        </section>



        <!-- Old Quiz Interface (Hidden until started) -->
        <div id="quizAppContainer" style="display: none; max-width: 800px; margin: 4rem auto; padding: 0 2rem;">
            <div class="glass glass-card animate-fade-in">
                <div style="display: flex; justify-content: space-between; margin-bottom: 2rem;">
                    <span id="quizProgress" style="color: var(--text-muted);">Question 1 of 5</span>
                    <span id="quizScore" style="color: var(--primary);">Score: 0</span>
                </div>

                <h3 id="questionText" style="font-size: 2.2rem; margin-bottom: 2.5rem; line-height: 1.4; font-weight: 700;">Question text goes here?</h3>

                <div id="optionsContainer">
                    <!-- Options injected here -->
                </div>

                <div id="aiFeedback" class="feedback-card">
                    <p id="feedbackMessage"></p>
                </div>

                <button id="nextBtn" onclick="handleNext()" class="btn btn-primary"
                    style="width: 100%; justify-content: center; margin-top: 2rem; display: none;">Next Question <i
                        class="fas fa-chevron-right"></i></button>
            </div>
        </div>

        <div id="quizResult" style="display: none; max-width: 600px; margin: 4rem auto; text-align: center; padding: 0 2rem;">
            <div class="glass glass-card animate-fade-in">
                <i class="fas fa-trophy" style="font-size: 4rem; color: #fbbf24; margin-bottom: 1rem;"></i>
                <h2 style="font-size: 2rem; margin-bottom: 1rem;">Quiz Completed!</h2>
                <p id="finalScoreText" style="font-size: 1.25rem; margin-bottom: 2rem;">You scored 80%</p>
                <div style="display: flex; gap: 1rem;">
                    <button onclick="location.reload()" class="btn btn-outline"
                        style="flex: 1; justify-content: center;">Try Another</button>
                    <button onclick="window.location.href='dashboard.php'" class="btn btn-primary"
                        style="flex: 1; justify-content: center;">Back to Dashboard</button>
                </div>
            </div>
        </div>
    </main>

<?php 
$extraScripts = '
    <script src="ai_quiz.js"></script>
    <script>
        function startSpecificQuiz(topic) {
            document.querySelector(".hero-section").style.display = "none";
            document.querySelectorAll(".quiz-section").forEach(s => s.style.display = "none");
            document.getElementById("quizAppContainer").style.display = "block";
            
            // Trigger the quiz logic from ai_quiz.js
            if(questions[topic]) {
                startQuizWithTopic(topic);
            } else {
                alert(topic.toUpperCase() + " Quiz coming soon!");
                location.reload();
            }
        }

        function startQuizWithTopic(topic) {
            currentQuestions = questions[topic] || questions.python;
            currentQuestionIndex = 0;
            score = 0;
            showQuestion();
        }
    </script>
';
include 'includes/footer.php'; 
?>
