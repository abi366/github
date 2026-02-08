<?php 
$pageTitle = 'Openly | Experiment Space';
$extraStyles = '
    <style>
        .experiment-container {
            display: grid;
            grid-template-columns: 1fr 1.2fr;
            gap: 2rem;
            height: calc(100vh - 250px);
        }

        .code-box {
            background: #0f172a;
            border-radius: 1rem;
            padding: 1.5rem;
            font-family: \'Fira Code\', monospace;
            border: 1px solid var(--glass-border);
            overflow: auto;
            flex: 1;
            font-size: 0.9rem;
            line-height: 1.5;
        }

        .simulation-box {
            background: rgba(30, 41, 59, 0.5);
            border-radius: 1.5rem;
            border: 1px solid var(--glass-border);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            position: relative;
            overflow: hidden;
            padding: 2rem;
        }

        .experiment-selector {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
            overflow-x: auto;
            padding-bottom: 0.5rem;
        }

        .exp-tab {
            padding: 0.75rem 1.5rem;
            border-radius: 1rem;
            cursor: pointer;
            transition: var(--transition);
            border: 1px solid var(--glass-border);
            color: var(--text-muted);
            white-space: nowrap;
            background: var(--card-bg);
        }

        .exp-tab.active {
            background: var(--primary);
            color: white;
            border-color: var(--primary);
        }

        /* Lab Specifics */
        .color-preview {
            width: 200px;
            height: 200px;
            border-radius: 2rem;
            background: var(--primary);
            margin-bottom: 2rem;
            box-shadow: 0 0 50px var(--primary-glow);
            transition: filter 0.3s ease;
        }

        .binary-cell {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }

        .bit-box {
            width: 50px;
            height: 70px;
            background: var(--bg-dark);
            border: 2px solid var(--primary);
            border-radius: 0.5rem;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 2rem;
            font-weight: bold;
            color: var(--accent-blue);
        }

        .physics-ball {
            position: absolute;
            width: 40px;
            height: 40px;
            background: radial-gradient(circle at 30% 30%, #a855f7, #6366f1);
            border-radius: 50%;
            cursor: pointer;
            box-shadow: 0 0 20px rgba(99, 102, 241, 0.4);
        }
    </style>
';
include 'includes/header.php'; 
?>

    <main class="main-content" style="max-width: 1400px; margin: 0 auto; padding: 4rem 4rem;">
        <header style="margin-bottom: 2rem;">
            <h1 style="font-size: 2.5rem; margin-bottom: 0.5rem;">Experiment Space</h1>
            <p style="color: var(--text-muted);">Visualize code logic in real-time. Change the code and watch the magic!</p>
        </header>

        <div class="experiment-selector">
            <div class="exp-tab active" onclick="switchExperiment('particle')" id="tab-particle"><i class="fas fa-atom"></i> Particle Gen</div>
            <div class="exp-tab" onclick="switchExperiment('color')" id="tab-color"><i class="fas fa-palette"></i> Color Lab</div>
            <div class="exp-tab" onclick="switchExperiment('physics')" id="tab-physics"><i class="fas fa-rocket"></i> Physics Lab</div>
            <div class="exp-tab" onclick="switchExperiment('logic')" id="tab-logic"><i class="fas fa-microchip"></i> Logic Lab</div>
        </div>

        <div class="experiment-container animate-fade-in">
            <!-- Code Panel -->
            <div class="glass glass-card" style="display: flex; flex-direction: column;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                    <h3 id="labTitle" style="font-size: 1rem; color: var(--accent-blue);">JS Particle Generator</h3>
                    <button onclick="runExperiment()" class="btn btn-primary btn-sm" style="padding: 0.4rem 1rem;"><i class="fas fa-play"></i> Run Code</button>
                </div>
                <div class="code-box" id="editor" contenteditable="true" spellcheck="false">
                    <!-- Loaded by JS -->
                </div>
                <p style="font-size: 0.75rem; color: var(--text-muted); margin-top: 1rem;"><i class="fas fa-info-circle"></i> Tip: Edit the code and click Run to see changes!</p>
            </div>

            <!-- Simulation Panel -->
            <div class="glass glass-card simulation-box" id="simContainer">
                <p id="emptyMsg" style="color: var(--text-muted); text-align: center;">Click "Run Code" to start experiment</p>
            </div>
        </div>
    </main>

<?php 
$extraScripts = '
    <script>
        const labConfigs = {
            particle: {
                title: \'JS Particle Generator\',
                code: `<span style="color:#a855f7">function</span> <span style="color:#6366f1">generate</span>() {<br>&nbsp;&nbsp;<span style="color:#a855f7">for</span>(let i=0; i<30; i++) {<br>&nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#6366f1">spawnParticle</span>({<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;color: <span style="color:#10b981">\'rainbow\'</span>,<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;speed: <span style="color:#38bdf8">2.5</span><br>&nbsp;&nbsp;&nbsp;&nbsp;});<br>&nbsp;&nbsp;}<br>}`
            },
            color: {
                title: \'CSS Filter Lab\',
                code: `<span style="color:#a855f7">function</span> <span style="color:#6366f1">applyFilters</span>() {<br>&nbsp;&nbsp;<span style="color:#6366f1">target</span>.style.filter = <span style="color:#10b981">\'hue-rotate(90deg) blur(5px) brightness(1.2)\'</span>;<br>&nbsp;&nbsp;<span style="color:#6366f1">target</span>.style.transform = <span style="color:#10b981">\'scale(1.1)\'</span>;<br>}`
            },
            physics: {
                title: \'Gravity Simulator\',
                code: `<span style="color:#a855f7">function</span> <span style="color:#6366f1">simulate</span>() {<br>&nbsp;&nbsp;<span style="color:#6366f1">world</span>.setGravity(<span style="color:#38bdf8">9.8</span>);<br>&nbsp;&nbsp;<span style="color:#6366f1">world</span>.addObject({<br>&nbsp;&nbsp;&nbsp;&nbsp;mass: <span style="color:#38bdf8">5</span>,<br>&nbsp;&nbsp;&nbsp;&nbsp;friction: <span style="color:#38bdf8">0.1</span><br>&nbsp;&nbsp;});<br>}`
            },
            logic: {
                title: \'Binary Logic Lab\',
                code: `<span style="color:#a855f7">function</span> <span style="color:#6366f1">convert</span>(decimal) {<br>&nbsp;&nbsp;<span style="color:#a855f7">return</span> decimal.toString(<span style="color:#38bdf8">2</span>).padStart(<span style="color:#38bdf8">4</span>, <span style="color:#10b981">\'0\'</span>);<br>}`
            }
        };

        let currentLab = \'particle\';

        function switchExperiment(lab) {
            currentLab = lab;
            document.querySelectorAll(\'.exp-tab\').forEach(t => t.classList.remove(\'active\'));
            document.getElementById(`tab-${lab}`).classList.add(\'active\');

            document.getElementById(\'labTitle\').textContent = labConfigs[lab].title;
            document.getElementById(\'editor\').innerHTML = labConfigs[lab].code;
            document.getElementById(\'simContainer\').innerHTML = `<p id="emptyMsg" style="color: var(--text-muted); text-align: center;">Click "Run Code" to start experiment</p>`;
        }

        // Initialize first lab
        switchExperiment(\'particle\');

        function runExperiment() {
            const container = document.getElementById(\'simContainer\');
            container.innerHTML = \'\';

            if (currentLab === \'particle\') {
                for (let i = 0; i < 30; i++) {
                    setTimeout(() => {
                        const p = document.createElement(\'div\');
                        p.style.cssText = `position:absolute; width:15px; height:15px; border-radius:50%; background:var(--primary); left:${Math.random() * 90}%; top:100%; transition:all 0.8s ease;`;
                        container.appendChild(p);
                        setTimeout(() => {
                            p.style.top = Math.random() * 90 + \'%\';
                            p.style.background = `hsl(${Math.random() * 360}, 70%, 60%)`;
                            p.style.transform = `scale(${Math.random() * 2})`;
                        }, 50);
                    }, i * 30);
                }
            } else if (currentLab === \'color\') {
                const preview = document.createElement(\'div\');
                preview.className = \'color-preview\';
                container.appendChild(preview);

                const label = document.createElement(\'p\');
                label.textContent = "Applying filters...";
                container.appendChild(label);

                setTimeout(() => {
                    preview.style.filter = \'hue-rotate(90deg) blur(5px) brightness(1.2)\';
                    preview.style.transform = \'scale(1.1)\';
                    label.innerHTML = "Filters Applied: <span style=\'color:var(--accent-blue)\'>hue-rotate(90deg)</span>";
                }, 500);
            } else if (currentLab === \'physics\') {
                for (let i = 0; i < 3; i++) {
                    const ball = document.createElement(\'div\');
                    ball.className = \'physics-ball\';
                    ball.style.left = (20 + (i * 30)) + \'%\';
                    ball.style.top = \'10%\';
                    container.appendChild(ball);

                    let velocity = 0;
                    let position = 10;
                    const gravity = 0.5;

                    const anim = setInterval(() => {
                        velocity += gravity;
                        position += velocity;
                        if (position > 80) {
                            position = 80;
                            velocity *= -0.7; // Bounce
                        }
                        ball.style.top = position + \'%\';
                    }, 30);

                    ball.onclick = () => velocity -= 15; // Kick up
                }
            } else if (currentLab === \'logic\') {
                const inputVal = Math.floor(Math.random() * 15) + 1;
                const binary = inputVal.toString(2).padStart(4, \'0\');

                container.innerHTML = `
                    <h3 style="margin-bottom:1rem">Decimal: <span style="color:var(--primary)">${inputVal}</span></h3>
                    <div class="binary-cell">
                        \${binary.split(\'\').map(b => `<div class="bit-box">\${b}</div>`).join(\'\')}
                    </div>
                    <p style="margin-top:2rem; color:var(--text-muted)">Real-time binary conversion</p>
                `;
            }
        }
    </script>
';
include 'includes/footer.php'; 
?>
