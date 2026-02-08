<?php 
$pageTitle = 'Openly | Aptitude Training';
include 'includes/header.php'; 
?>

    <main class="content-wrapper">
        <!-- Hero Section -->
        <section class="hero-section animate-fade-in">
            <div class="hero-badge">
                <i class="fas fa-brain"></i> Sharpen Your Thinking
            </div>
            <h1 class="hero-title">Interview <span>Aptitude</span></h1>
            <p class="hero-subtitle">
                Master logical reasoning, quantitative analysis, and verbal skills to ace your technical interviews.
            </p>
        </section>

        <!-- Quiz Grid -->
        <section class="quiz-grid animate-fade-in">
            <!-- Logical Reasoning -->
            <div class="quiz-card">
                <span class="category-badge badge-programming" style="background: rgba(56, 189, 248, 0.15); color: #38bdf8;">Logic</span>
                <h2 class="quiz-card-title">Logical Reasoning</h2>
                <p class="quiz-card-subtitle">Puzzles, sequences and patterns</p>
                
                <div class="quiz-stats-container">
                    <div class="stat-box">
                        <i class="fas fa-list-ol stat-icon"></i>
                        <span class="stat-value">10</span>
                        <span class="stat-label">Tasks</span>
                    </div>
                    <div class="stat-box">
                        <i class="far fa-clock stat-icon"></i>
                        <span class="stat-value">10 min</span>
                        <span class="stat-label">Time</span>
                    </div>
                    <div class="stat-box">
                        <i class="fas fa-bolt stat-icon"></i>
                        <span class="stat-value">Easy</span>
                        <span class="stat-label">Level</span>
                    </div>
                </div>

                <button onclick="startSpecificQuiz('logical')" class="btn btn-primary quiz-start-btn">
                    Start Prep <i class="fas fa-chevron-right" style="margin-left: 0.5rem; font-size: 0.8rem;"></i>
                </button>
            </div>

            <!-- Quantitative Aptitude -->
            <div class="quiz-card">
                <span class="category-badge badge-programming" style="background: rgba(248, 113, 113, 0.15); color: #f87171;">Math</span>
                <h2 class="quiz-card-title">Quantitative Aptitude</h2>
                <p class="quiz-card-subtitle">Numbers, arithmetic and algebra</p>
                
                <div class="quiz-stats-container">
                    <div class="stat-box">
                        <i class="fas fa-list-ol stat-icon"></i>
                        <span class="stat-value">10</span>
                        <span class="stat-label">Tasks</span>
                    </div>
                    <div class="stat-box">
                        <i class="far fa-clock stat-icon"></i>
                        <span class="stat-value">10 min</span>
                        <span class="stat-label">Time</span>
                    </div>
                    <div class="stat-box">
                        <i class="fas fa-bolt stat-icon"></i>
                        <span class="stat-value">Medium</span>
                        <span class="stat-label">Level</span>
                    </div>
                </div>

                <button onclick="startSpecificQuiz('quantitative')" class="btn btn-primary quiz-start-btn">
                    Start Prep <i class="fas fa-chevron-right" style="margin-left: 0.5rem; font-size: 0.8rem;"></i>
                </button>
            </div>

            <!-- Verbal Ability -->
            <div class="quiz-card">
                <span class="category-badge badge-programming" style="background: rgba(167, 139, 250, 0.15); color: #a78bfa;">English</span>
                <h2 class="quiz-card-title">Verbal Ability</h2>
                <p class="quiz-card-subtitle">Grammar, synonyms and antonyms</p>
                
                <div class="quiz-stats-container">
                    <div class="stat-box">
                        <i class="fas fa-list-ol stat-icon"></i>
                        <span class="stat-value">10</span>
                        <span class="stat-label">Tasks</span>
                    </div>
                    <div class="stat-box">
                        <i class="far fa-clock stat-icon"></i>
                        <span class="stat-value">10 min</span>
                        <span class="stat-label">Time</span>
                    </div>
                    <div class="stat-box">
                        <i class="fas fa-bolt stat-icon"></i>
                        <span class="stat-value">Easy</span>
                        <span class="stat-label">Level</span>
                    </div>
                </div>

                <button onclick="startSpecificQuiz('verbal')" class="btn btn-primary quiz-start-btn">
                    Start Prep <i class="fas fa-chevron-right" style="margin-left: 0.5rem; font-size: 0.8rem;"></i>
                </button>
            </div>




        </section>

        <!-- Quiz Interface -->
        <div id="quizAppContainer" style="display: none; max-width: 800px; margin: 4rem auto; padding: 0 2rem;">
            <div class="glass glass-card animate-fade-in">
                <div style="display: flex; justify-content: space-between; margin-bottom: 2rem;">
                    <span id="quizProgress" style="color: var(--text-muted);">Question 1 of 10</span>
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
                <i class="fas fa-medal" style="font-size: 4rem; color: #fbbf24; margin-bottom: 1rem;"></i>
                <h2 style="font-size: 2rem; margin-bottom: 1rem;">Session Completed!</h2>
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
    <script src="aptitude.js"></script>
    <script>
        function startSpecificQuiz(topic) {
            document.querySelector(".hero-section").style.display = "none";
            document.querySelector(".quiz-grid").style.display = "none";
            document.querySelector(".content-wrapper").style.padding = "0";
            document.getElementById("quizAppContainer").style.display = "block";
            
            // Trigger the quiz logic from aptitude.js
            startQuizWithTopic(topic);
        }

        function startQuizWithTopic(topic) {
            currentQuestions = questions[topic] || questions.logical;
            currentQuestionIndex = 0;
            score = 0;
            showQuestion();
        }
    </script>
';
include 'includes/footer.php'; 
?>
