document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("studentForm");
    if (!form) return;

    const errorBox = document.getElementById("formError");

    form.addEventListener("submit", (event) => {
        const enrollment = document.getElementById("enrollment_no").value.trim();
        const name = document.getElementById("name").value.trim();
        const email = document.getElementById("email").value.trim();
        const department = document.getElementById("department").value;
        const semester = Number(document.getElementById("semester").value);

        let error = "";
        if (!enrollment || !name || !department || !semester) {
            error = "Please fill in all required fields.";
        } else if (email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            error = "Please enter a valid email address.";
        } else if (semester < 1 || semester > 8) {
            error = "Semester must be between 1 and 8.";
        }

        if (error) {
            event.preventDefault();
            errorBox.textContent = error;
        } else {
            errorBox.textContent = "";
        }
    });

    document.querySelectorAll(".delete-form").forEach((deleteForm) => {
        deleteForm.addEventListener("submit", (event) => {
            if (!window.confirm("Delete this student record? This action cannot be undone.")) {
                event.preventDefault();
            }
        });
    });
});
