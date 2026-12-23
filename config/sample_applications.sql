-- Test data only: run AFTER posting at least one internship
USE internconnect;
INSERT INTO applications (internship_id, student_name, student_email)
SELECT id, 'Test Student', 'student@example.com' FROM internships;
