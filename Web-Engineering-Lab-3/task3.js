function showpattern() {
    let y = 3;
    let x = 2 + 1;
    let display = "";

    display += `x  = y + 1 ...Result = ${x}\n`;
    
    x += y;
    display += `x += y     ...Result = ${x}\n`;

    x -= y;
    display += `x -= y     ...Result = ${x}\n`;

    x *= y;
    display += `x *= y     ...Result = ${x}\n`;

    x /= y;
    display += `x /= y     ...Result = ${x}\n`;

    document.getElementById("output").innerText = display;
}
