<?php 
$pageTitle = 'Openly | Performance';
$extraStyles = '<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>';
include 'includes/header.php'; 
?>

    <main class="main-content" style="max-width: 1400px; margin: 0 auto; padding: 4rem 4rem;">
        <header style="margin-bottom: 4rem; display: flex; justify-content: space-between; align-items: flex-end;">
            <div>
                <h1 style="font-size: 3rem; margin-bottom: 1rem; letter-spacing: -1px;">Learning <span>Analytics</span></h1>
                <p style="color: var(--text-muted); font-size: 1.1rem;">Deep intelligence on your learning path and subject mastery.</p>
            </div>
            <div class="hero-badge" style="margin-bottom: 0; padding: 1rem 2rem; border-radius: 1.5rem;">
                <div style="text-align: right;">
                    <p style="font-size: 0.75rem; color: var(--accent-gold); text-transform: uppercase; letter-spacing: 1px;">Global Rank</p>
                    <h2 style="color: white; font-size: 1.5rem;">Gold Tier</h2>
                </div>
            </div>
        </header>

        <div class="quiz-grid" style="justify-content: flex-start; padding: 0; gap: 2rem; grid-template-columns: repeat(2, 1fr);">
            <!-- Learning Pace -->
            <div class="quiz-card" style="max-width: none;">
                <h3 style="margin-bottom: 2rem; font-size: 1.25rem;"><i class="fas fa-running" style="color: var(--primary); margin-right: 0.75rem;"></i> Weekly Learning Pace</h3>
                <canvas id="paceChart" style="max-height: 300px;"></canvas>
            </div>

            <!-- Subject Mastery -->
            <div class="quiz-card" style="max-width: none;">
                <h3 style="margin-bottom: 2rem; font-size: 1.25rem;"><i class="fas fa-bullseye" style="color: var(--secondary); margin-right: 0.75rem;"></i> Subject Mastery</h3>
                <canvas id="masteryChart" style="max-height: 300px;"></canvas>
            </div>

            <!-- Quiz Accuracy -->
            <div class="quiz-card" style="max-width: none;">
                <h3 style="margin-bottom: 2rem; font-size: 1.25rem;"><i class="fas fa-check-circle" style="color: var(--accent-emerald); margin-right: 0.75rem;"></i> Quiz Accuracy</h3>
                <canvas id="accuracyChart" style="max-height: 300px;"></canvas>
            </div>

            <!-- Interview Scores -->
            <div class="quiz-card" style="max-width: none;">
                <h3 style="margin-bottom: 2rem; font-size: 1.25rem;"><i class="fas fa-microphone-alt" style="color: var(--primary); margin-right: 0.75rem;"></i> Interview Readiness</h3>
                <canvas id="interviewChart" style="max-height: 300px;"></canvas>
            </div>

            <!-- AI Insights -->
            <div class="quiz-card" style="max-width: none; grid-column: span 2; border: 1px solid rgba(168, 85, 247, 0.2); background: linear-gradient(135deg, rgba(15, 23, 40, 0.8) 0%, rgba(88, 28, 135, 0.1) 100%);">
                <div style="display: flex; align-items: center; gap: 3rem; padding: 1rem;">
                    <div style="background: rgba(168, 85, 247, 0.1); width: 100px; height: 100px; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                        <i class="fas fa-robot" style="font-size: 3rem; color: var(--secondary);"></i>
                    </div>
                    <div>
                        <h2 style="margin-bottom: 1rem; letter-spacing: -0.5px;">iSpy AI Performance Insight</h2>
                        <p style="color: var(--text-white); font-size: 1.1rem; line-height: 1.7; opacity: 0.9;">
                            "Your 95% proficiency in <strong>Python</strong> is impressive. However, your <strong>SQL</strong> exposure is 40% lower than peers in your track. Spending 15 mins daily on DB Schema design will significantly boost your profile."
                        </p>
                        <button onclick="navigateTo('courses.php')" class="btn btn-primary" style="margin-top: 1.5rem;">Improve SQL Score</button>
                    </div>
                </div>
            </div>
        </div>
    </main>

<?php 
$extraScripts = '
    <script>
        document.addEventListener(\'DOMContentLoaded\', () => {
            // Pace Chart
            new Chart(document.getElementById(\'paceChart\'), {
                type: \'line\',
                data: {
                    labels: [\'Mon\', \'Tue\', \'Wed\', \'Thu\', \'Fri\', \'Sat\', \'Sun\'],
                    datasets: [{
                        label: \'Study Hours\',
                        data: [2, 3.5, 1.5, 4, 3, 5, 2.5],
                        borderColor: \'#6366f1\',
                        backgroundColor: \'rgba(99, 102, 241, 0.2)\',
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, grid: { color: \'rgba(255,255,255,0.05)\' } },
                        x: { grid: { display: false } }
                    }
                }
            });

            // Mastery Chart
            new Chart(document.getElementById(\'masteryChart\'), {
                type: \'radar\',
                data: {
                    labels: [\'Python\', \'JS\', \'CSS\', \'SQL\', \'C++\', \'Algorithms\'],
                    datasets: [{
                        label: \'Skill Level\',
                        data: [90, 75, 60, 45, 80, 70],
                        backgroundColor: \'rgba(168, 85, 247, 0.2)\',
                        borderColor: \'#a855f7\',
                        pointBackgroundColor: \'#a855f7\'
                    }]
                },
                options: {
                    responsive: true,
                    plugins: { legend: { display: false } },
                    scales: {
                        r: {
                            angleLines: { color: \'rgba(255,255,255,0.1)\' },
                            grid: { color: \'rgba(255,255,255,0.1)\' },
                            pointLabels: { color: \'#94a3b8\' },
                            ticks: { display: false }
                        }
                    }
                }
            });

            // Accuracy Chart
            new Chart(document.getElementById(\'accuracyChart\'), {
                type: \'doughnut\',
                data: {
                    labels: [\'Correct\', \'Incorrect\', \'Skipped\'],
                    datasets: [{
                        data: [85, 10, 5],
                        backgroundColor: [\'#10b981\', \'#f43f5e\', \'#38bdf8\'],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    plugins: { legend: { position: \'bottom\', labels: { color: \'#94a3b8\' } } },
                    cutout: \'70%\'
                }
            });

            // Interview Readiness Chart (New)
            const interviewData = JSON.parse(localStorage.getItem(\'interviewHistory\') || \'[]\');
            const interviewScores = interviewData.slice(-5).map(d => d.score); // Last 5 scores
            const interviewLabels = interviewData.slice(-5).map((d, i) => `Session \${i + 1}`);

            // Default data if empty
            const chartData = interviewScores.length ? interviewScores : [65, 70, 80];
            const chartLabels = interviewScores.length ? interviewLabels : [\'Mock 1\', \'Mock 2\', \'Mock 3\'];

            new Chart(document.getElementById(\'interviewChart\'), {
                type: \'bar\',
                data: {
                    labels: chartLabels,
                    datasets: [{
                        label: \'Interview Score\',
                        data: chartData,
                        backgroundColor: \'#38bdf8\',
                        borderRadius: 5
                    }]
                },
                options: {
                    responsive: true,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, max: 100, grid: { color: \'rgba(255,255,255,0.05)\' } },
                        x: { grid: { display: false } }
                    }
                }
            });
        });
    </script>
';
include 'includes/footer.php'; 
?>
