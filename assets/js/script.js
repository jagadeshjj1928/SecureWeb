
const loginForm = document.getElementById("login-form");
const registerForm = document.getElementById("register-form");
const message = document.getElementById("message");

// Display messages
function showMessage(text, color) {
    if (message) {
        message.textContent = text;
        message.style.color = color;
    }
}

// Show / Hide Password
function togglePassword(id, element) {
    const password = document.getElementById(id);

    if (!password) return;

    if (password.type === "password") {
        password.type = "text";
        element.textContent = "Hide";
    } else {
        password.type = "password";
        element.textContent = "Show";
    }
}

// Registration Form
if (registerForm) {

    registerForm.addEventListener("submit", async function(event) {

        event.preventDefault();

        const name = document.getElementById("register-name").value.trim();
        const email = document.getElementById("register-email").value.trim();
        const password = document.getElementById("register-password").value;
        const confirmPassword = document.getElementById("confirm-password").value;

        if (password.length < 8) {
            showMessage("Password must contain at least 8 characters.", "red");
            return;
        }

        if (password !== confirmPassword) {
            showMessage("Passwords do not match!", "red");
            return;
        }

        try {

            const csrfToken = document.querySelector(
                'meta[name="csrf-token"]'
            ).content;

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

            if (!response.ok || result.success === false) {
                showMessage(result.message || "Registration failed.", "red");
                return;
            }

            window.location.href = "login.php?registered=1";

        } catch (error) {

            showMessage("Unable to complete registration.", "red");
            console.error(error);

        }

    });

}

// Login Form
if (loginForm) {

    loginForm.addEventListener("submit", async function(event) {

        event.preventDefault();

        const email = document.getElementById("login-email").value.trim();
        const password = document.getElementById("login-password").value;

        try {

            const csrfToken = document.querySelector(
                'meta[name="csrf-token"]'
            ).content;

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

            if (!response.ok || result.success !== true) {
                showMessage(result.message || "Login failed.", "red");
                return;
            }

            showMessage("Login successful!", "green");

            window.location.href = "index.php";

        } catch (error) {

            showMessage("Unable to complete login.", "red");
            console.error(error);

        }

    });

}


// Add to Cart without reloading the page

const cartForms = document.querySelectorAll(".add-to-cart-form");
const cartNotification = document.getElementById("cart-notification");
const cartCount = document.getElementById("cart-count");

let cartNotificationTimer;

function showCartNotification(message, success) {
    if (!cartNotification) return;

    clearTimeout(cartNotificationTimer);

    cartNotification.textContent = message;

    cartNotification.className = success
        ? "cart-notification success"
        : "cart-notification error";

    cartNotification.style.display = "block";

    cartNotificationTimer = setTimeout(() => {
        cartNotification.style.display = "none";
    }, 3000);
}

cartForms.forEach(function (form) {

    form.addEventListener("submit", async function (event) {

        event.preventDefault();

        const button = form.querySelector(".add-cart-btn");
        const formData = new FormData(form);

        button.disabled = true;
        button.textContent = "Adding...";

        try {

            const response = await fetch("add_to_cart.php", {
                method: "POST",
                body: formData
            });

            const result = await response.json();

            if (response.ok && result.success === true) {

                showCartNotification(result.message, true);

                if (cartCount) {
                    cartCount.textContent = result.cart_count;
                }

            } else {

                showCartNotification(
                    result.message || "Unable to add product.",
                    false
                );

            }

        } catch (error) {

            showCartNotification(
                "Something went wrong. Please try again.",
                false
            );

            console.error(error);

        } finally {

            button.disabled = false;
            button.textContent = "Add to Cart";

        }

    });

});

/* Secure logout button */
.logout-form {
    display: inline-flex;
    margin: 0;
    padding: 0;
}

.logout-btn {
    background: transparent;
    border: none;
    color: inherit;
    font: inherit;
    cursor: pointer;
    padding: 0;
}

.logout-btn:hover {
    text-decoration: underline;
}