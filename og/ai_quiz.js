const questions = {
    python: [
        { q: "What is the correct file extension for Python files?", a: ".py", options: [".py", ".pt", ".pyth", ".txt"], feedback: "Python files always end in .py. .pt is sometimes used for PyTorch models." },
        { q: "How do you create a variable with the numeric value 5?", a: "x = 5", options: ["x = 5", "x : 5", "variable x = 5", "int x = 5"], feedback: "Python uses dynamic typing, so you just use the assignment operator (=)." },
        { q: "Which method can be used to remove any whitespace from both the beginning and the end of a string?", a: "strip()", options: ["strip()", "trim()", "len()", "cut()"], feedback: "strip() is the Pythonic way to trim strings. trim() is more common in JS." },
        { q: "Which keyword is used to create a function?", a: "def", options: ["def", "function", "fun", "create"], feedback: "In Python, functions are defined using the 'def' keyword." },
        { q: "Which operator is used for exponentiation?", a: "**", options: ["**", "^", "exp", "pow"], feedback: "Python uses '**' for exponentiation (e.g., 2**3 = 8)." },
        { q: "How do you insert a comment in Python?", a: "#", options: ["#", "//", "/*", "--"], feedback: "Python simple comments start with the '#' symbol." },
        { q: "What is the correct syntax to output 'Hello World' in Python?", a: "print('Hello World')", options: ["print('Hello World')", "echo 'Hello World'", "p('Hello World')", "Console.WriteLine('Hello World')"], feedback: "The print() function is used to output text." },
        { q: "Which collection is ordered, changeable, and allows duplicate members?", a: "List", options: ["List", "Tuple", "Set", "Dictionary"], feedback: "Lists are mutable sequences, typically used to store collections of homogeneous items." },
        { q: "What data type is the object below? L = [1, 23, 'hello', 1]", a: "List", options: ["List", "Tuple", "Array", "Dictionary"], feedback: "Square brackets [] indicate a List in Python." },
        { q: "How do you start a while loop in Python?", a: "while x < y:", options: ["while x < y:", "while (x < y)", "while x < y then", "do while x < y"], feedback: "Python while loops do not require parentheses around the condition, but end with a colon." }
    ],
    javascript: [
        { q: "Inside which HTML element do we put the JavaScript?", a: "<script>", options: ["<script>", "<js>", "<javascript>", "<scripting>"], feedback: "The <script> tag is used for both internal and external JS." },
        { q: "How do you write 'Hello World' in an alert box?", a: "alert('Hello World');", options: ["alert('Hello World');", "msg('Hello World');", "p('Hello World');", "console.log('Hello World');"], feedback: "alert() is a global window method. console.log() prints to the console." },
        { q: "How to write an IF statement in JavaScript?", a: "if (i == 5)", options: ["if (i == 5)", "if i = 5 then", "if i == 5 then", "if i = 5"], feedback: "JS uses parentheses for conditions and curly braces for blocks." },
        { q: "Which event occurs when the user clicks on an HTML element?", a: "onclick", options: ["onclick", "onmouseclick", "onchange", "onmouseover"], feedback: "The onclick event handles mouse clicks on elements." },
        { q: "How do you declare a JavaScript variable?", a: "var carName;", options: ["var carName;", "variable carName;", "v carName;", "string carName;"], feedback: "You can use var, let, or const to declare variables." },
        { q: "Which operator is used to assign a value to a variable?", a: "=", options: ["=", "*", "-", "x"], feedback: "The '=' operator is used for assignment." },
        { q: "What is the correct way to write a JavaScript array?", a: "const colors = ['red', 'green', 'blue']", options: ["const colors = ['red', 'green', 'blue']", "const colors = (1:'red', 2:'green', 3:'blue')", "const colors = 'red', 'green', 'blue'", "const colors = 1 = ('red'), 2 = ('green'), 3 = ('blue')"], feedback: "Arrays are written with square brackets." },
        { q: "How do you find the number with the highest value of x and y?", a: "Math.max(x, y)", options: ["Math.max(x, y)", "Math.ceil(x, y)", "top(x, y)", "ceil(x, y)"], feedback: "Math.max() returns the number with the highest value." },
        { q: "Which symbol is used for comments in JavaScript?", a: "//", options: ["//", "#", "<!--", "**"], feedback: "Single line comments start with //." },
        { q: "How does a FOR loop start?", a: "for (i = 0; i <= 5; i++)", options: ["for (i = 0; i <= 5; i++)", "for (i <= 5; i++)", "for i = 1 to 5", "for (i = 0; i <= 5)"], feedback: "The standard for loop has initialization, condition, and increment/decrement." }
    ],
    sql: [
        { q: "What does SQL stand for?", a: "Structured Query Language", options: ["Structured Query Language", "Strong Question Language", "Structured Question Language", "Simple Query Language"], feedback: "SQL is the standard language for relational database management systems." },
        { q: "Which SQL statement is used to extract data from a database?", a: "SELECT", options: ["SELECT", "GET", "OPEN", "EXTRACT"], feedback: "SELECT is used to query data from a database." },
        { q: "Which SQL statement is used to update data in a database?", a: "UPDATE", options: ["UPDATE", "SAVE", "MODIFY", "SAVE AS"], feedback: "UPDATE is the standard command." },
        { q: "Which SQL statement is used to delete data from a database?", a: "DELETE", options: ["DELETE", "REMOVE", "COLLAPSE", "DROP"], feedback: "DELETE removes rows. DROP removes tables/databases." },
        { q: "Which SQL statement is used to insert new data in a database?", a: "INSERT INTO", options: ["INSERT INTO", "ADD NEW", "INSERT NEW", "ADD RECORD"], feedback: "INSERT INTO is the standard syntax for adding rows." },
        { q: "With SQL, how do you select a column named 'FirstName' from a table named 'Persons'?", a: "SELECT FirstName FROM Persons", options: ["SELECT FirstName FROM Persons", "SELECT Persons.FirstName", "EXTRACT FirstName FROM Persons", "GET FirstName FROM Persons"], feedback: "Standard SELECT syntax: SELECT column FROM table." },
        { q: "With SQL, how do you select all the columns from a table named 'Persons'?", a: "SELECT * FROM Persons", options: ["SELECT * FROM Persons", "SELECT ALL FROM Persons", "SELECT [all] FROM Persons", "SELECT %.Persons"], feedback: "The asterisk (*) acts as a wildcard for all columns." },
        { q: "With SQL, how do you select all the records from a table named 'Persons' where the value of the column 'FirstName' is 'Peter'?", a: "SELECT * FROM Persons WHERE FirstName='Peter'", options: ["SELECT * FROM Persons WHERE FirstName='Peter'", "SELECT [all] FROM Persons WHERE FirstName LIKE 'Peter'", "SELECT * FROM Persons WHERE FirstName<>'Peter'", "SELECT * FROM Persons WHERE FirstName='Peter'"], feedback: "The WHERE clause filters records." },
        { q: "Which SQL keyword is used to sort the result-set?", a: "ORDER BY", options: ["ORDER BY", "SORT BY", "ORGANIZE BY", "GROUP BY"], feedback: "ORDER BY is used for sorting. GROUP BY is for aggregating." },
        { q: "What is the most common type of join?", a: "INNER JOIN", options: ["INNER JOIN", "JOINED", "INSIDE JOIN", "CONNECTED"], feedback: "INNER JOIN returns records that have matching values in both tables." }
    ],



};

let currentQuestions = [];
let currentQuestionIndex = 0;
let score = 0;

function startQuiz() {
    const topic = document.getElementById('quizTopic').value;
    currentQuestions = questions[topic] || questions.python;
    currentQuestionIndex = 0;
    score = 0;

    document.getElementById('quizSetup').style.display = 'none';
    document.getElementById('quizAppContainer').style.display = 'block';

    showQuestion();
}

function showQuestion() {
    const qData = currentQuestions[currentQuestionIndex];
    document.getElementById('questionText').textContent = qData.q;
    document.getElementById('quizProgress').textContent = `Question ${currentQuestionIndex + 1} of ${currentQuestions.length}`;

    const optionsContainer = document.getElementById('optionsContainer');
    optionsContainer.innerHTML = '';

    qData.options.forEach(option => {
        const div = document.createElement('div');
        div.className = 'quiz-option';
        div.textContent = option;
        div.onclick = () => selectOption(div, option);
        optionsContainer.appendChild(div);
    });

    document.getElementById('aiFeedback').style.display = 'none';
    document.getElementById('nextBtn').style.display = 'none';
}

function selectOption(element, selected) {
    const qData = currentQuestions[currentQuestionIndex];
    const options = document.querySelectorAll('.quiz-option');
    options.forEach(opt => opt.onclick = null); // Disable further clicks

    const feedbackEl = document.getElementById('aiFeedback');
    const feedbackMsg = document.getElementById('feedbackMessage');

    feedbackEl.style.display = 'block';

    if (selected === qData.a) {
        element.classList.add('correct');
        score++;
        feedbackEl.className = 'feedback-card feedback-correct';
        feedbackMsg.innerHTML = `<strong>Correct!</strong> <br>${qData.feedback}`;
    } else {
        element.classList.add('wrong');
        // Also highlight the correct answer
        options.forEach(opt => {
            if (opt.textContent === qData.a) {
                opt.classList.add('correct');
            }
        });
        feedbackEl.className = 'feedback-card feedback-wrong';
        feedbackMsg.innerHTML = `<strong>iSpy AI Insight:</strong> Not quite. The correct answer is <strong>${qData.a}</strong>. <br>${qData.feedback}`;
    }

    document.getElementById('quizScore').textContent = `Score: ${score}`;
    document.getElementById('nextBtn').style.display = 'block';
}

function handleNext() {
    currentQuestionIndex++;
    if (currentQuestionIndex < currentQuestions.length) {
        showQuestion();
    } else {
        showResult();
    }
}

function showResult() {
    document.getElementById('quizAppContainer').style.display = 'none';
    document.getElementById('quizResult').style.display = 'block';

    const percentage = Math.round((score / currentQuestions.length) * 100);
    const finalScoreText = document.getElementById('finalScoreText');
    finalScoreText.innerHTML = `
        <div style="font-size: 3.5rem; font-weight: 800; color: var(--primary); margin-bottom: 0.5rem; text-shadow: 0 0 20px var(--primary-glow);">${score}/${currentQuestions.length}</div>
        <div style="font-size: 1.25rem; color: var(--text-muted); margin-bottom: 2rem; letter-spacing: 1px; text-transform: uppercase;">Total Score • ${percentage}% Accuracy</div>
    `;
}
