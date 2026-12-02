USE school_bus_attendance;

-- 1. Insert Users (All passwords are: password123)
-- The hash is generated using PHP's password_hash('password123', PASSWORD_DEFAULT)
INSERT INTO users (username, email, password_hash, role) VALUES
('System Admin', 'admin@school.rw', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHe1HlCS4bZJ18JuywdB6.jCq0G1T.w2m.', 'admin'),
('John Driver', 'driver@school.rw', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHe1HlCS4bZJ18JuywdB6.jCq0G1T.w2m.', 'driver'),
('Mary Parent', 'parent@school.rw', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHe1HlCS4bZJ18JuywdB6.jCq0G1T.w2m.', 'parent');

-- 2. Insert Buses
INSERT INTO buses (plate_no, capacity, driver_user_id) VALUES
('RAB 123 A', 30, 2),
('RAC 456 B', 25, NULL);

-- 3. Insert Students (Linked to Mary Parent)
INSERT INTO students (reg_number, full_name, parent_phone, parent_user_id) VALUES
('STU-001', 'Alice Smith', '0788111222', 3),
('STU-002', 'Bob Smith', '0788111222', 3);

-- 4. Insert Attendance Logs (Sample data)
INSERT INTO attendance_logs (bus_id, student_id, boarded_at, alighted_at, date) VALUES
(1, 1, '2026-05-20 07:00:00', '2026-05-20 07:45:00', '2026-05-20'),
(1, 2, '2026-05-20 07:05:00', NULL, '2026-05-20');