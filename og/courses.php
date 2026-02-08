<?php 
$pageTitle = 'Openly | Courses';
include 'includes/header.php'; 
?>

    <main class="main-content" style="max-width: 1400px; margin: 0 auto; padding: 4rem 4rem;">
        <header style="margin-bottom: 4rem;">
            <h1 style="font-size: 3rem; margin-bottom: 1rem; letter-spacing: -1px;">Explore <span>Library</span></h1>
            <p style="color: var(--text-muted); font-size: 1.1rem;">Master latest technologies with our industry-leading experts.</p>
        </header>

        <div class="quiz-grid" style="justify-content: flex-start; padding: 0; gap: 2rem;">
            <!-- Course 1 -->
            <div class="quiz-card" style="max-width: 440px; padding: 0; overflow: hidden; border-radius: 2rem;">
                <img src="https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?w=800&auto=format&fit=crop" style="width: 100%; height: 240px; object-fit: cover;">
                <div style="padding: 2.5rem;">
                    <span class="category-badge badge-programming">Python</span>
                    <h3 style="font-size: 1.75rem; margin-bottom: 1rem;">Python Foundations</h3>
                    <p style="color: var(--text-muted); margin-bottom: 2rem;">Master the basics of programming with Python.</p>
                    <button onclick="navigateTo('course_content.php')" class="btn btn-primary" style="width: 100%; justify-content: center;">Enroll Now <i class="fas fa-plus" style="margin-left: 0.75rem; font-size: 0.8rem;"></i></button>
                </div>
            </div>

            <!-- Course 2 -->
            <div class="quiz-card" style="max-width: 440px; padding: 0; overflow: hidden; border-radius: 2rem;">
                <img src="https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=800&auto=format&fit=crop" style="width: 100%; height: 240px; object-fit: cover;">
                <div style="padding: 2.5rem;">
                    <span class="category-badge badge-programming">JavaScript</span>
                    <h3 style="font-size: 1.75rem; margin-bottom: 1rem;">JavaScript Mastery</h3>
                    <p style="color: var(--text-muted); margin-bottom: 2rem;">Deep dive into modern ES6+ and asynchronous JS.</p>
                    <button onclick="navigateTo('course_content.php')" class="btn btn-primary" style="width: 100%; justify-content: center;">Enroll Now <i class="fas fa-plus" style="margin-left: 0.75rem; font-size: 0.8rem;"></i></button>
                </div>
            </div>



            <!-- Course 4 -->
            <div class="quiz-card" style="max-width: 440px; padding: 0; overflow: hidden; border-radius: 2rem;">
                <img src="https://images.unsplash.com/photo-1562813733-b31f71025d54?w=800&auto=format&fit=crop" style="width: 100%; height: 240px; object-fit: cover;">
                <div style="padding: 2.5rem;">
                    <span class="category-badge badge-programming">SQL</span>
                    <h3 style="font-size: 1.75rem; margin-bottom: 1rem;">SQL Data Science</h3>
                    <p style="color: var(--text-muted); margin-bottom: 2rem;">Learn to query and manage relational databases.</p>
                    <button onclick="navigateTo('course_content.php')" class="btn btn-primary" style="width: 100%; justify-content: center;">Enroll Now <i class="fas fa-plus" style="margin-left: 0.75rem; font-size: 0.8rem;"></i></button>
                </div>
            </div>
        </div>
    </main>

<?php include 'includes/footer.php'; ?>
