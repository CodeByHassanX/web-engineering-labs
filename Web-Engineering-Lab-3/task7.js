function add(a, b) { return a + b; }
function subtract(a, b) { return a - b; }
function multiply(a, b) { return a * b; }
function divide(a, b) { return b === 0 ? "Error: Division by zero" : a / b; }

const operations = { '+': add, '-': subtract, '*': multiply, '/': divide };

function calculate() {
    const num1 = parseFloat(prompt("Enter first number:"));
    const operator = prompt("Enter operator (+, -, *, /):");
    const num2 = parseFloat(prompt("Enter second number:"));

    const result = operations[operator]?.(num1, num2);

    alert(result === undefined ? "Invalid operator!" : `Result: ${result}`);
}
