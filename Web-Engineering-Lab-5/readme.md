# Web Engineering Lab 5: JavaScript DOM Manipulation and Events

## Overview
This lab focuses on intermediate JavaScript concepts, including object manipulation, real-time event handling, dynamic DOM updates, form validation, and user interaction events.

## Tasks

### Task 1: Display Object Properties in a Table
- **File**: `task1.html`
- **Description**: Creates a JavaScript object representing a person (`name`, `age`, `city`) and dynamically generates an HTML table displaying all key-value pairs using a `for...in` loop.
- **Key Concepts**: JavaScript objects, `for...in` loop, dynamic HTML table generation with `document.write()`

---

### Task 2: Real-Time Addition of Two Numbers
- **File**: `task2.html`
- **Description**: Two input fields take numbers from the user. The result is calculated and displayed instantly as the user types, using the `oninput` event.
- **Key Concepts**: Event handling (`oninput`), `parseInt()`, real-time DOM updates

---

### Task 3: Dynamic Dropdown Option Addition
- **File**: `task3.html`
- **Description**: A dropdown (`select`) element with default options. Clicking the "Add Option" button reveals a text input; pressing Enter adds the new option to the dropdown dynamically.
- **Key Concepts**: `createElement()`, `appendChild()`, dynamic DOM manipulation, conditional display logic

---

### Task 4: Sign-Up Form Validation
- **File**: `task4.html`
- **Description**: A comprehensive sign-up form with client-side validation. Validates Name, Gender, Email, Address, Login ID, Password, and Policy agreement. Displays error messages dynamically without submitting the form.
- **Key Concepts**: Form validation, `preventDefault()`, radio button/checkbox checking, empty field validation

---

### Task 5: Display Selected Text
- **File**: `task5.html`
- **Description**: An input field where selected text is captured using the `onselect` event and displayed in a styled div below in real time.
- **Key Concepts**: `onselect` event, `selectionStart`, `selectionEnd`, `substring()`, text extraction

## Technologies Used
- HTML5
- JavaScript (ES5/ES6)
- DOM Manipulation

## How to Run
1. Open any `task*.html` file in a web browser.
2. Interact with the elements (type, select, click) to see the JavaScript in action.
3. No external dependencies are required.

## Files Structure
```
Web-Engineering-Lab-5/
├── task1.html      # Object to table
├── task2.html      # Real-time addition
├── task3.html      # Dynamic dropdown
├── task4.html      # Form validation
└── task5.html      # Selected text display
```

