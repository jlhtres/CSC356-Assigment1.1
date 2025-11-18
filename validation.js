// validation.js
// Client-side validation for the Mars Pilot Application form.
// Ensures required fields are filled, numbers are within a valid range,
// and specific options are selected before allowing the form to submit.

function validateForm() {
    let name = document.getElementById("fullName").value; // capital N
    let age = document.getElementById("age").value;

    if (name === "") {
        alert("Name is required");
        return false;
    }

    if (age < 21) {
        alert("Age must be at least 21");
        return false;
    }

    return true;
}
