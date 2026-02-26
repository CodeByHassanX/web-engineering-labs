function populateDropdown() {
    const dropdown = document.getElementById("myDropdown");
    const options = ["Option 1", "Option 2", "Option 3", "Option 4", "Option 5"];
    
    options.forEach(function(option) {
        const selectElement = document.createElement("option");
        selectElement.text = option;
        selectElement.value = option;
        dropdown.add(selectElement);
    });
}

document.addEventListener("DOMContentLoaded", populateDropdown);
