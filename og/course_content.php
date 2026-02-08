<?php 
$pageTitle = 'Openly | Course View';
$extraStyles = '
    <style>
        .video-container {
            position: relative;
            padding-bottom: 56.25%;
            /* 16:9 ratio */
            height: 0;
            overflow: hidden;
            border-radius: 1.5rem;
            margin-bottom: 2rem;
            border: 1px solid var(--glass-border);
        }

        .video-container iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }

        .notes-area {
            background: rgba(15, 23, 42, 0.4);
            border-radius: 1rem;
            padding: 1.5rem;
            border: 1px solid var(--glass-border);
            margin-top: 1rem;
        }

        .curriculum-item {
            padding: 1rem;
            border-bottom: 1px solid var(--glass-border);
            display: flex;
            align-items: center;
            gap: 1rem;
            cursor: pointer;
            transition: var(--transition);
        }

        .curriculum-item:hover {
            background: var(--glass-border);
        }
    </style>
';
include 'includes/header.php'; 
?>

    <main class="main-content" style="max-width: 1400px; margin: 0 auto; padding: 4rem 4rem;">
        <div style="display: flex; gap: 2rem; align-items: flex-start;">
            <!-- Left: Video & Notes -->
            <div style="flex: 2;">
                <button onclick="window.location.href='courses.php'" class="btn btn-outline" style="margin-bottom: 1rem;">
                    <i class="fas fa-arrow-left"></i> Back to Courses
                </button>

                <div class="video-container">
                    <iframe src="https://www.youtube.com/embed/rfscVS0vtbw" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                </div>

                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                    <h2 style="font-size: 1.75rem;">Python Foundations: Variables & Data Types</h2>
                    <button class="btn btn-primary"><i class="fas fa-check-circle"></i> Mark as Complete</button>
                </div>

                <div class="glass glass-card">
                    <h3><i class="fas fa-sticky-note" style="color: var(--accent-blue);"></i> Course Notes</h3>
                    <div class="notes-area">
                        <p style="margin-bottom: 1rem;"><strong>Key Takeaways:</strong></p>
                        <ul style="padding-left: 1.5rem; color: var(--text-muted); line-height: 1.6;">
                            <li>Python is dynamically typed, meaning you don't need to declare types.</li>
                            <li>Naming conventions: Use snake_case for variable names.</li>
                            <li>Basic types: int, float, str, bool.</li>
                        </ul>
                        <div style="margin-top: 1rem; display: flex; justify-content: flex-end;">
                            <button onclick="askAI('Explain variables and data types in simple terms')" class="btn btn-outline" style="font-size: 0.75rem; border-color: var(--secondary); color: var(--secondary);">
                                <i class="fas fa-brain"></i> Help me understand
                            </button>
                        </div>
                        <div style="margin-top: 2rem; padding: 1rem; background: var(--bg-dark); border-radius: 0.5rem; font-family: monospace; color: var(--accent-emerald);">
                            # Example Code<br>
                            name = "Abhi"<br>
                            age = 22<br>
                            is_learning = True
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: Curriculum -->
            <div style="flex: 1; min-width: 300px;">
                <div class="glass glass-card" style="padding: 1.5rem;">
                    <h3>Course Curriculum</h3>
                    <p style="color: var(--text-muted); font-size: 0.875rem; margin-bottom: 1.5rem;">12 Lessons • 3h 45m total</p>

                    <div class="curriculum-item" style="background: rgba(99, 102, 241, 0.1);">
                        <i class="fas fa-play-circle" style="color: var(--primary);"></i>
                        <div>
                            <p style="font-weight: 600; font-size: 0.875rem;">1. Introduction to Python</p>
                            <p style="font-size: 0.75rem; color: var(--text-muted);">10:00 • Completed</p>
                        </div>
                    </div>

                    <div class="curriculum-item">
                        <i class="fas fa-play-circle"></i>
                        <div>
                            <p style="font-weight: 600; font-size: 0.875rem;">2. Variables & Data Types</p>
                            <p style="font-size: 0.75rem; color: var(--text-muted);">15:45 • Current</p>
                        </div>
                    </div>

                    <div class="curriculum-item">
                        <i class="fas fa-lock" style="color: var(--text-muted);"></i>
                        <div>
                            <p style="font-weight: 600; font-size: 0.875rem; color: var(--text-muted);">3. Control Flow & Loops</p>
                            <p style="font-size: 0.75rem; color: var(--text-muted);">22:10</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

<?php include 'includes/footer.php'; ?>
