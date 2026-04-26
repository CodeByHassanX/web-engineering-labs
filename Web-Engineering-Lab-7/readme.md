# Web Engineering Lab 7: PHP Fundamentals

## Overview
This lab introduces the basics of PHP programming, including variables, data types, string manipulation, functions, loops, arrays, and associative arrays. It provides hands-on practice with core PHP syntax and built-in functions.

## Tasks

### Task 1: Variables, Data Types, Constants, and Concatenation
- **File**: `task_1.php`
- **Description**: Demonstrates PHP variables for different data types (`Integer`, `Float`, `String`), defines a constant using `define()`, and concatenates first and last names into a full name.
- **Key Concepts**: Variables, `echo`, `define()`, string concatenation (`.`), data types

---

### Task 2: String Functions
- **File**: `task2.php`
- **Description**: Performs various string operations on a sample string: reversing the string (`strrev`), counting words (`str_word_count`), and finding the position of a substring (`strpos`).
- **Key Concepts**: `strrev()`, `str_word_count()`, `strpos()`

---

### Task 3: User-Defined Functions
- **File**: `task3.php`
- **Description**: Defines a `multiply()` function that accepts two parameters and returns their product. Demonstrates function definition and invocation.
- **Key Concepts**: Function declaration, parameters, `return`, function calls

---

### Task 4: Nested Loops — Number Pyramid
- **File**: `task4.php`
- **Description**: Uses nested `for` loops to print a number pyramid pattern (1, 12, 123, ...) up to 5 rows, then reverses the pattern back down.
- **Key Concepts**: Nested loops, `for` loops, pattern printing

---

### Task 5: Variables in HTML Table
- **File**: `task5.php`
- **Description**: Displays three variable values inside a bordered HTML table using PHP `echo` statements.
- **Key Concepts**: Embedding PHP in HTML, table generation

---

### Task 6: Array Operations — Remove Duplicates
- **File**: `task6.php`
- **Description**: Takes an array with duplicate values, removes duplicates using `array_unique()`, re-indexes the array with `array_values()`, and prints the result.
- **Key Concepts**: Arrays, `array_unique()`, `array_values()`, `print_r()`

---

### Task 7: Prime Numbers and Sum
- **File**: `task7.php`
- **Description**: Checks numbers from 2 to 99 for primality using a helper function (`isPrime`), prints all prime numbers, and calculates their sum.
- **Key Concepts**: Prime number logic, `sqrt()` optimization, loops, summation

---

### Task 8: Associative Arrays
- **File**: `task8.php`
- **Description**: Creates an associative array representing a student (`name`, `age`, `course`), accesses a specific value by key, and iterates over all key-value pairs using `foreach`.
- **Key Concepts**: Associative arrays, `foreach`, key-value access

---

### Task 9: Sum of Digits
- **File**: `task9.php`
- **Description**: Defines a function `sumDigits()` that calculates the sum of all digits in a given integer using a `while` loop and modulo arithmetic.
- **Key Concepts**: Modulo operator (`%`), integer division, `while` loops, digit extraction

---

### Task 10: Sum of Digits (Repeated)
- **File**: `task10.php`
- **Description**: Same as Task 9 — demonstrates the digit sum calculation on the input value `12345`.
- **Key Concepts**: Same as Task 9

## Practice Exercises
- `1.variables.php` — Variable and data type practice
- `2.array.php` — Array manipulation practice
- `3.forms.php` — Basic form handling
- `images/` — Sample images used in practice tasks

## Technologies Used
- PHP
- HTML5 (embedded in PHP)

## How to Run
1. Ensure you have a local PHP server installed (e.g., XAMPP, WAMP, or PHP built-in server).
2. Place the files in your web server's document root (`htdocs` for XAMPP).
3. Access the files via `http://localhost/Web-Engineering-Lab-7/task_1.php` (adjust path as needed).
4. Alternatively, run `php task_1.php` from the command line for CLI output.

## Files Structure
```
Web-Engineering-Lab-7/
├── task_1.php
├── task2.php
├── task3.php
├── task4.php
├── task5.php
├── task6.php
├── task7.php
├── task8.php
├── task9.php
├── task10.php

```

