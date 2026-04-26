# Web Engineering Lab 6: Modern JavaScript (ES6+)

## Overview
This lab introduces modern JavaScript features (ES6 and beyond), including variable hoisting, arrow functions, callbacks, asynchronous programming with `setTimeout`, Promises, and `async/await`.

## Tasks

### Task 1: Variable Hoisting
- **File**: `task1_hoisting.html`
- **Description**: Demonstrates the difference in hoisting behavior between `var`, `let`, and `const`. `var` is hoisted and initialized with `undefined`, while `let` and `const` are in the Temporal Dead Zone and throw errors if accessed before declaration.
- **Key Concepts**: Hoisting, Temporal Dead Zone (TDZ), `var` vs `let` vs `const`

---

### Task 2: Arrow Function — Display Name
- **File**: `task2_arrow_name.html`
- **Description**: A simple arrow function `displayMyName` that logs the user's name to the console.
- **Key Concepts**: Arrow function syntax, `const` declarations, function invocation

---

### Task 3: Arrow Function — Addition
- **File**: `task3_arrow_add.html`
- **Description**: Demonstrates two styles of arrow functions for adding two numbers: a standard block body with `return` and a concise implicit-return syntax.
- **Key Concepts**: Standard arrow functions, concise arrow functions, implicit return

---

### Task 4: Callback Functions
- **File**: `task4_callbacks.html`
- **Description**: A `getData` function simulates fetching data and passes the result to a `processData` callback function, which logs the processed data.
- **Key Concepts**: Callback pattern, function passing, synchronous callback execution

---

### Task 5: Simulated Data Fetching with setTimeout
- **File**: `task5_fetch_data.html`
- **Description**: Simulates an asynchronous API call with a 10-second delay using `setTimeout`. Once the delay completes, a callback receives the fetched user data.
- **Key Concepts**: `setTimeout()`, asynchronous simulation, delayed execution, callback handling

---

### Task 6: JavaScript Promises
- **File**: `task6_promises.html`
- **Description**: Creates a Promise that resolves after 2 seconds with sample data. Demonstrates `.then()` for success and `.catch()` for error handling.
- **Key Concepts**: `Promise`, `resolve`, `reject`, `.then()`, `.catch()`, asynchronous flow control

---

### Task 7: Async/Await
- **File**: `task7_async_await.html`
- **Description**: Rewrites the Promise-based data fetching using `async/await` syntax with `try/catch` for cleaner asynchronous code.
- **Key Concepts**: `async` functions, `await` keyword, `try/catch` with Promises, modern async syntax

## Additional Resources
The `week_three_contents/` directory contains extra reference examples:
- `12.literals.html` — Template literals
- `13.restspread.html` — Rest and spread operators
- `14.arraydestructing.html` — Array destructuring
- `15.arrowfunctions.html` — Arrow functions reference
- `16.syncasync.html` — Synchronous vs asynchronous
- `17.callback.html` — Callback patterns
- `18.promises.html` — Promises reference
- `19.asyncawait.html` — Async/await reference

## Technologies Used
- HTML5
- JavaScript (ES6+)
- Console-based output

## How to Run
1. Open any `task*.html` file in a web browser.
2. Open the browser's Developer Tools (F12) and view the **Console** tab to see outputs.
3. No external dependencies are required.

## Files Structure
```
Web-Engineering-Lab-6/
├── task1_hoisting.html
├── task2_arrow_name.html
├── task3_arrow_add.html
├── task4_callbacks.html
├── task5_fetch_data.html
├── task6_promises.html
├── task7_async_await.html
└── week_three_contents/
    ├── 12.literals.html
    ├── 13.restspread.html
    ├── 14.arraydestructing.html
    ├── 15.arrowfunctions.html
    ├── 16.syncasync.html
    ├── 17.callback.html
    ├── 18.promises.html
    ├── 19.asyncawait.html
    ├── script.js
    └── testing.html
```

