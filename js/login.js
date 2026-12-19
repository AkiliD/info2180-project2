const loginForm = document.getElementById("login-form");

loginForm.addEventListener("submit", async function (event) {
    event.preventDefault();

    const email = document.getElementById("email").value.trim();
    const password = document.getElementById("password").value;

    try {
        const response = await fetch("api/login.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({ email, password })
        });

        const data = await response.json();

        if (response.ok && data.success) {
            window.location.href = "index.php";
        } else {
            alert(data.message || "Login failed.");
        }

    } catch (error) {
        console.error("Login error:", error);
        alert("An error occurred. Please try again.");
    }
});