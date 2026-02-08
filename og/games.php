<?php 
$pageTitle = 'Openly | Gamification';
$extraStyles = '
    <style>
        .game-canvas {
            width: 100%;
            height: 450px;
            background: #0f172a;
            border-radius: 1.5rem;
            border: 2px solid var(--primary);
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .game-selector {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
            justify-content: center;
        }

        .game-tab {
            padding: 0.75rem 1.5rem;
            border-radius: 1rem;
            cursor: pointer;
            transition: var(--transition);
            border: 1px solid var(--glass-border);
            color: var(--text-muted);
        }

        .game-tab.active {
            background: var(--primary);
            color: white;
            border-color: var(--primary);
        }

        /* Code Racer Styles */
        .code-to-type {
            font-family: monospace;
            font-size: 2rem;
            color: var(--text-white);
            margin-bottom: 2rem;
            letter-spacing: 2px;
        }

        .game-input {
            background: transparent;
            border: none;
            border-bottom: 2px solid var(--primary);
            color: var(--accent-blue);
            font-size: 2rem;
            font-family: monospace;
            text-align: center;
            outline: none;
            width: 80%;
        }

        /* Math Racer Styles */
        .track {
            position: absolute;
            bottom: 0;
            width: 100%;
            height: 150px;
            background: #1e293b;
            overflow: hidden;
        }

        .road-line {
            position: absolute;
            top: 50%;
            width: 50px;
            height: 4px;
            background: rgba(255, 255, 255, 0.2);
            animation: roadMove 1s linear infinite;
        }

        @keyframes roadMove {
            0% {
                left: 100%;
            }

            100% {
                left: -100px;
            }
        }

        .car {
            position: absolute;
            bottom: 40px;
            left: 50px;
            font-size: 3rem;
            transition: all 0.5s ease;
            z-index: 10;
        }

        .math-problem {
            font-size: 3.5rem;
            font-weight: bold;
            color: var(--text-white);
            margin-bottom: 2rem;
            text-shadow: 0 0 20px var(--primary-glow);
        }

        /* Memory Matrix Styles */
        .memory-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1rem;
            max-width: 400px;
            margin: 0 auto;
        }

        .memory-card {
            aspect-ratio: 1;
            background: #1e293b;
            border-radius: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            cursor: pointer;
            transition: var(--transition);
            border: 2px solid var(--glass-border);
            position: relative;
            transform-style: preserve-3d;
        }

        .memory-card.flipped {
            background: var(--primary);
            transform: rotateY(180deg);
        }

        .memory-card.matched {
            background: var(--accent-emerald);
            cursor: default;
            opacity: 0.7;
        }

        /* Color Lab Styles */
        .color-target {
            font-size: 4rem;
            font-weight: 900;
            margin-bottom: 2rem;
            text-shadow: 0 0 30px rgba(255, 255, 255, 0.2);
        }

        .color-options {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1.5rem;
            width: 100%;
            max-width: 400px;
            margin: 0 auto;
        }

        .color-btn {
            height: 100px;
            border-radius: 1.5rem;
            cursor: pointer;
            transition: var(--transition);
            border: 4px solid transparent;
        }

        .color-btn:hover {
            transform: scale(1.05);
            border-color: white;
        }

        .color-red { background: #f43f5e; box-shadow: 0 0 20px rgba(244, 63, 94, 0.3); }
        .color-blue { background: #3b82f6; box-shadow: 0 0 20px rgba(59, 130, 246, 0.3); }
        .color-green { background: #10b981; box-shadow: 0 0 20px rgba(16, 185, 129, 0.3); }
        .color-yellow { background: #fbbf24; box-shadow: 0 0 20px rgba(251, 191, 36, 0.3); }

        .stats-hud {
            position: absolute;
            top: 1rem;
            right: 1rem;
            display: flex;
            gap: 1rem;
            z-index: 20;
        }

        /* Puzzle Maker Styles */
        .puzzle-board {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            width: 320px;
            height: 320px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.03);
            border: 2px solid var(--primary);
            padding: 10px;
            border-radius: 1rem;
        }

        .puzzle-piece {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            font-weight: 800;
            cursor: pointer;
            border-radius: 0.75rem;
            transition: var(--transition);
        }

        .puzzle-piece:hover {
            transform: scale(1.05);
            filter: brightness(1.2);
        }

        .puzzle-piece.empty {
            background: transparent;
            border: 2px dashed var(--glass-border);
            cursor: default;
        }

        .puzzle-piece.empty:hover {
            transform: none;
        }
    </style>
';
include 'includes/header.php'; 
?>

    <main class="main-content" style="max-width: 1400px; margin: 0 auto; padding: 4rem 4rem;">
        <header style="margin-bottom: 3rem;">
            <h1 style="font-size: 2.5rem; margin-bottom: 0.5rem;">Gamification Space</h1>
            <p style="color: var(--text-muted);">Learning is fun! Play games and earn XP.</p>
        </header>

        <div class="game-selector">
            <div class="game-tab active" onclick="switchGame('code')" id="tab-code"><i class="fas fa-bolt"></i> Code Racer</div>
            <div class="game-tab" onclick="switchGame('math')" id="tab-math"><i class="fas fa-car-side"></i> Math Racer</div>
            <div class="game-tab" onclick="switchGame('word')" id="tab-word"><i class="fas fa-magic"></i> Word Wizard</div>
            <div class="game-tab" onclick="switchGame('puzzle')" id="tab-puzzle"><i class="fas fa-puzzle-piece"></i> Puzzle Maker</div>
            <div class="game-tab" onclick="switchGame('memory')" id="tab-memory"><i class="fas fa-brain"></i> Memory Matrix</div>
            <div class="game-tab" onclick="switchGame('color')" id="tab-color"><i class="fas fa-palette"></i> Color Lab</div>
        </div>

        <div class="glass glass-card animate-fade-in" style="padding: 2.5rem; text-align: center;">
            <div id="gameDescription" style="margin-bottom: 2rem;">
                <h2 id="gameTitle" style="margin-bottom: 1rem;"><i class="fas fa-bolt" style="color: #fbbf24;"></i> Code Racer</h2>
                <p id="gameSub" style="color: var(--text-muted);">Type the code snippet as fast as you can!</p>
            </div>

            <div class="game-canvas" id="gameArea">
                <div class="stats-hud">
                    <div class="glass" style="padding: 0.5rem 1rem; border-radius: 0.5rem; background: rgba(0,0,0,0.5);">Score: <span id="score">0</span></div>
                    <div class="glass" style="padding: 0.5rem 1rem; border-radius: 0.5rem; background: rgba(0,0,0,0.5);">Time: <span id="timer">30</span>s</div>
                </div>

                <div id="startScreen">
                    <button onclick="startGame()" class="btn btn-primary btn-lg" style="font-size: 1.5rem; padding: 1.5rem 3rem;">Start Game</button>
                </div>

                <div id="gamePlay" style="display: none; width: 100%; text-align: center; height: 100%; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                    <!-- Code Racer Content -->
                    <div id="codeRacerContent" style="display: none;">
                        <div class="code-to-type" id="targetWord">function()</div>
                    </div>

                    <!-- Math Racer Content -->
                    <div id="mathRacerContent" style="display: none; width: 100%;">
                        <div class="math-problem" id="mathProblem">5 + 3</div>
                        <div class="track">
                            <div class="road-line" style="top: 20%; animation-delay: 0s;"></div>
                            <div class="road-line" style="top: 50%; animation-delay: 0.3s;"></div>
                            <div class="road-line" style="top: 80%; animation-delay: 0.6s;"></div>
                            <div class="car" id="playerCar">🏎️</div>
                        </div>
                    </div>

                    <!-- Word Wizard Content -->
                    <div id="wordWizardContent" style="display: none;">
                        <div class="scrambled-word" id="scrambledWord">TPYONH</div>
                        <p style="color: var(--text-muted); margin-bottom: 1rem;">Unscramble the word!</p>
                    </div>

                    <!-- Puzzle Maker Content -->
                    <div id="puzzleMakerContent" style="display: none;">
                        <div class="puzzle-board" id="puzzleBoard"></div>
                        <p style="color: var(--text-muted); margin-top: 1.5rem;">Arrange the tiles in order!</p>
                    </div>

                    <!-- Memory Matrix Content -->
                    <div id="memoryContent" style="display: none;">
                        <div class="memory-grid" id="memoryGrid"></div>
                    </div>

                    <!-- Color Lab Content -->
                    <div id="colorContent" style="display: none; width: 100%;">
                        <div class="color-target" id="colorTarget">RED</div>
                        <div class="color-options">
                            <div class="color-btn color-red" onclick="checkColor('RED')"></div>
                            <div class="color-btn color-blue" onclick="checkColor('BLUE')"></div>
                            <div class="color-btn color-green" onclick="checkColor('GREEN')"></div>
                            <div class="color-btn color-yellow" onclick="checkColor('YELLOW')"></div>
                        </div>
                    </div>

                    <input type="text" class="game-input" id="playerInput" autocomplete="off" style="margin-top: 2rem;">
                </div>
            </div>

            <div style="margin-top: 3rem; display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
                <div class="glass glass-card" style="padding: 1.5rem; background: rgba(16, 185, 129, 0.1);">
                    <i class="fas fa-trophy" style="font-size: 2rem; color: #fbbf24; margin-bottom: 1rem;"></i>
                    <h3>Leaderboard</h3>
                    <p style="font-size: 0.875rem; color: var(--text-muted);">Rank #1: Abhi (5,400 XP)</p>
                </div>
                <div class="glass glass-card" style="padding: 1.5rem; background: rgba(99, 102, 241, 0.1);">
                    <i class="fas fa-award"
                        style="font-size: 2rem; color: var(--primary); margin-bottom: 1rem;"></i>
                    <h3>Achievements</h3>
                    <p style="font-size: 0.875rem; color: var(--text-muted);">Unlocked: 5 Badges</p>
                </div>
            </div>
        </div>
    </main>

<?php 
$extraScripts = '
    <script>
        let currentGame = \'code\';
        let currentScore = 0;
        let timeLeft = 30;
        let timerId;
        let targetValue = \'\';

        const codeSnippets = [\'const\', \'function\', \'return\', \'async\', \'await\', \'import\', \'export\', \'class\', \'extends\', \'console.log\'];
        const wordList = [\'PYTHON\', \'JAVASCRIPT\', \'HTML\', \'CSS\', \'VARIABLE\', \'LOOP\', \'STRING\', \'ARRAY\', \'OBJECT\', \'BOOLEAN\'];

        const gameConfigs = {
            code: {
                title: \'<i class="fas fa-bolt" style="color: #fbbf24;"></i> Code Racer\',
                subtitle: \'Type the code snippet as fast as you can!\'
            },
            math: {
                title: \'<i class="fas fa-car-side" style="color: #38bdf8;"></i> Math Racer\',
                subtitle: \'Solve math problems to speed up your car!\'
            },
            word: {
                title: \'<i class="fas fa-magic" style="color: #10b981;"></i> Word Wizard\',
                subtitle: \'Unscramble the hidden coding words!\'
            },
            puzzle: {
                title: \'<i class="fas fa-puzzle-piece" style="color: var(--secondary);"></i> Puzzle Maker\',
                subtitle: \'Arrange the tiles in numerical order!\'
            },
            memory: {
                title: \'<i class="fas fa-brain" style="color: #6366f1;"></i> Memory Matrix\',
                subtitle: \'Match all the pairs before time runs out!\'
            },
            color: {
                title: \'<i class="fas fa-palette" style="color: #f43f5e;"></i> Color Lab\',
                subtitle: \'Click the color that matches the WORD!\'
            }
        };

        function switchGame(game) {
            if (timerId) endGame();
            currentGame = game;

            // Update UI
            document.querySelectorAll(\'.game-tab\').forEach(tab => tab.classList.remove(\'active\'));
            document.getElementById(`tab-${game}`).classList.add(\'active\');

            document.getElementById(\'gameTitle\').innerHTML = gameConfigs[game].title;
            document.getElementById(\'gameSub\').textContent = gameConfigs[game].subtitle;

            // Reset start screen
            document.getElementById(\'startScreen\').innerHTML = `
                <button onclick="startGame()" class="btn btn-primary btn-lg" style="font-size: 1.5rem; padding: 1.5rem 3rem;">Start Game</button>
            `;
            document.getElementById(\'startScreen\').style.display = \'block\';
            document.getElementById(\'gamePlay\').style.display = \'none\';
        }

        function startGame() {
            document.getElementById(\'startScreen\').style.display = \'none\';
            document.getElementById(\'gamePlay\').style.display = \'flex\';

            // Show correct content
            document.getElementById(\'codeRacerContent\').style.display = currentGame === \'code\' ? \'block\' : \'none\';
            document.getElementById(\'mathRacerContent\').style.display = currentGame === \'math\' ? \'block\' : \'none\';
            document.getElementById(\'wordWizardContent\').style.display = currentGame === \'word\' ? \'block\' : \'none\';
            document.getElementById(\'puzzleMakerContent\').style.display = currentGame === \'puzzle\' ? \'block\' : \'none\';
            document.getElementById(\'memoryContent\').style.display = currentGame === \'memory\' ? \'block\' : \'none\';
            document.getElementById(\'colorContent\').style.display = currentGame === \'color\' ? \'block\' : \'none\';

            if ([\'code\', \'math\', \'word\'].includes(currentGame)) {
                document.getElementById(\'playerInput\').style.display = \'block\';
                document.getElementById(\'playerInput\').focus();
            } else {
                document.getElementById(\'playerInput\').style.display = \'none\';
            }

            currentScore = 0;
            timeLeft = 30;
            updateHUD();
            nextChallenge();

            timerId = setInterval(() => {
                timeLeft--;
                updateHUD();
                if (timeLeft <= 0) endGame();
            }, 1000);
        }

        function nextChallenge() {
            const input = document.getElementById(\'playerInput\');
            input.value = \'\';

            if (currentGame === \'code\') {
                targetValue = codeSnippets[Math.floor(Math.random() * codeSnippets.length)];
                document.getElementById(\'targetWord\').textContent = targetValue;
            } else if (currentGame === \'math\') {
                const a = Math.floor(Math.random() * 12) + 1;
                const b = Math.floor(Math.random() * 12) + 1;
                const ops = [\'+\', \'-\', \'*\'];
                const op = ops[Math.floor(Math.random() * ops.length)];
                document.getElementById(\'mathProblem\').textContent = `\${a} \${op} \${b}`;
                targetValue = eval(`\${a} \${op} \${b}`).toString();
            } else if (currentGame === \'word\') {
                const word = wordList[Math.floor(Math.random() * wordList.length)];
                targetValue = word;
                document.getElementById(\'scrambledWord\').textContent = word.split(\'\').sort(() => Math.random() - 0.5).join(\'\');
            } else if (currentGame === \'puzzle\') {
                initPuzzle();
            } else if (currentGame === \'memory\') {
                initMemory();
            } else if (currentGame === \'color\') {
                initColorChallenge();
            }
        }

        // Memory Game Logic
        const icons = [\'🚀\', \'👾\', \'🌈\', \'🍦\', \'🍕\', \'🐱\', \'🎸\', \'⚽\'];
        let memoryCards = [];
        let flippedCards = [];

        function initMemory() {
            const pairs = [...icons, ...icons].sort(() => Math.random() - 0.5);
            const grid = document.getElementById(\'memoryGrid\');
            grid.innerHTML = \'\';
            memoryCards = pairs.map((icon, idx) => ({ icon, id: idx, matched: false }));
            flippedCards = [];

            memoryCards.forEach(card => {
                const cardEl = document.createElement(\'div\');
                cardEl.className = \'memory-card\';
                cardEl.innerHTML = `<span>\${card.icon}</span>`;
                cardEl.onclick = () => flipCard(cardEl, card);
                grid.appendChild(cardEl);
            });
        }

        function flipCard(el, card) {
            if (flippedCards.length === 2 || el.classList.contains(\'flipped\') || card.matched) return;

            el.classList.add(\'flipped\');
            flippedCards.push({ el, card });

            if (flippedCards.length === 2) {
                if (flippedCards[0].card.icon === flippedCards[1].card.icon) {
                    flippedCards.forEach(f => {
                        f.el.classList.add(\'matched\');
                        f.card.matched = true;
                    });
                    currentScore += 50;
                    flippedCards = [];
                    updateHUD();
                    if (memoryCards.every(c => c.matched)) {
                        setTimeout(() => { alert(\'Memory Mastered! +100 XP\'); nextChallenge(); }, 300);
                    }
                } else {
                    setTimeout(() => {
                        flippedCards.forEach(f => f.el.classList.remove(\'flipped\'));
                        flippedCards = [];
                    }, 1000);
                }
            }
        }

        // Color Lab Logic
        const colors = [\'RED\', \'BLUE\', \'GREEN\', \'YELLOW\'];
        function initColorChallenge() {
            const displayColor = colors[Math.floor(Math.random() * colors.length)];
            const textColor = colors[Math.floor(Math.random() * colors.length)];
            const targetEl = document.getElementById(\'colorTarget\');
            targetEl.textContent = displayColor;
            targetEl.style.color = getHex(textColor);
            targetValue = displayColor;
        }

        function getHex(name) {
            const map = { RED: \'#f43f5e\', BLUE: \'#3b82f6\', GREEN: \'#10b981\', YELLOW: \'#fbbf24\' };
            return map[name];
        }

        function checkColor(color) {
            if (color === targetValue) {
                currentScore += 20;
                updateHUD();
                nextChallenge();
            } else {
                timeLeft = Math.max(0, timeLeft - 5);
                updateHUD();
            }
        }

        // Puzzle Game Logic
        let puzzleState = [1, 2, 3, 4, 5, 6, 7, 8, null];

        function initPuzzle() {
            puzzleState = [1, 2, 3, 4, 5, 6, 7, 8, null].sort(() => Math.random() - 0.5);
            renderPuzzle();
        }

        function renderPuzzle() {
            const board = document.getElementById(\'puzzleBoard\');
            board.innerHTML = \'\';
            puzzleState.forEach((val, idx) => {
                const piece = document.createElement(\'div\');
                piece.className = val === null ? \'puzzle-piece empty\' : \'puzzle-piece\';
                piece.textContent = val || \'\';
                if (val !== null) piece.onclick = () => movePuzzlePiece(idx);
                board.appendChild(piece);
            });
            checkPuzzleWin();
        }

        function movePuzzlePiece(idx) {
            const emptyIdx = puzzleState.indexOf(null);
            const row = Math.floor(idx / 3);
            const col = idx % 3;
            const emptyRow = Math.floor(emptyIdx / 3);
            const emptyCol = emptyIdx % 3;

            const isAdjacent = (Math.abs(row - emptyRow) + Math.abs(col - emptyCol)) === 1;

            if (isAdjacent) {
                puzzleState[emptyIdx] = puzzleState[idx];
                puzzleState[idx] = null;
                renderPuzzle();
            }
        }

        function checkPuzzleWin() {
            const winState = [1, 2, 3, 4, 5, 6, 7, 8, null];
            const isWin = puzzleState.every((val, idx) => val === winState[idx]);
            if (isWin && currentScore > 0) { // Check currentScore > 0 to avoid win on init if lucky
                currentScore += 100;
                updateHUD();
                alert(\'Puzzle Solved! +100 XP\');
                nextChallenge();
            }
        }

        function updateHUD() {
            document.getElementById(\'score\').textContent = currentScore;
            document.getElementById(\'timer\').textContent = timeLeft;
        }

        document.getElementById(\'playerInput\').addEventListener(\'input\', (e) => {
            const val = e.target.value.toUpperCase().trim();
            const target = targetValue.toUpperCase();

            if (val === target) {
                currentScore += 10;

                if (currentGame === \'math\') {
                    // Car animation boost
                    const car = document.getElementById(\'playerCar\');
                    car.style.transform = \'scale(1.2) translateX(30px)\';
                    setTimeout(() => car.style.transform = \'scale(1) translateX(0)\', 300);
                }

                nextChallenge();
                updateHUD();
            }
        });

        function endGame() {
            clearInterval(timerId);
            timerId = null;
            document.getElementById(\'gamePlay\').style.display = \'none\';
            document.getElementById(\'startScreen\').innerHTML = `
                <div class="animate-fade-in">
                    <i class="fas fa-flag-checkered" style="font-size: 4rem; color: var(--primary); margin-bottom: 2rem;"></i>
                    <h2 style="margin-bottom: 1rem; font-size: 3rem;">Game Over!</h2>
                    <p style="font-size: 2rem; margin-bottom: 2rem; color: var(--text-muted);">Final Score: <span style="color: var(--primary); font-weight: 800;">\${currentScore}</span></p>
                    <button onclick="startGame()" class="btn btn-primary" style="padding: 1rem 3rem; font-size: 1.25rem;">Try Again</button>
                    <button onclick="switchGame(\'\${currentGame}\')" class="btn btn-outline" style="margin-left: 1rem;">Main Menu</button>
                </div>
            `;
            document.getElementById(\'startScreen\').style.display = \'block\';
        }
    </script>
';
include 'includes/footer.php'; 
?>
