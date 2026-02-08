<?php 
$pageTitle = 'Openly | Welcome';
include 'includes/header.php'; 
?>

    <div class="auth-container">
        <div class="auth-card glass glass-card animate-fade-in">
            <h1 class="auth-title">Join <span>Openly</span></h1>
            <p style="color: var(--text-muted); margin-bottom: 2rem;">Unlock your potential with future-ready coding skills</p>

            <form id="loginForm">
                <div class="input-group">
                    <label>Select Your Role</label>
                    <select id="userRole" required>
                        <option value="" disabled selected>Who are you?</option>
                        <option value="student">Student</option>
                        <option value="teacher">Teacher</option>
                        <option value="admin">Administrator</option>
                    </select>
                </div>

                <div class="input-group">
                    <label>Full Name</label>
                    <input type="text" id="userName" placeholder="Enter your name" required>
                </div>

                <div class="input-group">
                    <label>Email Address</label>
                    <input type="email" id="userEmail" placeholder="name@example.com" required>
                </div>

                <div class="input-group">
                    <label>Password</label>
                    <input type="password" placeholder="••••••••" required>
                </div>

                <button type="submit" class="btn btn-primary"
                    style="width: 100%; justify-content: center; margin-top: 1rem;">
                    Get Started <i class="fas fa-arrow-right"></i>
                </button>
            </form>

            <p style="margin-top: 1.5rem; font-size: 0.875rem; color: var(--text-muted);">
                Don't want to register? <a href="javascript:void(0)" id="guestLogin" style="color: var(--primary); text-decoration: none; font-weight: 600;">Go in as Guest</a>
            </p>
        </div>
    </div>

<?php include 'includes/footer.php'; ?>
