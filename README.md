# AI-Powered Resume & Job Description Matcher

## Overview

This project is a web application that evaluates how well a candidate’s resume matches a job description using AI.

The system analyzes the resume content and compares it with the job requirements to produce:

* **Match Score (0–100)**
* **Explanation of the match**
* **Suggestions to improve the resume**

The application also stores results in a database and displays **rankings of multiple resumes based on their match score**.

This project was developed as part of a technical assignment to demonstrate practical AI integration in a backend application.

---

# System Architecture

The project follows a **modular layered architecture** to maintain separation of concerns.

```
resume-jd-matcher
│
├── public
│   └── index.php
│
├── src
│   ├── Controller
│   │   └── ResumeController.php
│   │
│   ├── Service
│   │   ├── AIService.php
│   │   ├── ResumeParser.php
│   │   └── ScoreRepository.php
│   │
│   └── Utils
│       └── ErrorHandler.php
│
├── config
│   └── config.php
│
├── database
│   └── database.sqlite
│
├── .env
├── .gitignore
├── composer.json
└── README.md
```

### Layer Responsibilities

**Controller Layer**

Handles incoming requests, validates user inputs, and coordinates services.

**Service Layer**

Contains business logic including:

* AI communication
* Resume text extraction
* Database operations

**Utility Layer**

Provides centralized utilities such as error handling.

**Configuration Layer**

Stores application configuration settings.

---

# How the System Works

1. User uploads a **resume (TXT or PDF)**.
2. User provides a **job description**.
3. The system extracts text from the resume.
4. Validation checks are performed.
5. The resume and job description are sent to the AI model.
6. The AI returns:

   * Match Score
   * Explanation
   * Suggestions
7. The score is stored in the database.
8. Resumes are ranked based on their match score.

---

# AI Model Usage

The application uses the **OpenAI GPT model** to evaluate how well a resume matches the job description.

The AI is prompted to return:

* Match score between **0–100**
* Explanation of the evaluation
* Suggestions to improve the resume

A **regex-based extraction method** is used to reliably extract the score from the AI response.

---

# Features Implemented

## Core Features

- Resume upload (TXT and PDF supported)
- Job description input
- AI-generated match score
- AI explanation of match quality
- Suggestions to improve the resume

---

# Bonus Features

### Resume Improvement Suggestions

The AI provides recommendations to improve the resume for the given job description.

### Candidate Ranking

All evaluated resumes are stored in a database and displayed in **ranked order based on match score**.

---

# Validation & Reliability Improvements

Several safeguards were implemented to make the system more reliable.

---

## Resume File Validation

The system ensures:

* Only **TXT or PDF files** are accepted
* File upload errors are handled
* File size limits are enforced

---

## Resume Content Validation

To prevent uploading unrelated documents, the system checks for typical resume keywords such as:

* Experience
* Skills
* Education
* Projects
* Developer / Engineer

If these keywords are missing, the upload is rejected.

---

## Duplicate Resume Detection

Each uploaded resume is hashed using **SHA256**.

```
$fileHash = hash_file("sha256", $file["tmp_name"]);
```

If the same resume is uploaded again, the system prevents duplicate evaluation.

---

## Resume Text Length Limitation

Large resumes may cause excessive AI request sizes or token limits.

To prevent this, resume text is limited to **8000 characters** before sending it to the AI model.

---

## AI Request Timeout Protection

To prevent the application from hanging due to slow external requests, timeouts were added.

```
CURLOPT_TIMEOUT => 30
CURLOPT_CONNECTTIMEOUT => 10
```

---

## Improved Score Extraction

The system extracts the match score from AI responses using a flexible regex pattern:

```
preg_match('/match\s*score[^0-9]*([0-9]{1,3})/i', $result, $matches);
```

This supports multiple formats such as:

* Match Score: 80
* Match Score - 80
* **Match Score:** 80
* Match Score 80

---

## Form Resubmission Protection

The system uses the **Post-Redirect-Get (PRG) pattern** to prevent duplicate submissions when users refresh the page.

---

# Database

SQLite is used for storing evaluation results.

### Table Structure

```
resume_scores
---------------------------
id
candidate_name
score
explanation
file_hash
created_at
```

Scores are ordered to generate a **ranking table of candidates**.

---

# Environment Configuration

Sensitive values such as the OpenAI API key are stored using environment variables.

### Create a `.env` file

Create a `.env` file in the project root.

```
.env
```

Add your OpenAI API key:

```
OPENAI_API_KEY=your_openai_api_key_here
```

Example:

```
OPENAI_API_KEY=sk-xxxxxxxxxxxxxxxxxxxxxxxx
```

The project uses **vlucas/phpdotenv** to load environment variables securely.

The `.env` file is included in `.gitignore` to prevent exposing API keys.

---

# Installation & Running the Project

### 1. Clone the repository

```
git clone https://github.com/prjktagore/resume-jd-matcher.git
```

### 2. Navigate to the project

```
cd resume-jd-matcher
```

### 3. Install dependencies

```
composer install
```

### 4. Create `.env` file

Add your OpenAI API key as explained above.

### 5. Run the application

```
php -S localhost:8000 -t public
```

Open:

```
http://localhost:8000
```

---

# Future Improvements

Possible enhancements include:

* Semantic similarity using embeddings
* Better UI for candidate ranking
* Resume structure extraction
* Support for multiple job descriptions
* More detailed scoring breakdown

---

# Summary

This project demonstrates:

* Practical **AI integration into a backend application**
* Clean **modular architecture**
* Strong **input validation**
* Database persistence
* Resume ranking
* Handling of real-world edge cases

The goal was to build a **functional AI-powered prototype with reliable backend practices**.
