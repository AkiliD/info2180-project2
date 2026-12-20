//get the logout button using its id
const logoutButton = document.getElementById('logout-btn');


if (logoutButton) {
    logoutButton.addEventListener("click", async function (event) {
        event.preventDefault();

        try {
            const response = await fetch("./api/logout.php", {
                method: "POST"
            });

            const data = await response.json();
//check if the response is ok and if the logout was successful and
// redirect to the login page, otherwise show an alert with the error message
            if (response.ok && data.success) {
                window.location.replace("login.html");
            } else {
                alert(data.message || "Logout failed.");
            }

        } catch (error) {
            console.error("Logout error:", error);
            alert("An error occurred while logging out.");
        }
    });
}
