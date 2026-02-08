// State Management
let currentStep = 1;
let interviewState = {
    currentQuestionIndex: 0,
    questions: [],
    answers: [],
    isFinished: false
};

// Mock Data for Simulation
const MOCK_ANALYSIS_RESULT = {
    name: "Alex Student",
    experience: "Entry Level / Fresher",
    skills: ["Python", "JavaScript", "HTML/CSS", "SQL", "React", "Data Analysis"],
    education: [
        { degree: "B.Tech Computer Science", text: "University of Tech (2022-2026)" },
        { degree: "High School", text: "Tech High School (2020-2022)" }
    ],
    projects: [
        { title: "E-Commerce App", desc: "Built using React and Node.js" },
        { title: "Traffic Sign Recognition", desc: "AI model using Python and OpenCV" }
    ],
    score: 78,
    topics: [
        { type: "Technical", title: "Python Basics & Data Structures" },
        { type: "Technical", title: "React Components & State" },
        { type: "HR", title: "Project Management & Teamwork" },
        { type: "Aptitude", title: "Logical Reasoning" }
    ]
};

const MOCK_QA_DATA = [
    {
        category: "Technical - Python",
        question: "Explain the concept of decorators in Python with an example.",
        answer: "Decorators are a very powerful and useful tool in Python since it allows programmers to modify the behavior of function or class. Decorators allow us to wrap another function in order to extend the behavior of the wrapped function, without permanently modifying it."
    },
    {
        category: "Technical - React",
        question: "What is the Virtual DOM and how does it work?",
        answer: "The Virtual DOM is a programming concept where an ideal, or 'virtual', representation of a UI is kept in memory and synced with the 'real' DOM by a library such as ReactDOM. This process is called reconciliation."
    },
    {
        category: "Project",
        question: "Tell me about the most challenging project you've worked on.",
        answer: "I worked on a Traffic Sign Recognition system using Python and OpenCV. The challenge was optimizing the model for real-time detection on low-end hardware. I solved it by quantizing the model and using efficient mobilenet layers."
    },
    {
        category: "HR",
        question: "What are your greatest strengths and weaknesses?",
        answer: "My greatest strength is my problem-solving ability and adaptability to new technologies. My weakness is sometimes focusing too much on details, but I'm working on balancing perfectionism with speed."
    },
    {
        category: "HR",
        question: "Where do you see yourself in 5 years?",
        answer: "I see myself as a Senior Full Stack Developer, leading a team and architecting scalable solutions. I also plan to contribute more to open source projects."
    },
    {
        category: "Technical - Python",
        question: "What is the difference between list and tuple?",
        answer: "Lists are mutable (can be changed) and use square brackets [], while tuples are immutable (cannot be changed) and use parentheses (). Tuples are generally faster and safer for read-only data."
    },
    {
        category: "Technical - SQL",
        question: "Explain the difference between INNER JOIN and LEFT JOIN.",
        answer: "INNER JOIN returns only rows where there is a match in both tables. LEFT JOIN returns all rows from the left table and the matched rows from the right table; if no match is found, NULLs are returned for right table columns."
    },
    {
        category: "Technical - React",
        question: "What are React Hooks? Name a few common ones.",
        answer: "Hooks are functions that let you use state and other React features without writing a class. Common hooks include useState (for state management), useEffect (for side effects), and useContext (for context API)."
    },
    {
        category: "Technical - JS",
        question: "What is the difference between 'let', 'const', and 'var'?",
        answer: "'var' is function-scoped and hoisted. 'let' and 'const' are block-scoped. 'let' allows reassignment, while 'const' prevents reassignment of the variable identifier."
    },
    {
        category: "Project",
        question: "How did you handle authentication in your E-Commerce App?",
        answer: "I implemented JWT (JSON Web Token) authentication. On login, the server issues a token which the client stores in HttpOnly cookies for security. Middleware on the backend verifies this token for protected routes."
    },
    {
        category: "Aptitude",
        question: "If a car travels 60 km in 45 minutes, what is its speed in km/h?",
        answer: "Speed = Distance / Time. Time = 45/60 = 0.75 hours. Speed = 60 / 0.75 = 80 km/h."
    },
    {
        category: "Technical - System Design",
        question: "How would you design a URL shortening service like Bit.ly?",
        answer: "I would use a hash function (like MD5 or Base62 encoding) to map long URLs to short strings. A database (NoSQL or Relational) would map short keys to long URLs. I'd implement caching (Redis) for frequently accessed links to improve performance."
    },
    {
        category: "Technical - Git",
        question: "What is the difference between 'git merge' and 'git rebase'?",
        answer: "'git merge' adds a new commit preserving history, which can lead to a messy graph. 'git rebase' moves the entire feature branch to begin on the tip of the master branch, creating a linear history."
    },
    {
        category: "HR",
        question: "Describe a time when you disagreed with a team member. How did you resolve it?",
        answer: "We disagreed on the database schema design. I listened to their perspective, explained my concerns about scalability, and we built a small prototype to test both approaches. Data showed my approach was more performant for our use case, and we moved forward with that."
    },
    {
        category: "Technical - API",
        question: "What is a REST API and what are its key constraints?",
        answer: "REST (Representational State Transfer) is an architectural style for web services. Key constraints include Statelessness (server doesn't store client context), Client-Server architecture, Cacheability, and a Uniform Interface (standard HTTP methods)."
    }
];

// DOM Elements
const views = {
    1: document.getElementById('view-upload'),
    2: document.getElementById('view-analysis'),
    3: document.getElementById('view-interview')
};

const indicators = {
    1: document.getElementById('step1-indicator'),
    2: document.getElementById('step2-indicator'),
    3: document.getElementById('step3-indicator')
};

// Event Listeners
document.addEventListener('DOMContentLoaded', () => {
    const dropZone = document.getElementById('dropZone');
    const fileInput = document.getElementById('fileInput');

    // Drag and Drop
    dropZone.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropZone.classList.add('drag-over');
    });

    dropZone.addEventListener('dragleave', () => {
        dropZone.classList.remove('drag-over');
    });

    dropZone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropZone.classList.remove('drag-over');
        if (e.dataTransfer.files.length) {
            handleFileUpload(e.dataTransfer.files[0]);
        }
    });

    fileInput.addEventListener('change', (e) => {
        if (e.target.files.length) {
            handleFileUpload(e.target.files[0]);
        }
    });
});

async function handleFileUpload(file) {
    if (!file) return;

    // Show Loading state
    const dropZone = document.getElementById('dropZone');
    const originalContent = dropZone.innerHTML;

    dropZone.innerHTML = `
        <div style="display: flex; flex-direction: column; align-items: center; gap: 1rem; padding: 2rem;">
            <i class="fas fa-spinner fa-spin" style="font-size: 4rem; color: var(--primary);"></i>
            <h3 style="margin-top: 1rem;">Analyzing ${file.name}...</h3>
            <p style="color: var(--text-muted);">Extracting intelligence and matching skills...</p>
        </div>
    `;

    // Attempt to call the Python backend
    try {
        const formData = new FormData();
        formData.append('file', file);

        // We use a timeout to not wait forever if backend is not running
        const controller = new AbortController();
        const timeoutId = setTimeout(() => controller.abort(), 5000);

        const response = await fetch('http://localhost:5000/api/upload-resume', {
            method: 'POST',
            body: formData,
            signal: controller.signal
        });

        clearTimeout(timeoutId);

        if (response.ok) {
            const result = await response.json();
            if (result.status === 'success') {
                console.log("Real analysis result received:", result.data);
                populateAnalysis(result.data);
                goToStep(2);
                return;
            }
        }
        throw new Error('Backend responded with error');
    } catch (error) {
        console.warn("Backend unavailable or error occurred, using mock for demo:", error.message);
        // Fallback to Simulation for demo purposes if backend isn't running
        setTimeout(() => {
            populateAnalysis(MOCK_ANALYSIS_RESULT);
            goToStep(2);
        }, 1500);
    } finally {
        // Restore dropZone after a small delay
        setTimeout(() => {
            if (dropZone) dropZone.innerHTML = originalContent;
        }, 2000);
    }
}

function populateAnalysis(data) {
    // Defensive checks for all elements
    const nameEl = document.getElementById('candidateName');
    const expEl = document.getElementById('experienceLevel');
    const skillsEl = document.getElementById('skillsList');
    const eduEl = document.getElementById('educationList');
    const projEl = document.getElementById('projectsList');
    const topicsEl = document.getElementById('topicsList');

    if (nameEl) nameEl.textContent = data.name || data.filename || "Detected Candidate";
    if (expEl) expEl.textContent = `Experience Level: ${data.experience || data.experience_level || "Not specified"}`;

    // Normalize skills (handle both 'skills' and 'detected_skills')
    const skills = data.skills || data.detected_skills || [];
    if (skillsEl) {
        skillsEl.innerHTML = skills.length > 0
            ? skills.map(skill => `<span class="skill-tag">${skill}</span>`).join('')
            : '<p class="text-muted">No specific skills detected.</p>';
    }

    // Education
    if (eduEl) {
        if (data.education && data.education.length > 0) {
            eduEl.innerHTML = data.education.map(edu => `
                <div style="border-left: 2px solid var(--accent-blue); padding-left: 1rem; margin-bottom: 0.5rem;">
                    <div style="font-weight: 600; color: #fff;">${edu.degree}</div>
                    <div style="font-size: 0.875rem; color: var(--text-muted);">${edu.text}</div>
                </div>
            `).join('');
        } else {
            eduEl.innerHTML = '<p class="text-muted">No education details detected.</p>';
        }
    }

    // Projects
    if (projEl) {
        if (data.projects && data.projects.length > 0) {
            projEl.innerHTML = data.projects.map(proj => `
                <div style="background: rgba(255,255,255,0.03); padding: 1rem; border-radius: 0.75rem; border: 1px solid var(--glass-border); margin-bottom: 0.5rem;">
                    <div style="font-weight: 600; color: var(--accent-emerald); margin-bottom: 0.25rem;">${proj.title}</div>
                    <div style="font-size: 0.875rem; color: var(--text-muted); line-height: 1.4;">${proj.desc}</div>
                </div>
            `).join('');
        } else {
            projEl.innerHTML = '<p class="text-muted">No specific projects detected.</p>';
        }
    }

    // Topics
    if (topicsEl) {
        const topics = data.topics || [];
        topicsEl.innerHTML = topics.length > 0
            ? topics.map(topic => `
                <div style="display: flex; align-items: center; gap: 1rem; padding: 0.75rem; background: rgba(255,255,255,0.05); border-radius: 0.75rem; border: 1px solid var(--glass-border);">
                    <span class="badge" style="background: ${getBadgeColor(topic.type)}; padding: 0.25rem 0.75rem; font-size: 0.75rem;">${topic.type}</span>
                    <span style="font-size: 0.9rem;">${topic.title}</span>
                </div>
            `).join('')
            : '<p class="text-muted">General interview preparation suggested.</p>';
    }

    // Score Animation
    const scoreVal = data.score || 0;
    const scoreDisplay = document.getElementById('resumeScoreDisplay');
    const scoreCircle = document.getElementById('scoreCircle');
    const feedbackEl = document.getElementById('resumeAnalysisFeedback');

    if (scoreDisplay) {
        let current = 0;
        const interval = setInterval(() => {
            if (current >= scoreVal) {
                scoreDisplay.textContent = scoreVal;
                clearInterval(interval);
            } else {
                current++;
                scoreDisplay.textContent = current;
            }
        }, 20);
    }

    if (scoreCircle) {
        const circumference = 502; // stroke-dasharray
        const offset = circumference - (scoreVal / 100) * circumference;
        setTimeout(() => {
            scoreCircle.style.strokeDashoffset = offset;
        }, 100);
    }

    if (feedbackEl) {
        if (scoreVal >= 85) feedbackEl.textContent = "Exceptional profile! Your resume is highly competitive for top-tier roles. Ready for the interview room.";
        else if (scoreVal >= 70) feedbackEl.textContent = "Strong profile detected. A few minor optimizations in project metrics could make it even better.";
        else feedbackEl.textContent = "Solid foundation. We recommend adding more quantifiable achievements to your projects section.";
    }
}

function getBadgeColor(type) {
    switch (type) {
        case 'Technical': return 'var(--primary)';
        case 'HR': return 'var(--accent-rose)';
        case 'Aptitude': return 'var(--accent-emerald)';
        case 'Project': return 'var(--accent-blue)';
        default: return 'gray';
    }
}

function goToStep(step) {
    // Hide all views
    Object.values(views).forEach(el => el.style.display = 'none');
    Object.values(indicators).forEach(el => el.classList.remove('active'));

    // Show target view
    views[step].style.display = 'block';

    // Activate indicators up to current step
    for (let i = 1; i <= step; i++) {
        indicators[i].classList.add('active');
    }

    currentStep = step;
}

function startInterview() {
    goToStep(3);
    const qaList = document.getElementById('qaList');
    qaList.innerHTML = MOCK_QA_DATA.map((item, index) => `
        <div class="glass glass-card animate-fade-in" style="animation-delay: ${index * 0.1}s;">
            <div style="margin-bottom: 0.5rem;">
                <span class="badge" style="background: ${getBadgeColor(item.category.split(' - ')[0])}">${item.category}</span>
            </div>
            <h4 style="margin-bottom: 1rem; color: #e2e8f0; font-size: 1.1rem;">${item.question}</h4>
            <div style="background: rgba(15, 23, 42, 0.4); padding: 1.25rem; border-radius: 0.75rem; border-left: 3px solid var(--accent-emerald);">
                <p style="color: var(--text-muted); font-size: 0.95rem; margin: 0; line-height: 1.6;">
                    <strong style="color: var(--accent-emerald); display: block; margin-bottom: 0.5rem;">Expected Answer:</strong>
                    ${item.answer}
                </p>
            </div>
        </div>
    `).join('');
}
