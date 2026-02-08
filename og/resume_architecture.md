# Resume Analyzer & Interview Coach - System Architecture

## 1. System Overview
The Resume Analyzer is a modular component of the Openly platform designed to assist students in interview preparation. It uses a **Client-Server architecture**.

### Tech Stack
- **Frontend**: HTML5, Vanilla CSS3 (Glassmorphism), JavaScript (ES6+)
- **Backend API**: Python (Flask)
- **Data Processing**: PyPDF2 (PDF Parsing), docx2txt (Word Parsing)
- **AI/ML Layer**: 
    - *Current*: Rule-based keyword matching & heuristic scoring.
    - *Future Upgrade*: OpenAI GPT-4 or Gemini API for deep semantic analysis.

## 2. Directory Structure
```
/og
├── resume_analyzer.html    # Main User Interface
├── resume_analyzer.js      # Frontend Logic (State management, Drag-n-drop, Chat)
├── style.css              # Shared Design System
├── resume_backend/        # Python Backend
│   ├── app.py             # Flask API Endpoints
│   ├── requirements.txt   # Python Dependencies
│   └── uploads/           # Secure storage for resume files
```

## 3. Database Schema (Conceptual)
For a production deployment using **SQLite** or **MySQL**:

### Table: `users`
| Column | Type | Description |
|--------|------|-------------|
| id | INT | Primary Key |
| username | VARCHAR | User's login name |
| email | VARCHAR | Contact email |

### Table: `resumes`
| Column | Type | Description |
|--------|------|-------------|
| id | INT | Primary Key |
| user_id | INT | Foreign Key -> users.id |
| file_path | VARCHAR | Storage path of the document |
| upload_date | TIMESTAMP | Date of upload |
| parsed_text | TEXT | Full extracted text content |

### Table: `analysis_results`
| Column | Type | Description |
|--------|------|-------------|
| id | INT | Primary Key |
| resume_id | INT | Foreign Key -> resumes.id |
| skills | JSON | List of detected skills (e.g., ["Python", "SQL"]) |
| score | INT | Calculated match score (0-100) |
| experience_level | ENUM | 'Fresher', 'Junior', 'Senior' |

### Table: `interview_sessions`
| Column | Type | Description |
|--------|------|-------------|
| id | INT | Primary Key |
| user_id | INT | Foreign Key -> users.id |
| result_id | INT | Foreign Key -> analysis_results.id |
| transcript | JSON | Full chat history of the mock interview |
| feedback | TEXT | Final AI feedback provided to student |

## 4. API Endpoints

### 1. Upload Resume
- **Endpoint**: `POST /api/upload-resume`
- **Body**: `Multipart/form-data` (file)
- **Response**: `{ status: "success", data: { skills: [...], score: 85 } }`

### 2. Generate Questions
- **Endpoint**: `POST /api/generate-questions`
- **Body**: `{ skills: ["Python", "React"] }`
- **Response**: `{ questions: ["What is a decorator?", "Explain React Hooks."] }`

### 3. Interview Chat
- **Endpoint**: `POST /api/interview-chat`
- **Body**: `{ answer: "I used Flask...", history: [...] }`
- **Response**: `{ response: "That's correct. How do you handle routing?" }`

## 5. Security & Privacy
- Resumes are stored in a non-public directory.
- Input sanitization on the backend to prevent command injection via file upload names.
- CORS policies enabled to allow frontend communication.
