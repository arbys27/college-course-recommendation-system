-- ============================================================
-- College Course Recommendation System
-- Database Setup Script
-- ============================================================
-- This system uses IF-ELSE statements as a simple AI decision-making
-- process. It evaluates the student's interests, hobbies, skills,
-- personality, and career goals to recommend a suitable college course.
-- The recommendation is based on predefined decision rules rather than
-- machine learning or external AI services.
-- ============================================================

CREATE DATABASE IF NOT EXISTS college_course_recommendation_system;
USE college_course_recommendation_system;

CREATE TABLE IF NOT EXISTS student_assessments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    age INT NOT NULL,
    favorite_subject VARCHAR(50) NOT NULL,
    hobby VARCHAR(50) NOT NULL,
    strongest_skill VARCHAR(50) NOT NULL,
    personality_type VARCHAR(20) NOT NULL,
    work_preference VARCHAR(50) NOT NULL,
    future_goal VARCHAR(50) NOT NULL,
    technology_interest INT NOT NULL,
    mathematics_level INT NOT NULL,
    creativity_level INT NOT NULL,
    leadership_level INT NOT NULL,
    recommended_course VARCHAR(100) NOT NULL,
    recommendation_reason TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
