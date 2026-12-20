// Contacts feature: dashboard contact list + filters, and AJAX navigation / saving for New Contact.
// Everything swaps content inside #app-view, so the browser never refreshes.

document.addEventListener("DOMContentLoaded", function () {

    const appView = document.getElementById("app-view");

    if (!appView) {
        return;
    }

    const newContactLink = document.getElementById("new-contact-btn");
    const homeLink = document.querySelector('.sidebar-menu a[href="./index.php"]');

    // index.php renders the dashboard server-side. Keep a copy of that markup so
    // "Home" can bring it back without a page reload.
    const dashboardTemplate = appView.innerHTML;

    const FILTERS = {
        "all": "all",
        "sales leads": "sales",
        "support": "support",
        "assigned to me": "mine"
    };

    let currentFilter = "all";
    let contactsRequestId = 0;

    // ---------- helpers ----------

    function goToLogin() {
        window.location.href = "./login.html";
    }

    function setActiveNav(link) {
        document.querySelectorAll(".sidebar-menu a")
            .forEach(a => a.classList.remove("active"));

        if (link) {
            link.classList.add("active");
        }
    }

    function filterOf(button) {
        return button.dataset.filter ||
            FILTERS[button.textContent.trim().toLowerCase()] ||
            "all";
    }

    function setActiveFilter(filter) {
        appView.querySelectorAll(".filter-btn").forEach(btn => {
            btn.classList.toggle("active", filterOf(btn) === filter);
        });
    }

    // ---------- dashboard ----------

    function showDashboard() {
        currentFilter = "all";
        appView.innerHTML = dashboardTemplate;
        setActiveNav(homeLink);
        setActiveFilter(currentFilter);
        loadContacts(currentFilter);
    }

    function messageRow(tbody, text) {
        tbody.replaceChildren();

        const row = tbody.insertRow();
        const cell = row.insertCell();

        cell.colSpan = 5;
        cell.textContent = text;
    }

    function viewLink(contactId, label) {
        const link = document.createElement("a");

        link.href = "?id=" + encodeURIComponent(contactId);     // replaced "#"as this was the basis my contact-detail's implementation.
        link.dataset.contactId = contactId;
        link.className = "view-contact";                        // added class as contact-detail's eventlistener requires it.
        link.textContent = label;

        return link;
    }

    function formatName(contact) {
        // "Mr." / "Dr." etc. ("Miss" is not abbreviated)
        const title = contact.title === "Miss" || contact.title.endsWith(".") // removed the potential for double "."
            ? contact.title
            : contact.title + ".";

        return title + " " + contact.firstname + " " + contact.lastname;
    }

    function renderContacts(tbody, contacts) {
        if (contacts.length === 0) {
            messageRow(tbody, "No contacts found.");
            return;
        }

        tbody.replaceChildren();

        contacts.forEach(contact => {
            const row = tbody.insertRow();

            // Name (textContent only, so stored data can never inject HTML)
            const nameCell = row.insertCell();
            nameCell.className = "name";
            nameCell.appendChild(viewLink(contact.id, formatName(contact)));

            row.insertCell().textContent = contact.email;
            row.insertCell().textContent = contact.company;

            // Type badge
            const typeCell = row.insertCell();
            const badge = document.createElement("span");

            badge.className = "badge " +
                (contact.type === "Sales Lead" ? "badge-sales" : "badge-support");
            badge.textContent = contact.type.toUpperCase();
            typeCell.appendChild(badge);

            // View link
            const actionCell = row.insertCell();
            actionCell.className = "action";
            actionCell.appendChild(viewLink(contact.id, "View"));
        });
    }

    async function loadContacts(filter) {
        const tbody = appView.querySelector(".contacts-table tbody");

        if (!tbody) {
            return;
        }

        // Ignore responses that arrive after a newer filter click.
        const requestId = ++contactsRequestId;

        messageRow(tbody, "Loading contacts...");

        try {
            const response = await fetch(
                "./api/get_contacts.php?filter=" + encodeURIComponent(filter),
                { cache: "no-store" }
            );

            if (response.status === 401) {
                goToLogin();
                return;
            }

            const data = await response.json();

            if (requestId !== contactsRequestId) {
                return;
            }

            if (!response.ok || !data.success) {
                throw new Error(data.message || "Unable to load contacts.");
            }

            renderContacts(tbody, data.contacts);

        } catch (error) {
            console.error(error);

            if (requestId === contactsRequestId) {
                messageRow(tbody, error.message || "Unable to load contacts.");
            }
        }
    }

    // ---------- new contact ----------

    async function populateAssignees() {
        const select = document.getElementById("assigned_to");

        if (!select) {
            return;
        }

        const response = await fetch("./api/get_assignees.php", { cache: "no-store" });

        if (response.status === 401) {
            goToLogin();
            return;
        }

        const data = await response.json();

        if (!response.ok || !data.success) {
            throw new Error(data.message || "Unable to load users.");
        }

        data.users.forEach(user => {
            const option = document.createElement("option");

            option.value = user.id;
            option.textContent = user.firstname + " " + user.lastname;
            select.appendChild(option);
        });
    }

    async function showNewContact() {
        setActiveNav(newContactLink);

        try {
            const response = await fetch("./views/new_contact.html", { cache: "no-store" });

            if (!response.ok) {
                throw new Error("Unable to load the New Contact page.");
            }

            appView.innerHTML = await response.text();

            await populateAssignees();

        } catch (error) {
            console.error(error);
            showMessage("error", error.message);
        }
    }

    function showMessage(kind, text) {
        const box = document.getElementById("contact-message");

        if (!box) {
            alert(text);
            return;
        }

        box.className = "contact-message contact-message--" + kind;
        box.textContent = text;
    }

    function clearMessage() {
        const box = document.getElementById("contact-message");

        if (box) {
            box.className = "";
            box.textContent = "";
        }
    }

    function clearFieldErrors(form) {
        form.querySelectorAll("[data-error-for]").forEach(span => {
            span.textContent = "";
        });

        form.querySelectorAll(".is-invalid").forEach(field => {
            field.classList.remove("is-invalid");
            field.removeAttribute("aria-invalid");
        });
    }

    function showFieldErrors(form, errors) {
        Object.keys(errors).forEach(name => {
            const field = form.elements[name];
            const span = form.querySelector('[data-error-for="' + name + '"]');

            if (span) {
                span.textContent = errors[name];
            }

            if (field) {
                field.classList.add("is-invalid");
                field.setAttribute("aria-invalid", "true");
            }
        });
    }

    // Mirrors the rules in api/add_contact.php so most mistakes are caught before the request.
    function validateContact(form) {
        const value = name => form.elements[name].value.trim();
        const errors = {};

        const namePattern = /^\p{L}[\p{L}\p{M} '.\-]*$/u;

        [["firstname", "First name"], ["lastname", "Last name"]].forEach(([name, label]) => {
            if (value(name) === "") {
                errors[name] = label + " is required.";
            } else if (value(name).length > 50 || !namePattern.test(value(name))) {
                errors[name] = label + " must be letters only (max 50 characters).";
            }
        });

        if (value("email") === "") {
            errors.email = "Email is required.";
        } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value("email"))) {
            errors.email = "Please enter a valid email address.";
        }

        if (value("telephone") !== "" && !/^[0-9+()\-. ]{7,20}$/.test(value("telephone"))) {
            errors.telephone = "Telephone may only contain digits, spaces and + ( ) - . (7-20 characters).";
        }

        if (value("company").length > 100) {
            errors.company = "Company must be 100 characters or fewer.";
        } else if (/[<>]/.test(value("company"))) {
            errors.company = "Company contains characters that are not allowed.";
        }

        if (value("assigned_to") === "") {
            errors.assigned_to = "Please choose who this contact is assigned to.";
        }

        return errors;
    }

    async function saveContact(form) {
        const saveButton = document.getElementById("save-contact-btn");

        clearFieldErrors(form);
        clearMessage();

        const clientErrors = validateContact(form);

        if (Object.keys(clientErrors).length > 0) {
            showFieldErrors(form, clientErrors);
            showMessage("error", "Please fix the highlighted fields.");
            return;
        }

        saveButton.disabled = true;
        saveButton.textContent = "Saving...";

        try {
            const response = await fetch("./api/add_contact.php", {
                method: "POST",
                body: new FormData(form)
            });

            if (response.status === 401) {
                goToLogin();
                return;
            }

            const data = await response.json();

            if (!response.ok || !data.success) {
                if (data.errors) {
                    showFieldErrors(form, data.errors);
                }

                showMessage("error", data.message || "Unable to save the contact.");
                return;
            }

            form.reset();
            showMessage("success", data.message || "Contact added successfully.");

        } catch (error) {
            console.error(error);
            showMessage("error", "Something went wrong. Please try again.");

        } finally {
            saveButton.disabled = false;
            saveButton.textContent = "Save";
        }
    }

    // ---------- events ----------

    // Capture phase on purpose: it runs before the "Add Contact" listener in
    // dashboard.js that still does window.location.href = "./header.php", and
    // stopPropagation() stops that full-page redirect from firing.
    document.addEventListener("click", function (event) {

        const newContactTrigger = event.target.closest("#new-contact-btn, .btn-add");

        if (newContactTrigger) {
            event.preventDefault();
            event.stopPropagation();
            showNewContact();
            return;
        }

        const homeTrigger = event.target.closest('.sidebar-menu a[href="./index.php"]');

        if (homeTrigger) {
            event.preventDefault();
            event.stopPropagation();
            showDashboard();
            return;
        }

        const filterButton = event.target.closest(".filter-btn");

        if (filterButton && appView.contains(filterButton)) {
            event.preventDefault();
            currentFilter = filterOf(filterButton);
            setActiveFilter(currentFilter);
            loadContacts(currentFilter);
            return;
        }

        // Name / View links. The details page isn't part of this file: whoever builds it
        // listens for this event, e.g.
        //   document.addEventListener("view-contact", e => loadContactDetails(e.detail.id));
        const contactLink = event.target.closest("a[data-contact-id]");

        if (contactLink && appView.contains(contactLink)) {
            event.preventDefault();
            document.dispatchEvent(new CustomEvent("view-contact", {
                detail: { id: Number(contactLink.dataset.contactId) }
            }));
        }

    }, true);

    appView.addEventListener("submit", function (event) {

        if (event.target.id === "new-contact-form") {
            event.preventDefault();
            saveContact(event.target);
        }

    });

    // ---------- initial load ----------

    // index.php already shows the dashboard shell; just fill in the rows.
    loadContacts(currentFilter);

});
