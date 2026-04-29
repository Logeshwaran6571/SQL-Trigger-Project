-- SQL Triggers Implementation for College Management System

-- Set Database
USE college_trigger_db;

-- ===================================================================================
-- TASK 1: Auto Update Attendance Shortage
-- Scenario: Mark "Shortage" if attendance < 75%, else "Normal"
-- Trigger: AFTER UPDATE on attendance
-- ===================================================================================
DROP TRIGGER IF EXISTS trg_attendance_validate_insert;
DELIMITER //
CREATE TRIGGER trg_attendance_validate_insert
BEFORE INSERT ON attendance
FOR EACH ROW
BEGIN
    IF NEW.percentage < 0 OR NEW.percentage > 100 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Attendance percentage must be between 0 and 100';
    END IF;
END //
DELIMITER ;

DROP TRIGGER IF EXISTS trg_attendance_status_insert;
DELIMITER //
CREATE TRIGGER trg_attendance_status_insert
AFTER INSERT ON attendance
FOR EACH ROW
BEGIN
    INSERT INTO attendance_status (student_id, status)
    VALUES (NEW.student_id, IF(NEW.percentage < 75, 'Shortage', 'Normal'))
    ON DUPLICATE KEY UPDATE status = IF(NEW.percentage < 75, 'Shortage', 'Normal');
END //
DELIMITER ;

DROP TRIGGER IF EXISTS trg_attendance_validate_update;
DELIMITER //
CREATE TRIGGER trg_attendance_validate_update
BEFORE UPDATE ON attendance
FOR EACH ROW
BEGIN
    IF NEW.percentage < 0 OR NEW.percentage > 100 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Attendance percentage must be between 0 and 100';
    END IF;
END //
DELIMITER ;

DROP TRIGGER IF EXISTS trg_attendance_status_update;
DELIMITER //
CREATE TRIGGER trg_attendance_status_update
AFTER UPDATE ON attendance
FOR EACH ROW
BEGIN
    INSERT INTO attendance_status (student_id, status)
    VALUES (NEW.student_id, IF(NEW.percentage < 75, 'Shortage', 'Normal'))
    ON DUPLICATE KEY UPDATE status = IF(NEW.percentage < 75, 'Shortage', 'Normal');
END //
DELIMITER ;

-- ===================================================================================
-- TASK 2: Auto Fee Due Alert
-- Scenario: due_amount > 20000 -> "High Risk", else "Normal"
-- ===================================================================================
-- Ensure column exists
-- ALTER TABLE fees ADD COLUMN risk_status ENUM('Normal', 'High Risk') DEFAULT 'Normal';

DROP TRIGGER IF EXISTS trg_fees_risk_insert;
DELIMITER //
CREATE TRIGGER trg_fees_risk_insert
BEFORE INSERT ON fees
FOR EACH ROW
BEGIN
    IF NEW.due_amount < 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Fee amount cannot be negative';
    END IF;
    SET NEW.risk_status = IF(NEW.due_amount > 20000, 'High Risk', 'Normal');
END //
DELIMITER ;

DROP TRIGGER IF EXISTS trg_fees_risk_update;
DELIMITER //
CREATE TRIGGER trg_fees_risk_update
BEFORE UPDATE ON fees
FOR EACH ROW
BEGIN
    IF NEW.due_amount < 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Fee amount cannot be negative';
    END IF;
    SET NEW.risk_status = IF(NEW.due_amount > 20000, 'High Risk', 'Normal');
END //
DELIMITER ;

-- ===================================================================================
-- TASK 3: Prevent Invalid Marks Entry
-- Scenario: Marks should not exceed 100
-- ===================================================================================
DROP TRIGGER IF EXISTS trg_marks_prevent_invalid_insert;
DELIMITER //
CREATE TRIGGER trg_marks_prevent_invalid_insert
BEFORE INSERT ON marks
FOR EACH ROW
BEGIN
    IF NEW.marks > 100 OR NEW.marks < 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Marks must be between 0 and 100';
    END IF;
    SET NEW.risk_status = IF(NEW.marks < 40, 'High Risk', 'Normal');
END //
DELIMITER ;

DROP TRIGGER IF EXISTS trg_marks_prevent_invalid_update;
DELIMITER //
CREATE TRIGGER trg_marks_prevent_invalid_update
BEFORE UPDATE ON marks
FOR EACH ROW
BEGIN
    IF NEW.marks > 100 OR NEW.marks < 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Marks must be between 0 and 100';
    END IF;
    SET NEW.risk_status = IF(NEW.marks < 40, 'High Risk', 'Normal');
END //
DELIMITER ;


-- ===================================================================================
-- TASK 4: Audit Log for Student Updates
-- Scenario: Store old values in audit table
-- ===================================================================================
DROP TRIGGER IF EXISTS trg_student_audit;
DELIMITER //
CREATE TRIGGER trg_student_audit
AFTER UPDATE ON students
FOR EACH ROW
BEGIN
    INSERT INTO student_audit (student_id, old_name, old_email, new_name, new_email, updated_at)
    VALUES (OLD.id, OLD.name, OLD.email, NEW.name, NEW.email, NOW());
END //
DELIMITER ;

-- ===================================================================================
-- TASK 5: Auto Create Mentor Assignment
-- Scenario: Automatically assign mentor_id = 1 for new students
-- ===================================================================================
DROP TRIGGER IF EXISTS trg_student_mentor_assignment;
DELIMITER //
CREATE TRIGGER trg_student_mentor_assignment
AFTER INSERT ON students
FOR EACH ROW
BEGIN
    DECLARE selected_mentor_id INT;
    
    -- Select the mentor among 1, 2, 3, 4 who has the least number of assigned students
    SELECT mentor_list.mid INTO selected_mentor_id
    FROM (
        SELECT 1 AS mid UNION SELECT 2 UNION SELECT 3 UNION SELECT 4
    ) AS mentor_list
    LEFT JOIN mentor_allocation ma ON ma.mentor_id = mentor_list.mid
    GROUP BY mentor_list.mid
    ORDER BY COUNT(ma.student_id) ASC, mentor_list.mid ASC
    LIMIT 1;

    INSERT INTO mentor_allocation (student_id, mentor_id)
    VALUES (NEW.id, selected_mentor_id);
END //
DELIMITER ;

-- ===================================================================================
-- TASK 6: Prevent Student Deletion if Fees Pending
-- Scenario: Do not allow deletion if due_amount > 0
-- ===================================================================================
DROP TRIGGER IF EXISTS trg_student_prevent_delete;
DELIMITER //
CREATE TRIGGER trg_student_prevent_delete
BEFORE DELETE ON students
FOR EACH ROW
BEGIN
    DECLARE total_pending DECIMAL(10,2);
    -- Check the SUM of all due amounts for this student
    SELECT SUM(due_amount) INTO total_pending FROM fees WHERE student_id = OLD.id;
    
    IF total_pending > 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Cannot delete student with pending fees';
    END IF;
END //
DELIMITER ;

-- ===================================================================================
-- TASK 7: Auto Update CGPA After Marks Entry
-- Scenario: Recalculate avg marks and update CGPA in students table
-- ===================================================================================
DROP TRIGGER IF EXISTS trg_student_cgpa_update;
DELIMITER //
CREATE TRIGGER trg_student_cgpa_update
AFTER INSERT ON marks
FOR EACH ROW
BEGIN
    DECLARE avg_marks DECIMAL(5,2);
    SELECT AVG(marks) INTO avg_marks FROM marks WHERE student_id = NEW.student_id;
    UPDATE students SET cgpa = avg_marks WHERE id = NEW.student_id;
END //
DELIMITER ;
