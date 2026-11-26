
const loginForm = document.getElementById("login-form");
const registerForm = document.getElementById("register-form");

const title = document.getElementById("form-title");
const subtitle = document.getElementById("form-subtitle");
const message = document.getElementById("message");

// Switch to Registration
function showRegister(event) {
    event.preventDefault();

    loginForm.classList.add("hidden");
    registerForm.classList.remove("hidden");

    title.textContent = "Create Account";
    subtitle.textContent = "Sign up to get started with us.";

    message.textContent = "";
}

// Switch to Login
function showLogin(event) {
    event.preventDefault();

    registerForm.classList.add("hidden");
    loginForm.classList.remove("hidden");

    title.textContent = "Login";
    subtitle.textContent =
        "Welcome back! Please login to your account.";

    message.textContent = "";
}

// Show / Hide Password
function togglePassword(id, element) {
    const password = document.getElementById(id);

    if (password.type === "password") {
        password.type = "text";
        element.textContent = "Hide";
    } else {
        password.type = "password";
        element.textContent = "Show";
    }
}

// Registration Form Validation

registerForm.addEventListener("submit", async function(event) {

    event.preventDefault();

    const name = document.getElementById("register-name").value.trim();
    const email = document.getElementById("register-email").value.trim();
    const password = document.getElementById("register-password").value;
    const confirmPassword = document.getElementById("confirm-password").value;

    if (password.length < 8) {
        message.textContent = "Password must contain at least 8 characters.";
        message.style.color = "red";
        return;
    }

    if (password !== confirmPassword) {
        message.textContent = "Passwords do not match!";
        message.style.color = "red";
        return;
    }

    const csrfToken = document.querySelector(
        'meta[name="csrf-token"]'
    ).content;

    try {

        const response = await fetch("api/register.php", {
            method: "POST",

            headers: {
                "Content-Type": "application/json",
                "X-CSRF-Token": csrfToken
            },

            body: JSON.stringify({
                full_name: name,
                email: email,
                password: password
            })
        });

        const result = await response.json();

        if (!response.ok) {
            message.style.color = "red";
            message.textContent = result.message;
            return;
        }

        message.style.color = "green";
        message.textContent = result.message;

        registerForm.reset();

    } catch (error) {

        message.style.color = "red";
        message.textContent = "Unable to connect to the server.";

        console.error(error);

    }

});

// Login Form
loginForm.addEventListener("submit", async function(event) {

    event.preventDefault();

    const email = document.getElementById("login-email").value.trim();
    const password = document.getElementById("login-password").value;

    const csrfToken = document.querySelector(
        'meta[name="csrf-token"]'
    ).content;

    try {
        const response = await fetch("api/login.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-Token": csrfToken
            },
            body: JSON.stringify({
                email: email,
                password: password
            })
        });

        const result = await response.json();

        if (!response.ok) {
            message.style.color = "red";
            message.textContent = result.message;
            return;
        }

        message.style.color = "green";
        message.textContent = result.message;

        window.location.href = result.redirect;

    } catch (error) {
        message.style.color = "red";
        message.textContent = "Unable to connect to the server.";
        console.error(error);
    }
});

