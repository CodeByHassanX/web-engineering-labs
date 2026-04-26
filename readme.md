# Web Engineering Labs

## Overview

This repository contains a collection of laboratory exercises for the Web Engineering course. Each lab focuses on different aspects of web development, building foundational skills in HTML, CSS, and modern web technologies. The labs are designed to provide hands-on experience with web development concepts and best practices.

## Laboratory Exercises

### Lab 1: Introduction to HTML
**Location**: [`Web-Engineering-Lab-1/`](Web-Engineering-Lab-1/)

This laboratory introduces the fundamentals of HTML markup language, covering:
- **Task 1**: HTML Lists - Ordered, unordered, and definition lists for content structuring
- **Task 2**: Registration Form - Form creation using tables for layout, including various input types (radio buttons, checkboxes, dropdowns, textareas)
- **Task 3**: HTML5 Elements - Modern interactive elements such as color pickers, number inputs, date pickers, audio players, and canvas

### Lab 2: CSS Layouts and Navigation
**Location**: [`Web-Engineering-Lab-2/`](Web-Engineering-Lab-2/)

This laboratory focuses on CSS styling and layout techniques, demonstrating:
- **Task 1**: Basic Layout Structure - Flexbox-based page layout with header, sidebar, content areas, and footer
- **Task 2**: Single-Page Website with Navigation - Fixed navigation bar, smooth scrolling, and section-based design
- **Task 3**: Navigation Menu Variations - Multiple horizontal menu styles with different hover effects and active states

### Lab 3: JavaScript Fundamentals
**Location**: [`Web-Engineering-Lab-3/`](Web-Engineering-Lab-3/)

This laboratory introduces JavaScript programming and DOM manipulation, featuring:
- **Task 1**: JavaScript Inclusion Methods - Three ways to include JavaScript in HTML (head, body, external file)
- **Task 2**: Adding Two Numbers - Simple input/output program using parseFloat() for number conversion
- **Task 3**: JavaScript Operators - Demonstration of assignment operators (+=, -=, *=, /=)
- **Task 4**: Calculator with Switch - Basic arithmetic calculator using switch statement
- **Task 5**: Dynamic Dropdown - DOM manipulation to populate select elements from arrays
- **Task 6**: Student Grade Sheet - Grade calculation system with percentage and grade assignment
- **Task 7**: Calculator with Function Objects - Calculator using functions as first-class citizens in objects

### Lab 4: JavaScript DOM Manipulation and Events
**Location**: [`Web-Engineering-Lab-4/`](Web-Engineering-Lab-4/)

This laboratory focuses on intermediate JavaScript concepts and DOM interaction, including:
- **Task 1**: JavaScript Inclusion Methods - Demonstrating script placement in HTML
- **Task 2**: Adding Two Numbers - Real-time addition with user input and DOM updates
- **Task 3**: JavaScript Operators - Interactive demonstration of assignment operators
- **Task 4**: Calculator with Switch - Arithmetic operations using switch statements
- **Task 5**: Dynamic Dropdown - Programmatically populating select elements from arrays
- **Task 6**: Student Grade Sheet - Comprehensive grade calculation with percentage and letter grades
- **Task 7**: Calculator with Function Objects - Using functions as first-class citizens within objects

### Lab 5: JavaScript DOM Manipulation and Events
**Location**: [`Web-Engineering-Lab-5/`](Web-Engineering-Lab-5/)

This laboratory covers intermediate JavaScript and event-driven programming:
- **Task 1**: Object Properties Table - Displaying object key-value pairs in a dynamic HTML table
- **Task 2**: Real-Time Addition - Instant calculation using the `oninput` event
- **Task 3**: Dynamic Dropdown - Adding options to a select element dynamically
- **Task 4**: Form Validation - Client-side validation for a complete sign-up form
- **Task 5**: Selected Text Display - Capturing and displaying user-selected text with `onselect`

### Lab 6: Modern JavaScript (ES6+)
**Location**: [`Web-Engineering-Lab-6/`](Web-Engineering-Lab-6/)

This laboratory introduces modern JavaScript features and asynchronous programming:
- **Task 1**: Variable Hoisting - Differences between `var`, `let`, and `const` hoisting behavior
- **Task 2**: Arrow Functions - Displaying output using arrow function syntax
- **Task 3**: Arrow Function Addition - Standard and concise arrow function styles
- **Task 4**: Callbacks - Passing functions as arguments for data processing
- **Task 5**: Fetch Data Simulation - Asynchronous data fetching using `setTimeout` and callbacks
- **Task 6**: Promises - Creating and handling Promises with `.then()` and `.catch()`
- **Task 7**: Async/Await - Writing cleaner asynchronous code with `async/await`

### Lab 7: PHP Fundamentals
**Location**: [`Web-Engineering-Lab-7/`](Web-Engineering-Lab-7/)

This laboratory introduces server-side scripting with PHP:
- **Task 1**: Variables and Data Types - Working with integers, floats, strings, and constants
- **Task 2**: String Functions - Using `strrev()`, `str_word_count()`, and `strpos()`
- **Task 3**: User-Defined Functions - Creating reusable functions with parameters and return values
- **Task 4**: Nested Loops - Printing number pyramid patterns
- **Task 5**: HTML Table Output - Displaying PHP variables in formatted tables
- **Task 6**: Array Operations - Removing duplicates with `array_unique()` and `array_values()`
- **Task 7**: Prime Numbers - Calculating and summing prime numbers up to 100
- **Task 8**: Associative Arrays - Working with key-value pairs and `foreach` loops
- **Task 9 & 10**: Sum of Digits - Extracting and summing digits using modulo arithmetic

### Lab 8: PHP and MySQL Integration
**Location**: [`Web-Engineering-Lab-8/`](Web-Engineering-Lab-8/)

This laboratory covers full-stack integration with PHP and MySQL:
- **Database Connection** (`db.php`) - Establishing MySQL connections with error handling
- **User Registration Form** (`form/index.php`) - HTML form for collecting user data
- **Create** (`form/insert.php`) - Inserting form data into a MySQL database
- **Read** (`form/display_data.php`) - Fetching and displaying all registered users
- **Update** (`form/update.php`) - Editing existing user records
- **Delete** (`form/delete.php`) - Removing records from the database
- **Picture Upload** (`picture upload/`) - Secure image upload with type and size validation

## Technologies Covered
- HTML5
- CSS3 (Flexbox, Positioning, Transitions, Responsive Design)
- JavaScript (ES6+, DOM Manipulation, Event Handling, Callbacks, Promises, Async/Await)
- PHP (Variables, Functions, Arrays, Loops, String Manipulation)
- MySQL (Database Connectivity, CRUD Operations)
- File Handling (Secure Uploads, Validation)

## Getting Started

Each lab directory contains:
- HTML/PHP files demonstrating the tasks
- CSS files for styling
- JavaScript files for interactivity
- A detailed README.md with task descriptions and instructions

### For Labs 1–6 (Frontend)
1. Navigate to the respective lab directory
2. Open the HTML files in a web browser
3. Refer to the README.md for detailed explanations

### For Labs 7–8 (PHP & MySQL)
1. Install a local server environment (XAMPP, WAMP, or MAMP)
2. Place the lab folder in your server's document root (`htdocs`)
3. Create the required MySQL database (see Lab 8 README for schema details)
4. Access the files via `http://localhost/` in your browser

## Future Additions

More advanced laboratory exercises may be added, covering topics such as:
- Advanced PHP (OOP, Sessions, Authentication)
- AJAX and Fetch API
- Frontend frameworks (React, Vue, or Angular)
- RESTful API development
- Deployment and DevOps basics

## Contributing

This is an educational repository for course assignments. For questions or feedback regarding the labs, please consult with the course instructor.