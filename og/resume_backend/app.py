from flask import Flask, request, jsonify
from flask_cors import CORS
import os
import PyPDF2
import docx2txt
import json
# import openai  # Uncomment if using OpenAI

app = Flask(__name__)
CORS(app) # Enable CORS for all routes

UPLOAD_FOLDER = 'uploads'
os.makedirs(UPLOAD_FOLDER, exist_ok=True)
app.config['UPLOAD_FOLDER'] = UPLOAD_FOLDER

# Placeholder for real AI processing
# In a real production app, you would use NLP libraries (spacy, nltk) or LLM APIs (OpenAI, Gemini)

import re

# ... existing code ...

@app.route('/api/upload-resume', methods=['POST'])
def upload_resume():
    if 'file' not in request.files:
        return jsonify({'error': 'No file part'}), 400
    
    file = request.files['file']
    if file.filename == '':
        return jsonify({'error': 'No selected file'}), 400

    if file:
        filename = file.filename
        filepath = os.path.join(app.config['UPLOAD_FOLDER'], filename)
        file.save(filepath)
        
        # Extract Text
        text = ""
        try:
            if filename.endswith('.pdf'):
                with open(filepath, 'rb') as f:
                    pdf_reader = PyPDF2.PdfReader(f)
                    for page in pdf_reader.pages:
                        text += page.extract_text()
            elif filename.endswith('.docx'):
                text = docx2txt.process(filepath)
        except Exception as e:
            return jsonify({'error': f'Error reading file: {str(e)}'}), 500

        # Analyze Text (Mock AI logic for now)
        # Identify Skills
        skills_db = ['Python', 'Java', 'JavaScript', 'React', 'SQL', 'HTML', 'CSS', 'Machine Learning', 'Data Analysis', 'C++', 'Node.js']
        detected_skills = [skill for skill in skills_db if skill.lower() in text.lower()]
        
        # Extract Sections (Simple Regex)
        # 1. Education
        education = []
        edu_match = re.search(r'(Education|Academic Background)(.*?)(Projects|Experience|Skills|$)', text, re.IGNORECASE | re.DOTALL)
        if edu_match:
            edu_text = edu_match.group(2).strip()[:200] # Limit length
            education.append({'degree': 'Detected Education', 'text': edu_text})
            
        # 2. Projects
        projects = []
        proj_match = re.search(r'(Projects|Key Projects)(.*?)(Experience|Skills|Education|$)', text, re.IGNORECASE | re.DOTALL)
        if proj_match:
            proj_text = proj_match.group(2).strip()[:200]
            projects.append({'title': 'Detected Project Section', 'desc': proj_text})

        # Determine experience (simple heuristic)
        experience_level = "Fresher"
        if "senior" in text.lower() or "lead" in text.lower() or "years of experience" in text.lower():
            experience_level = "Experienced"

        analysis_result = {
            'filename': filename,
            'detected_skills': detected_skills,
            'education': education,
            'projects': projects,
            'experience_level': experience_level,
            'score': 85 if len(detected_skills) > 3 else 60,
            'text_length': len(text),
            'topics': [ # Generating default topics
                {'type': 'Technical', 'title': f'{detected_skills[0]} Basics'} if detected_skills else {'type': 'Technical', 'title': 'General Programming'},
                {'type': 'HR', 'title': 'Behavioral Questions'},
            ]
        }

        return jsonify({'status': 'success', 'data': analysis_result})

@app.route('/api/generate-questions', methods=['POST'])
def generate_questions():
    data = request.json
    skills = data.get('skills', [])
    has_projects = data.get('has_projects', False)
    
    # Enhanced Question Bank
    question_bank = {
        'Technical': {
            'python': [
                "What are the key differences between a list and a tuple in Python?",
                "Explain the concept of decorators in Python with an example.",
                "How does memory management work in Python?",
                "What is the difference between 'is' and '=='?",
                "Explain list comprehensions and their benefits."
            ],
            'javascript': [
                "Explain the concept of Hoisting in JavaScript.",
                "What is the difference between specific 'let', 'const', and 'var'?",
                "Explain the Event Loop in simple terms.",
                "What are Promises and how are they different from callbacks?",
                "Explain the difference between '==' and '==='"
            ],
            'sql': [
                "What is the difference between INNER JOIN and LEFT JOIN?",
                "Explain the ACID properties in databases.",
                "What is normalization and why is it used?",
                "Difference between WHERE and HAVING clause."
            ],
            'react': [
                "What is the Virtual DOM and how does it work?",
                "Explain the lifecycle methods of a React component.",
                "What are React Hooks? Name a few common ones.",
                "Difference between State and Props."
            ],
            'java': [
                "Explain the OOP concepts (Inheritance, Encapsulation, Polymorphism, Abstraction).",
                "Difference between JDK, JRE, and JVM.",
                "What is the difference between an Interface and an Abstract Class?",
                "Explain the 'final' keyword in Java."
            ]
        },
        'HR': [
            "Tell me about yourself.",
            "What are your greatest strengths and weaknesses?",
            "Why do you want to work in this field?",
            "Where do you see yourself in 5 years?",
            "Describe a challenging situation you faced and how you handled it."
        ],
        'Projects': [
            "Tell me about the most challenging project you've worked on.",
            "What was your specific role in your final year project?",
            "If you could redo one of your projects, what would you change?",
            "How did you handle technical disagreements within your project team?"
        ]
    }
    
    selected_questions = []
    
    # 1. Technical Questions (Max 3)
    import random
    tech_count = 0
    for skill in skills:
        skill_key = skill.lower()
        if skill_key in question_bank['Technical'] and tech_count < 3:
            q = random.choice(question_bank['Technical'][skill_key])
            selected_questions.append(f"[Technical - {skill}] {q}")
            tech_count += 1
            
    # Fallback if no specific skill match
    if tech_count == 0:
         selected_questions.append("[Technical] What is your favorite programming language and why?")

    # 2. Project Question (1)
    if has_projects:
        q = random.choice(question_bank['Projects'])
        selected_questions.append(f"[Project] {q}")
    else:
        # Ask about a hypothetical project if none listed
        selected_questions.append("[Project] Describe a project you would like to build in the future.")

    # 3. HR Questions (Max 2)
    hr_questions = random.sample(question_bank['HR'], 2)
    for q in hr_questions:
        selected_questions.append(f"[HR] {q}")
        
    return jsonify({'questions': selected_questions})

@app.route('/api/interview-chat', methods=['POST'])
def interview_chat():
    data = request.json
    user_answer = data.get('answer')
    history = data.get('history', [])
    
    # Here you would call an LLM to evaluate the answer and generate the next response
    # response = openai.ChatCompletion.create(...)
    
    # Mock response
    bot_response = "Thank you for that answer. That shows good understanding. Let's move to the next topic."
    
    return jsonify({'response': bot_response})

if __name__ == '__main__':
    app.run(debug=True, port=5000)
