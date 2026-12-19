
document.addEventListener("DOMContentLoaded", function () {

    const usersButton = document.getElementById("users-btn");
    const appView = document.getElementById("app-view");
    const addContactButton = document.querySelector(".btn-add");

    // Load Users page
    async function loadUsers() {

        if (!usersButton) {
            return;
        }

        try {

            const response = await fetch("./views/user.html");

            if (!response.ok) {
                throw new Error("Unable to load Users page.");
            }

            appView.innerHTML = await response.text();

            document.querySelectorAll(".sidebar-menu a")
                .forEach(link => link.classList.remove("active"));

            usersButton.classList.add("active");

            await fetchUsers();

        } catch (error) {

            console.error(error);
            alert("Unable to load Users page.");

        }
    }

    // Retrieve users from database
    async function fetchUsers() {

        const tableBody = document.getElementById("users-table-body");

        try {

            const response = await fetch("./api/get_user.php");
            const data = await response.json();

            if (response.status === 401) {
                window.location.href = "./login.html";
                return;
            }

            if (!response.ok || !data.success) {
                throw new Error(
                    data.message || "Unable to retrieve users."
                );
            }

            tableBody.innerHTML = "";

            if (data.users.length === 0) {

                const row = tableBody.insertRow();
                const cell = row.insertCell();

                cell.colSpan = 4;
                cell.textContent = "No users found.";

                return;
            }

            data.users.forEach(user => {

                const row = tableBody.insertRow();

                row.insertCell().textContent =
                    user.firstname + " " + user.lastname;

                row.insertCell().textContent = user.email;

                row.insertCell().textContent = user.role;

                row.insertCell().textContent = user.created_at;

            });

        } catch (error) {

            console.error(error);

            tableBody.innerHTML = "";

            const row = tableBody.insertRow();
            const cell = row.insertCell();

            cell.colSpan = 4;
            cell.textContent = error.message;

        }
    }

    // Load New User page
    async function loadNewUser() {

        if (!usersButton) {
            return;
        }

        try {

            const response = await fetch("./views/new_user.html");

            if (!response.ok) {
                throw new Error("Unable to load New User page.");
            }

            appView.innerHTML = await response.text();

        } catch (error) {

            console.error(error);
            alert("Unable to load New User page.");

        }
    }

    // Save new user to database
    async function saveUser(form) {

        if (!usersButton) {
            return;
        }

        const saveButton = document.getElementById("save-user-btn");

        if (saveButton) {
            saveButton.disabled = true;
            saveButton.textContent = "Saving...";
        }

        try {

            const formData = new FormData(form);

            const response = await fetch("./api/add_user.php", {
                method: "POST",
                body: formData
            });

            const data = await response.json();

            if (response.status === 401) {
                window.location.href = "./login.html";
                return;
            }

            if (!response.ok || !data.success) {
                throw new Error(
                    data.message || "Unable to create user."
                );
            }

            alert("User created successfully!");

            await loadUsers();

        } catch (error) {

            console.error(error);
            alert(error.message);

        } finally {

            if (saveButton) {
                saveButton.disabled = false;
                saveButton.textContent = "Save";
            }

        }
    }

    // Users sidebar button (Administrators only)
    if (usersButton) {

        usersButton.addEventListener("click", function (event) {

            event.preventDefault();
            loadUsers();

        });

    }

    // Add User button
    appView.addEventListener("click", function (event) {

        const addUserButton = event.target.closest("#add-user-btn");

        if (addUserButton && usersButton) {

            event.preventDefault();
            loadNewUser();

        }
    });

    // Add Contact button
    if (addContactButton) {

        addContactButton.addEventListener("click", function () {

            window.location.href = "./header.php";

        });

    }

    // New User form submission
    appView.addEventListener("submit", function (event) {

        if (event.target.id === "new-user-form") {

            event.preventDefault();

            if (!usersButton) {
                return;
            }

            if (!event.target.reportValidity()) {
                return;
            }

            saveUser(event.target);

        }
    });

    // Load Users page when redirected from another page
    if (usersButton && window.location.hash === "#users") {

        loadUsers();

    }

});
