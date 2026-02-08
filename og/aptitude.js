const questions = {
    logical: [
        { q: "Look at this series: 2, 1, (1/2), (1/4), ... What number should come next?", a: "(1/8)", options: ["(1/3)", "(1/8)", "(2/8)", "(1/16)"], feedback: "Each number is half the previous number." },
        { q: "SCD, TEF, UGH, ____, WKL. Which code should fill the blank?", a: "VIJ", options: ["CMN", "UJI", "VIJ", "IJT"], feedback: "First letter: S, T, U, V, W. Second letter: C, E, G, I, K (+2). Third letter: D, F, H, J, L (+2)." },
        { q: "Which word does NOT belong with the others?", a: "Book", options: ["Index", "Glossary", "Chapter", "Book"], feedback: "Index, Glossary, and Chapter are parts of a book. Book is the whole." },
        { q: "Safe is to Secure as Protect is to:", a: "Guard", options: ["Lock", "Guard", "Sure", "Conserve"], feedback: "Safe and Secure are synonyms. Protect and Guard are synonyms." },
        { q: "If A = 1, B = 2, C = 3, etc., what is the value of DATA?", a: "26", options: ["26", "24", "28", "30"], feedback: "D=4, A=1, T=20, A=1. 4+1+20+1 = 26." },
        { q: "Statement: All roses are flowers. Some flowers are red. Conclusion: Some roses are red.", a: "Uncertain", options: ["True", "False", "Uncertain", "None of these"], feedback: "All we know is some flowers are red, not necessarily roses." },
        { q: "A man points to a woman and says, 'Her mother is the only daughter of my mother.' How is the woman related to the man?", a: "Niece", options: ["Sister", "Daughter", "Niece", "Mother"], feedback: "The only daughter of the man's mother is the man's sister. So the woman is his sister's daughter." },
        { q: "Which number replaces the question mark? 4, 8, 16, 32, ?", a: "64", options: ["48", "64", "40", "80"], feedback: "The numbers double each time." },
        { q: "Pen is to Write as Knife is to:", a: "Cut", options: ["Sharp", "Cut", "Vegetables", "Steel"], feedback: "Pen is a tool to write. Knife is a tool to cut." },
        { q: "Find the odd one out: 3, 5, 7, 9, 11, 13", a: "9", options: ["3", "11", "9", "13"], feedback: "All others are prime numbers. 9 is divisible by 3." }
    ],
    quantitative: [
        { q: "A train 240 m long passes a pole in 24 seconds. How long will it take to pass a platform 650 m long?", a: "89 sec", options: ["89 sec", "100 sec", "114 sec", "150 sec"], feedback: "Speed = 240/24 = 10 m/s. Time to cross platform = (240 + 650) / 10 = 89 sec." },
        { q: "The average of first 50 natural numbers is:", a: "25.5", options: ["25.30", "25.5", "25.0", "12.25"], feedback: "Sum = (n(n+1))/2 = (50*51)/2 = 1275. Average = 1275/50 = 25.5." },
        { q: "A shopkeeper sold an article for $2500. If the cost price was $2000, find the profit percentage.", a: "25%", options: ["20%", "25%", "30%", "15%"], feedback: "Profit = 2500 - 2000 = 500. Profit % = (500/2000) * 100 = 25%." },
        { q: "If 20% of a number is 120, then 120% of that number will be:", a: "720", options: ["20", "120", "480", "720"], feedback: "Let number be x. 0.2x = 120 => x = 600. 1.2 * 600 = 720." },
        { q: "Two numbers are in the ratio 3:5. If 9 is subtracted from each, the new numbers are in the ratio 12:23. The smaller number is:", a: "33", options: ["27", "33", "49", "55"], feedback: "Let numbers be 3x and 5x. (3x-9)/(5x-9) = 12/23. 69x - 207 = 60x - 108. 9x = 99. x = 11. Smaller number = 3 * 11 = 33." },
        { q: "A can do a work in 15 days and B in 20 days. If they work on it together for 4 days, then the fraction of the work that is left is:", a: "8/15", options: ["1/4", "1/10", "7/15", "8/15"], feedback: "A's 1-day work = 1/15, B's 1-day work = 1/20. (A+B)'s 1-day work = 1/15 + 1/20 = 7/60. 4 days work = 4 * 7/60 = 7/15. Left = 1 - 7/15 = 8/15." },
        { q: "The sum of ages of 5 children born at the intervals of 3 years each is 50 years. What is the age of the youngest child?", a: "4 years", options: ["4 years", "8 years", "10 years", "None of these"], feedback: "x + (x+3) + (x+6) + (x+9) + (x+12) = 50. 5x + 30 = 50. 5x = 20. x = 4." },
        { q: "Find the simple interest on $5200 for 2 years at 6% per annum.", a: "$624", options: ["$450", "$524", "$600", "$624"], feedback: "SI = (P * R * T) / 100 = (5200 * 6 * 2) / 100 = 624." },
        { q: "Which of the following is a prime number?", a: "97", options: ["33", "81", "93", "97"], feedback: "33=3*11, 81=9*9, 93=3*31. 97 is only divisible by 1 and 97." },
        { q: "112 * 5^4 = ?", a: "70000", options: ["67000", "70000", "76500", "77200"], feedback: "112 * 625 = 70000." }
    ],
    verbal: [
        { q: "Choose the word most similar in meaning to: ABANDON", a: "Forsake", options: ["Keep", "Forsake", "Adopt", "Retain"], feedback: "Abandon and Forsake both mean to leave or give up completely." },
        { q: "Choose the word most opposite in meaning to: ENORMOUS", a: "Tiny", options: ["Soft", "Average", "Tiny", "Weak"], feedback: "Enormous means very large. Tiny is the opposite." },
        { q: "Fill in the blank: The boys ____ playing in the garden since morning.", a: "have been", options: ["are", "were", "have been", "had"], feedback: "'Since morning' indicates a duration from the past to the present, requiring present perfect continuous." },
        { q: "Find the correctly spelt word:", a: "Vacuum", options: ["Vacum", "Vacuum", "Vacuume", "Vaccuum"], feedback: "Vacuum is spelt with two 'u's and one 'c'." },
        { q: "Identify the part of speech for the underlined word: 'She sings beautifully.'", a: "Adverb", options: ["Adjective", "Adverb", "Noun", "Verb"], feedback: "Beautifully describes how she sings (the verb)." },
        { q: "Replace the phrase: To 'kick the bucket' means:", a: "To die", options: ["To be angry", "To die", "To play hard", "To be rich"], feedback: "Kick the bucket is an idiom for dying." },
        { q: "Choose the correct article: 'He is ____ honorable man.'", a: "an", options: ["a", "an", "the", "no article"], feedback: "Honorable starts with a vowel sound (h is silent)." },
        { q: "Give one word for: A person who eats no meat.", a: "Vegetarian", options: ["Cannibal", "Herbivore", "Vegetarian", "Omnivore"], feedback: "A vegetarian is a person who doesn't eat meat." },
        { q: "Change the sentence to passive voice: 'The waiter filled the glass.'", a: "The glass was filled by the waiter.", options: ["The glass is filled by waiter", "The glass was filled by the waiter", "The glass being filled", "The waiter has filled the glass"], feedback: "The object 'glass' becomes the subject, use 'was' (past tense) + past participle 'filled'." },
        { q: "Select the correct synonym for: TRANSIENT", a: "Temporary", options: ["Permanent", "Temporary", "Static", "Durable"], feedback: "Transient means lasting only for a short time." }
    ]
};

let currentQuestions = [];
let currentQuestionIndex = 0;
let score = 0;

function startQuiz() {
    const topic = document.getElementById('quizTopic').value;
    currentQuestions = questions[topic] || questions.logical;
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
        feedbackMsg.innerHTML = `<strong>Incorrect.</strong> The correct answer is <strong>${qData.a}</strong>. <br>${qData.feedback}`;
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
