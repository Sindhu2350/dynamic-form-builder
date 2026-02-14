CREATE DATABASE IF NOT EXISTS dynamic_form_builder;
USE dynamic_form_builder;

-- =============================
-- TABLES
-- =============================

CREATE TABLE forms (
    id INT AUTO_INCREMENT PRIMARY KEY,
    form_name VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE form_fields (
    id INT AUTO_INCREMENT PRIMARY KEY,
    form_id INT NOT NULL,
    label VARCHAR(255) NOT NULL,
    type ENUM('text','textarea','number','date','dropdown','checkbox','radio') NOT NULL,
    required TINYINT(1) DEFAULT 0,
    placeholder VARCHAR(255),
    sort_order INT DEFAULT 0,
    FOREIGN KEY (form_id) REFERENCES forms(id) ON DELETE CASCADE
);

CREATE TABLE field_options (
    id INT AUTO_INCREMENT PRIMARY KEY,
    field_id INT NOT NULL,
    option_text VARCHAR(255) NOT NULL,
    FOREIGN KEY (field_id) REFERENCES form_fields(id) ON DELETE CASCADE
);

CREATE TABLE form_responses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    form_id INT NOT NULL,
    user_id INT NOT NULL,
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (form_id) REFERENCES forms(id) ON DELETE CASCADE
);

CREATE TABLE form_response_values (
    id INT AUTO_INCREMENT PRIMARY KEY,
    response_id INT NOT NULL,
    field_id INT NOT NULL,
    value TEXT,
    FOREIGN KEY (response_id) REFERENCES form_responses(id) ON DELETE CASCADE,
    FOREIGN KEY (field_id) REFERENCES form_fields(id) ON DELETE CASCADE
);

-- =============================
-- SAMPLE FORM DATA
-- =============================

-- Insert Student Admission Form
INSERT INTO forms (form_name) VALUES ('Student Admission Form');

-- Insert 12 Fields
INSERT INTO form_fields (form_id, label, type, required, placeholder, sort_order) VALUES
(1, 'Full Name', 'text', 1, 'Enter full name', 1),
(1, 'Date of Birth', 'date', 1, NULL, 2),
(1, 'Gender', 'radio', 1, NULL, 3),
(1, 'Mobile Number', 'text', 1, 'Enter mobile number', 4),
(1, 'Email Address', 'text', 1, 'Enter email address', 5),
(1, 'Applying Course', 'dropdown', 1, NULL, 6),
(1, '10th Percentage', 'number', 1, NULL, 7),
(1, '12th Percentage', 'number', 1, NULL, 8),
(1, 'Address', 'textarea', 1, NULL, 9),
(1, 'City', 'text', 1, NULL, 10),
(1, 'Hostel Required', 'radio', 1, NULL, 11),
(1, 'Declaration', 'checkbox', 1, NULL, 12);

-- =============================
-- FIELD OPTIONS
-- =============================

-- Gender (field_id = 3)
INSERT INTO field_options (field_id, option_text) VALUES
(3, 'Male'),
(3, 'Female'),
(3, 'Other');

-- Applying Course (field_id = 6)
INSERT INTO field_options (field_id, option_text) VALUES
(6, 'BCA'),
(6, 'BSc Computer Science'),
(6, 'BCom'),
(6, 'BBA');

-- Hostel Required (field_id = 11)
INSERT INTO field_options (field_id, option_text) VALUES
(11, 'Yes'),
(11, 'No');

-- Declaration (field_id = 12)
INSERT INTO field_options (field_id, option_text) VALUES
(12, 'I confirm that the above details are correct.');
