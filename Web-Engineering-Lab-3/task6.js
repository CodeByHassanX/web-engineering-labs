function calculateGrade() {
    const regNo = prompt("Enter Registration Number:");
    const name = prompt("Enter Name:");
    const semester = prompt("Enter Semester:");
    const webEng = parseFloat(prompt("Enter Web Engineering Marks:"));
    const compProg = parseFloat(prompt("Enter Computer Programming Marks:"));
    const oop = parseFloat(prompt("Enter Object Oriented Programming Marks:"));
    const dsAlgo = parseFloat(prompt("Enter Data Structures and Algorithms Marks:"));
    const ai = parseFloat(prompt("Enter Artificial Intelligence Marks:"));
    const totalMarks = webEng + compProg + oop + dsAlgo + ai;
    const percentage = (totalMarks / 500) * 100;
    let grade;
    if (percentage >= 90) {
        grade = "A+";
    } else if (percentage >= 80) {
        grade = "A";
    } else if (percentage >= 70) {
        grade = "B+";
    } else if (percentage >= 60) {
        grade = "B";
    } else if (percentage >= 50) {
        grade = "C";
    } else {
        grade = "F";
    }

    const tableBody = document.getElementById("resultTable");
    const row = document.createElement("tr");
    
    row.innerHTML = `
        <td>${regNo}</td>
        <td>${name}</td>
        <td>${semester}</td>
        <td>${webEng}</td>
        <td>${compProg}</td>
        <td>${oop}</td>
        <td>${dsAlgo}</td>
        <td>${ai}</td>
        <td>${totalMarks}</td>
        <td>${percentage.toFixed(2)}%</td>
        <td>${grade}</td>
    `;
    
    tableBody.appendChild(row);
}
