# Dynamic Form Builder (PHP + MySQL)

## Overview
This project is a fully dynamic form builder application built with PHP and MySQL. It allows an admin to create any number of forms with any combination of fields (text, textarea, number, date, dropdown, checkbox, radio) and options, all managed through a web interface. Users can fill out these forms, and all responses are stored in a normalized database structure. The UI is modern and responsive, using Bootstrap 5.

## Features
- **Admin Panel**
  - Create new forms dynamically (no hardcoded forms or fields)
  - Add any number of fields to each form, with support for all common field types
  - Add options for dropdown, radio, and checkbox fields
  - View all forms, edit or delete forms
  - View all submissions for any form, and see each response in detail
  - Export all responses for a form as CSV

- **User Side**
  - List all available forms
  - Dynamically render and fill out any form
  - Server-side validation for required fields and valid options
  - Submit responses, which are stored field-by-field in the database

- **Database**
  - Fully normalized structure supporting any number of forms and fields
  - No schema changes required for new forms or fields

- **UI/UX**
  - Clean, modern, and responsive interface using Bootstrap 5
  - All main pages styled for usability and clarity

## How to Run
1. **Clone or Download the Repository**
2. **Import the Database**
   - Create a MySQL database (e.g., `dynamic_forms`)
   - Import the provided SQL structure (see below)
3. **Configure Database Connection**
   - Edit `config/db.php` with your MySQL credentials
4. **Run Locally**
   - Place the project in your web server root (e.g., `htdocs` for XAMPP)
   - Access `index.php` in your browser

## Database Structure
```
CREATE TABLE forms (
    id INT AUTO_INCREMENT PRIMARY KEY,
    form_name VARCHAR(255) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE form_fields (
    id INT AUTO_INCREMENT PRIMARY KEY,
    form_id INT NOT NULL,
    label VARCHAR(255) NOT NULL,
    type VARCHAR(50) NOT NULL,
    required TINYINT(1) NOT NULL DEFAULT 0,
    placeholder VARCHAR(255),
    sort_order INT NOT NULL DEFAULT 1,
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
    submitted_at DATETIME DEFAULT CURRENT_TIMESTAMP,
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
```

## Notes
- No authentication is required (dummy user ID is used for submissions)
- All forms, fields, and options are fully dynamic and database-driven
- Server-side validation is enforced for all required fields and valid options
- UI is simple but modern (Bootstrap 5)
- Code is modular and easy to extend

## Screenshots
> Add screenshots of the admin and user panels here if desired

## License
This project is for interview/demo purposes. You may use or modify it as needed.
