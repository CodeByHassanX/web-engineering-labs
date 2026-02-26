# JavaScript Tasks Repository

This repository contains 7 JavaScript tasks demonstrating various JavaScript concepts and DOM manipulation techniques.

## Task Descriptions

### Task 1: JavaScript Inclusion Methods
**File:** `task1.html`

Demonstrates three different ways to include JavaScript in an HTML page:
1. In the `<head>` tag
2. In the `<body>` tag
3. As an external file (referenced using `<script src="script.js" defer></script>`)

---

### Task 2: Adding Two Numbers
**Files:** `task2.html`, `task2.js`

A simple program that:
- Takes two numbers as input from the user
- Adds them together
- Displays the result on the webpage

**Features:**
- Uses `parseFloat()` to convert string inputs to numbers
- Updates the DOM to display the result

---

### Task 3: JavaScript Operators Demonstration
**Files:** `task3.html`, `task3.js`

Demonstrates various JavaScript assignment operators:
- `x = y + 1` (assignment with addition)
- `x += y` (addition assignment)
- `x -= y` (subtraction assignment)
- `x *= y` (multiplication assignment)
- `x /= y` (division assignment)

Click the "SHOW" button to display the results of each operation.

---

### Task 4: Calculator with Switch Statement
**Files:** `task4.html`, `task4.js`

A calculator that performs basic arithmetic operations:
- Takes two numbers and an operator from the user
- Uses a `switch` statement to perform the appropriate operation
- Supports: `+`, `-`, `*`, `/`
- Handles division by zero error

---

### Task 5: Dynamic Dropdown Population
**Files:** `task5.html`, `task5.js`

Demonstrates dynamic DOM manipulation by:
- Populating a dropdown (`<select>`) element with options
- Using `forEach` loop to iterate through an array
- Creating `<option>` elements programmatically
- Using `DOMContentLoaded` event listener

---

### Task 6: Student Grade Sheet
**Files:** `task6.html`, `task6.js`

A student grade management system that:
- Takes student details (Registration Number, Name, Semester)
- Takes marks for 5 subjects:
  - Web Engineering
  - Computer Programming
  - Object Oriented Programming
  - Data Structures and Algorithms
  - Artificial Intelligence
- Calculates total marks (out of 500)
- Calculates percentage
- Assigns grades based on percentage:
  - 90%+: A+
  - 80-89%: A
  - 70-79%: B+
  - 60-69%: B
  - 50-59%: C
  - Below 50%: F
- Displays results in an HTML table

---

### Task 7: Calculator with Function Objects
**Files:** `task7.html`, `task7.js`

A simple calculator that:
- Uses an object (`operations`) to store functions for each operator
- Demonstrates the use of functions as first-class citizens
- Uses optional chaining (`?.`) for safe operator access
- Supports: `+`, `-`, `*`, `/`
- Handles invalid operators and division by zero

---

## How to Run

1. Open any `task*.html` file in a web browser
2. Interact with the page according to the task instructions
3. Some tasks use `prompt()` for input and `alert()` for output
4. Other tasks use buttons and display results on the webpage

---

## Technologies Used

- HTML5
- JavaScript (ES6+)
- CSS (minimal, default browser styles)

---

## Learning Outcomes

These tasks cover:
- JavaScript inclusion methods in HTML
- User input/output handling
- DOM manipulation
- Conditional statements (if-else, switch)
- Loops (forEach)
- Functions and function objects
- Array operations
- Event handling
