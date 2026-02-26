function calculate() {
    const num1 = parseFloat(prompt("Enter first number:"));
    const num2 = parseFloat(prompt("Enter second number:"));
    const operator = prompt("Enter operator (+, -, *, /):");
    
    let result;
    switch(operator) {
        case '+':
            result = num1 + num2;
            break;
        case '-':
            result = num1 - num2;
            break;
        case '*':
            result = num1 * num2;
            break;
        case '/':
            result = num2 !== 0 ? num1 / num2 : "Error: Division by zero";
            break;
        default:
            result = "Invalid operator!";
    }
    
    alert("Result: " + result);
}
