<?php 
$pageTitle = 'Openly | AI Resume Analyzer';
$extraStyles = '
    <style>
        .upload-zone {
            border: 2px dashed var(--glass-border);
            border-radius: 1.5rem;
            padding: 4rem 2rem;
            text-align: center;
            transition: var(--transition);
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .upload-zone:hover,
        .upload-zone.drag-over {
            border-color: var(--primary);
            background: rgba(99, 102, 241, 0.1);
        }

        .skill-tag {
            background: rgba(99, 102, 241, 0.2);
            color: var(--primary-light);
            border: 1px solid var(--primary);
            padding: 0.5rem 1rem;
            border-radius: 2rem;
            font-size: 0.875rem;
            display: inline-block;
            margin: 0.25rem;
        }

        .chat-container {
            height: 500px;
            display: flex;
            flex-direction: column;
        }

        .chat-history {
            flex: 1;
            overflow-y: auto;
            padding: 1rem;
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .chat-input-wrapper {
            padding: 1rem;
            border-top: 1px solid var(--glass-border);
            display: flex;
            gap: 0.5rem;
        }

        .step-indicator {
            display: flex;
            justify-content: space-between;
            margin-bottom: 2rem;
            position: relative;
        }

        .step-indicator::before {
            content: \'\';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 2px;
            background: var(--glass-border);
            z-index: 0;
            transform: translateY(-50%);
        }

        .step {
            position: relative;
            z-index: 1;
            background: var(--bg-dark);
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid var(--glass-border);
            color: var(--text-muted);
            transition: var(--transition);
        }

        .step.active {
            border-color: var(--primary);
            background: var(--primary);
            color: white;
            box-shadow: 0 0 15px var(--primary-glow);
        }
    </style>
';
include 'includes/header.php'; 
?>

    <main class="main-content" style="max-width: 1400px; margin: 0 auto; padding: 4rem 4rem;">
        <header style="margin-bottom: 4rem;">
            <h1 style="font-size: 3rem; margin-bottom: 1rem; letter-spacing: -1px;">AI Resume <span>Coach</span></h1>
            <p style="color: var(--text-muted); font-size: 1.1rem;">Upload your resume, get deep AI analysis, and practice mission-critical interviews.</p>
        </header>

        <!-- Stepper -->
        <div style="max-width: 800px; margin: 0 auto 5rem;">
            <div class="step-indicator">
                <div class="step active" id="step1-indicator"><i class="fas fa-upload"></i></div>
                <div class="step" id="step2-indicator"><i class="fas fa-brain"></i></div>
                <div class="step" id="step3-indicator"><i class="fas fa-comments"></i></div>
            </div>
            <div style="display: flex; justify-content: space-between; color: var(--text-muted); font-size: 0.9rem; font-weight: 600; margin-top: -1rem; padding: 0 0.5rem;">
                <span style="color: var(--primary);">UPLOAD</span>
                <span>ANALYSIS</span>
                <span>INTERVIEW</span>
            </div>
        </div>

        <!-- View 1: Upload (Active by default) -->
        <div id="view-upload" class="animate-fade-in">
            <div class="quiz-card" style="max-width: 900px; margin: 0 auto; padding: 1.5rem;">
                <div class="upload-zone" id="dropZone" style="background: rgba(255,255,255,0.02); border-radius: 2rem; border-style: dashed;">
                    <i class="fas fa-cloud-upload-alt" style="font-size: 5rem; color: var(--primary); margin-bottom: 2rem; opacity: 0.8;"></i>
                    <h3 style="font-size: 2rem; margin-bottom: 1rem;">Drop your Resume here</h3>
                    <p style="color: var(--text-muted); font-size: 1.1rem; margin-bottom: 2.5rem;">Securely process PDF or DOCX files (Max 5MB)</p>
                    <input type="file" id="fileInput" hidden accept=".pdf,.doc,.docx">
                    <button class="btn btn-primary" style="padding: 1.25rem 3rem; font-size: 1.1rem; border-radius: 1.25rem;" onclick="document.getElementById('fileInput').click()">Select Document</button>
                </div>
            </div>

            <!-- Features Grid -->
            <div class="quiz-grid" style="margin-top: 5rem; justify-content: center; padding: 0;">
                <div class="quiz-card" style="max-width: 360px; padding: 2.5rem; text-align: center;">
                    <div style="height: 60px; display: flex; align-items: center; justify-content: center; margin-bottom: 1.5rem;">
                        <i class="fas fa-search" style="font-size: 2.5rem; color: var(--accent-blue);"></i>
                    </div>
                    <h4 style="font-size: 1.25rem; margin-bottom: 1rem;">Smart Extraction</h4>
                    <p style="color: var(--text-muted); font-size: 0.95rem; line-height: 1.6;">Precision parsing for skills, projects, and educational credentials.</p>
                </div>
                <div class="quiz-card" style="max-width: 360px; padding: 2.5rem; text-align: center;">
                    <div style="height: 60px; display: flex; align-items: center; justify-content: center; margin-bottom: 1.5rem;">
                        <i class="fas fa-robot" style="font-size: 2.5rem; color: var(--secondary);"></i>
                    </div>
                    <h4 style="font-size: 1.25rem; margin-bottom: 1rem;">Deep AI Insights</h4>
                    <p style="color: var(--text-muted); font-size: 0.95rem; line-height: 1.6;">Actionable feedback on resume scoring and industry alignment gaps.</p>
                </div>
                <div class="quiz-card" style="max-width: 360px; padding: 2.5rem; text-align: center;">
                    <div style="height: 60px; display: flex; align-items: center; justify-content: center; margin-bottom: 1.5rem;">
                        <i class="fas fa-microphone-alt" style="font-size: 2.5rem; color: var(--accent-emerald);"></i>
                    </div>
                    <h4 style="font-size: 1.25rem; margin-bottom: 1rem;">Mock Coaching</h4>
                    <p style="color: var(--text-muted); font-size: 0.95rem; line-height: 1.6;">Profile-based interview questions to sharpen your narrative.</p>
                </div>
            </div>
        </div>

        <!-- View 2: Analysis (Hidden until upload) -->
        <div id="view-analysis" style="display: none;" class="animate-fade-in">
            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 3rem;">
                <div style="display: flex; flex-direction: column; gap: 2.5rem;">
                    <div class="quiz-card" style="max-width: none;">
                        <h3 style="margin-bottom: 2rem; font-size: 1.5rem;"><i class="fas fa-id-card" style="color: var(--primary); margin-right: 0.75rem;"></i> Candidate Identity</h3>
                        <div style="display: flex; gap: 1.5rem; align-items: center; margin-bottom: 1.5rem;">
                            <div class="user-avatar" style="width: 70px; height: 70px; font-size: 1.5rem; background: var(--primary); color: #050a18;">?</div>
                            <div>
                                <h4 id="candidateName" style="font-size: 1.5rem;">Detecting...</h4>
                                <p id="experienceLevel" style="color: var(--text-muted); font-size: 1.1rem;">Experience: Analyzing</p>
                            </div>
                        </div>
                        <div id="skillsList" style="margin-top: 1.5rem;"></div>
                    </div>

                    <div class="quiz-card" style="max-width: none;">
                        <h3 style="margin-bottom: 2rem; font-size: 1.5rem;"><i class="fas fa-graduation-cap" style="color: var(--accent-blue); margin-right: 0.75rem;"></i> Academic Background</h3>
                        <div id="educationList" style="display: flex; flex-direction: column; gap: 1rem;"></div>
                    </div>

                    <div class="quiz-card" style="max-width: none;">
                        <h3 style="margin-bottom: 2rem; font-size: 1.5rem;"><i class="fas fa-project-diagram" style="color: var(--accent-emerald); margin-right: 0.75rem;"></i> Key Projects</h3>
                        <div id="projectsList" style="display: flex; flex-direction: column; gap: 1rem;"></div>
                    </div>
                </div>

                <div style="display: flex; flex-direction: column; gap: 2.5rem;">
                    <div class="quiz-card" style="max-width: none; text-align: center; padding: 3rem 2rem;">
                        <h3 style="margin-bottom: 2rem;">Resume Strength</h3>
                        <div style="position: relative; width: 180px; height: 180px; margin: 0 auto;">
                            <svg style="width: 100%; height: 100%; transform: rotate(-90deg);">
                                <circle cx="90" cy="90" r="80" stroke="rgba(255,255,255,0.05)" stroke-width="12" fill="none"></circle>
                                <circle id="scoreCircle" cx="90" cy="90" r="80" stroke="var(--primary)" stroke-width="12" fill="none" stroke-dasharray="502" stroke-dashoffset="502" style="transition: stroke-dashoffset 2s ease-out;"></circle>
                            </svg>
                            <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);">
                                <span id="resumeScoreDisplay" style="font-size: 3rem; font-weight: 800;">0</span>
                                <span style="font-size: 1.1rem; opacity: 0.6;">/100</span>
                            </div>
                        </div>
                        <p id="resumeAnalysisFeedback" style="color: var(--text-muted); margin-top: 2rem; line-height: 1.6;">Uploading and analyzing your profile...</p>
                    </div>

                    <div class="quiz-card" style="max-width: none;">
                        <h3 style="margin-bottom: 1.5rem; font-size: 1.25rem;"><i class="fas fa-list-ul" style="color: var(--secondary); margin-right: 0.75rem;"></i> Focus Topics</h3>
                        <div id="topicsList" style="display: flex; flex-direction: column; gap: 0.75rem;"></div>
                    </div>

                    <button onclick="startInterview()" class="btn btn-primary" style="padding: 1.5rem; font-size: 1.25rem; justify-content: center; width: 100%; border-radius: 1.5rem;">
                        Enter Interview Room <i class="fas fa-chevron-right" style="margin-left: 0.75rem;"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- View 3: Interview -->
        <div id="view-interview" style="display: none;" class="animate-fade-in">
            <div style="max-width: 1000px; margin: 0 auto;">
                <div style="text-align: center; margin-bottom: 4rem;">
                    <h2 style="font-size: 2.5rem; margin-bottom: 1rem; letter-spacing: -1px;">Mission Readiness</h2>
                    <p style="color: var(--text-muted); font-size: 1.1rem;">Review your personalized AI-predicted interview questions.</p>
                </div>
                <div id="qaList" style="display: flex; flex-direction: column; gap: 2rem;"></div>
                
                <div style="margin-top: 5rem; text-align: center; display: flex; justify-content: center; gap: 2rem;">
                    <button onclick="location.reload()" class="btn btn-outline" style="padding: 1.25rem 2.5rem; font-size: 1.1rem;">Another Analysis</button>
                    <button onclick="window.location.href='dashboard.php'" class="btn btn-primary" style="padding: 1.25rem 2.5rem; font-size: 1.1rem;">Performance Dashboard</button>
                </div>
            </div>
        </div>
    </main>

<?php 
$extraScripts = '
    <script src="resume_analyzer.js"></script>
    <script>
        function logout() {
            window.location.href = \'index.php\';
        }
    </script>
';
include 'includes/footer.php'; 
?>
