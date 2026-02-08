document.addEventListener('DOMContentLoaded', () => {
    // If already logged in, skip login page
    if (window.location.pathname.endsWith('index.php') || window.location.pathname === '/') {
        if (localStorage.getItem('userName')) {
            window.location.href = 'dashboard.php';
            return;
        }
    }

    // Handle Login
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const role = document.getElementById('userRole').value;
            const name = document.getElementById('userName').value;
            localStorage.setItem('userRole', role);
            localStorage.setItem('userName', name);
            window.location.href = 'dashboard.php';
        });
    }

    const guestLogin = document.getElementById('guestLogin');
    if (guestLogin) {
        guestLogin.addEventListener('click', () => {
            localStorage.setItem('userRole', 'student');
            localStorage.setItem('userName', 'Guest User');
            window.location.href = 'dashboard.php';
        });
    }

    // Load Dashboard Content based on role
    const dashboardSection = document.getElementById('dashboardSection');
    if (dashboardSection) {
        const role = localStorage.getItem('userRole') || 'student';
        const roleGreeting = document.getElementById('roleGreeting');
        if (roleGreeting) {
            const name = localStorage.getItem('userName');
            if (name) {
                roleGreeting.textContent = `Welcome back, ${name}!`;
            } else {
                roleGreeting.textContent = `Welcome back, ${role.charAt(0).toUpperCase() + role.slice(1)}!`;
            }
        }

        // Show/Hide elements based on role
        const teacherNodes = document.querySelectorAll('.teacher-only');
        const adminNodes = document.querySelectorAll('.admin-only');

        if (role !== 'teacher') teacherNodes.forEach(n => n.style.display = 'none');
        if (role !== 'admin') adminNodes.forEach(n => n.style.display = 'none');

        initRecommendations();
    }

    // Global Header Profile Sync
    updateHeaderProfile();

    initChatbot();
});

function updateHeaderProfile() {
    const name = localStorage.getItem('userName');
    const role = localStorage.getItem('userRole');

    const nameEl = document.getElementById('displayUserName');
    const roleEl = document.getElementById('displayUserRole');
    const avatarEl = document.getElementById('displayUserAvatar');

    if (name && nameEl) {
        nameEl.textContent = name;
        if (avatarEl) {
            // Create avatar from initials
            const initials = name.split(' ').map(n => n[0]).join('').toUpperCase().substring(0, 2);
            avatarEl.textContent = initials;
        }
    } else if (nameEl) {
        nameEl.textContent = 'Guest User';
        if (avatarEl) avatarEl.textContent = 'GU';
    }

    if (role && roleEl) {
        roleEl.textContent = role.toUpperCase();
    }
}

// Chatbot Implementation
function initChatbot() {
    const chatbotHTML = `
        <div class="chatbot-trigger" id="chatTrigger">
            <i class="fas fa-brain"></i>
        </div>
        <div class="chat-window glass" id="chatWindow">
            <div class="chat-header">
                <span style="font-weight: 600; display: flex; align-items: center; gap: 0.5rem;">
                    <i class="fas fa-robot" style="color: var(--accent-blue);"></i> iSpy AI Tutor
                </span>
                <i class="fas fa-times" id="closeChat" style="cursor: pointer;"></i>
            </div>
            <div class="chat-messages" id="chatMessages">
                <div class="message message-bot">Hello! I am <strong>iSpy AI</strong>, your personal learning assistant. How can I help you master your courses today?</div>
            </div>
            <div class="chat-input-area">
                <input type="text" class="chat-input" id="chatInput" placeholder="Ask me about Python, JS, or your progress...">
                <button class="btn btn-primary" id="sendBtn" style="padding: 0.5rem;"><i class="fas fa-paper-plane"></i></button>
            </div>
        </div>
    `;
    document.body.insertAdjacentHTML('beforeend', chatbotHTML);

    const trigger = document.getElementById('chatTrigger');
    const window = document.getElementById('chatWindow');
    const close = document.getElementById('closeChat');
    const input = document.getElementById('chatInput');
    const send = document.getElementById('sendBtn');
    const messages = document.getElementById('chatMessages');

    trigger.onclick = () => window.style.display = 'flex';
    close.onclick = () => window.style.display = 'none';

    function addMessage(text, isUser = false) {
        const msg = document.createElement('div');
        msg.className = `message ${isUser ? 'message-user' : 'message-bot'}`;
        msg.textContent = text;
        messages.appendChild(msg);
        messages.scrollTop = messages.scrollHeight;
    }

    const responses = {
        'hello': 'Hi there! I\'m iSpy AI. Ready to boost your learning speed today?',
        'hi': 'Hello! I\'m here to help you understand complex topics. What are we studying?',
        'python': 'Python is great for AI and Data Science. I can help you with loops, functions, or libraries like NumPy.',
        'javascript': 'JavaScript is the heart of web interactivity! Want to learn about DOM manipulation or async/await?',
        'experiment': 'Experiments allow you to practice in a sandbox environment. Have you tried the Physics Lab yet?',
        'game': 'Gamification makes learning fun! Earn XP by completing challenges to level up your rank.',
        'xp': 'You earn XP (Experience Points) through course completion, quiz scores, and daily streaks.',
        'help': 'I can explain concepts, recommend courses, or help you track your performance. Just type a topic!',
        'quiz': 'I can generate personalized quizzes for you! Check out the AI Quiz section in the sidebar.',
        'analytics': 'Your performance analytics show exactly where you excel and where you need more focus.',
        'recommend': 'I recommend checking out SQL if you\'ve finished Python, or CSS for styling your JS projects!'
    };

    function handleSend() {
        const text = input.value.trim().toLowerCase();
        if (!text) return;

        addMessage(input.value, true);
        input.value = '';

        setTimeout(() => {
            let reply = "I'm not sure about that, but I'm learning! You can ask about Python, JS, Experiments, or Games.";
            for (const key in responses) {
                if (text.includes(key)) {
                    reply = responses[key];
                    break;
                }
            }
            addMessage(reply);
        }, 500);
    }

    send.onclick = handleSend;
    input.onkeypress = (e) => { if (e.key === 'Enter') handleSend(); };
}

// Course Recommendation System
function initRecommendations() {
    const recommendationsGrid = document.getElementById('recommendationsGrid');
    if (!recommendationsGrid) return;

    const allCourses = [
        { id: 3, title: 'SQL for Beginners', desc: 'Query databases like a pro.', img: 'https://images.unsplash.com/photo-1544383835-bda2bc66a55d?w=500&auto=format&fit=crop', level: 'Beginner' },

        { id: 5, title: 'PHP Web Backend', desc: 'Build dynamic sites with PHP.', img: 'https://images.unsplash.com/photo-1599507593499-a3f7d7d97667?w=500&auto=format&fit=crop', level: 'Intermediate' }
    ];

    allCourses.forEach(course => {
        const card = `
            <div class="glass glass-card course-card">
                <img src="${course.img}" alt="${course.title}">
                <span class="badge">${course.level}</span>
                <h3 style="margin: 1rem 0 0.5rem;">${course.title}</h3>
                <p style="color: var(--text-muted); font-size: 0.875rem; margin-bottom: 1.5rem;">${course.desc}</p>
                <button onclick="navigateTo('course_content.php')" class="btn btn-outline"
                    style="width: 100%; justify-content: center; border-color: var(--secondary); color: var(--secondary);">Explore <i class="fas fa-arrow-right"></i></button>
            </div>
        `;
        recommendationsGrid.insertAdjacentHTML('beforeend', card);
    });
}

// Helper for switching pages
function navigateTo(url) {
    window.location.href = url;
}

// Global AI trigger for contextual help
function askAI(prompt) {
    const chatWindow = document.getElementById('chatWindow');
    const chatInput = document.getElementById('chatInput');
    const sendBtn = document.getElementById('sendBtn');

    if (chatWindow && chatInput && sendBtn) {
        chatWindow.style.display = 'flex';
        chatInput.value = prompt;
        // Simulate click or just call handleSend if it was exported, but since it's inside initChatbot, we'll just trigger click
        sendBtn.click();
    }
}

// Log out
function logout() {
    localStorage.removeItem('userRole');
    localStorage.removeItem('userName');
    window.location.href = 'index.php';
}
