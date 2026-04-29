-- Update Foreign Keys to ON DELETE CASCADE for seamless Trigger Demonstration
USE college_trigger_db;

-- mentor_allocation
ALTER TABLE mentor_allocation DROP FOREIGN KEY mentor_allocation_ibfk_1;
ALTER TABLE mentor_allocation ADD CONSTRAINT mentor_allocation_ibfk_1 FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE;

-- attendance
ALTER TABLE attendance DROP FOREIGN KEY attendance_ibfk_1;
ALTER TABLE attendance ADD CONSTRAINT attendance_ibfk_1 FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE;

-- attendance_status
ALTER TABLE attendance_status DROP FOREIGN KEY attendance_status_ibfk_1;
ALTER TABLE attendance_status ADD CONSTRAINT attendance_status_ibfk_1 FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE;

-- fees
ALTER TABLE fees DROP FOREIGN KEY fees_ibfk_1;
ALTER TABLE fees ADD CONSTRAINT fees_ibfk_1 FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE;

-- marks
ALTER TABLE marks DROP FOREIGN KEY marks_ibfk_1;
ALTER TABLE marks ADD CONSTRAINT marks_ibfk_1 FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE;

-- users (if exists)
ALTER TABLE users DROP FOREIGN KEY users_ibfk_1;
ALTER TABLE users ADD CONSTRAINT users_ibfk_1 FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE;

-- book_issue (if exists)
ALTER TABLE book_issue DROP FOREIGN KEY book_issue_ibfk_1;
ALTER TABLE book_issue ADD CONSTRAINT book_issue_ibfk_1 FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE;

-- exam_results (if exists)
ALTER TABLE exam_results DROP FOREIGN KEY exam_results_ibfk_1;
ALTER TABLE exam_results ADD CONSTRAINT exam_results_ibfk_1 FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE;

-- hostel_allocation (if exists)
ALTER TABLE hostel_allocation DROP FOREIGN KEY hostel_allocation_ibfk_1;
ALTER TABLE hostel_allocation ADD CONSTRAINT hostel_allocation_ibfk_1 FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE;
