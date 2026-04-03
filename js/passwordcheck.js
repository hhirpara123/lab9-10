document.addEventListener("DOMContentLoaded", function () {
    const password = document.getElementById("password");
    const confirmPassword = document.getElementById("confirm_password");
    const form = document.getElementById("signupForm");

    if (form && password && confirmPassword) {
        form.addEventListener("submit", function (e) {
            if (password.value !== confirmPassword.value) {
                e.preventDefault();
                alert("Passwords do not match.");
            }
        });
    }
});