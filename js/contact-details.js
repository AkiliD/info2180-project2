document.addEventListener("DOMContentLoaded", function(){

    // Initialize application display area
    const appView = document.getElementById('app-view');
    
    // Event listener applied to application dislay area. 
    // Intended to be used on the dashboard to capture when a client contact is selected.
    appView.addEventListener('click', (event) => {

        const link = event.target.closest(".view-contact"); // Callback will only run when event originates from .view-contact class. 
        if (link === null) return;

        event.preventDefault();     // Prevent page refresh-redirection
        const url = new URL(link);
        const contactId = url.searchParams.get('id');      
        
        // Dynamically load the contact-details view and fill in contact's information. 
        loadContactDetails(appView, contactId);
    });

    // Event Listener used tp detect when a comment is being submitted on a contact. 
    appView.addEventListener("submit", handleNoteSubmit);

    // Event listener to capture when the assign to me button is clicked. 
    appView.addEventListener("click", handleAssignToMe);

    // Event listed to capture when the switch type button is clicked. 
    appView.addEventListener("click", handleSwitchType);
});

/*
    Function used to retrieve contact-details view, query the database for contact's information, and dynamically populate page.
*/
async function loadContactDetails(appView, contactId){

      // Retrieve template page from views.
    try {
        const response = await fetch('./views/contact_details.html');

        if (!response.ok){
            throw new Error("Unable to load contact details page.");
        }

        const html = await response.text();
        const data = await getContactDetails(contactId);

        appView.innerHTML = html;

        const view = appView.querySelector("#contact-details");
        // Add the contact_id to parent element to facilitate easy retrival when needed. 
        view.dataset.contactId = data.contact.id;

        populateFields(view, data.contact); // Used to fill in contact informaton on contact-details page
        populateNotes(view, data.notes);    // Used to fill in notes related to contact.
        updateSwitchButton(view, data.contact.type); // Update the value on the Switch button based on the contact's type.

    } catch (error) {
        console.error(error) ;
        return;
    }    
}

/* 
    Function used to fill in matching html elements with the related contact information.
*/
function populateFields(container, data) {

    // All HTML elements to be update with data from server query were given a "data-field" attribute with value 
    // matching the JSON key to permit looping to assign. 
    const fields = container.querySelectorAll('[data-field]');

    // Add values to each related field. 
    for (const field of fields) {
        const key = field.dataset.field;
        const format = field.dataset.format;
        let value = data[key]?? "";
        
        if (format === "date" || format === "datetime") {
        value = formatDate(value, format === "datetime");   // format as date/datetime based on format field. 
        }

        if (key === 'title') {
            value = (value !== "Miss") ? value + "." : value;   // add a dot after title except for "Miss".
        }
        
        field.textContent = value; 
    }
}

/* 
    Function used to fill populate notes section of contact details view.
*/
function populateNotes(container, notes) {
    const noteEntries = container.querySelector("#note-entries");

    // Clear previously displayed notes.
    noteEntries.textContent = "";

    // Handle contacts without notes.
    if (notes.length === 0) {
        noteEntries.textContent = "No notes yet.";
        return;
    }

    // Generate and populate each note.
    for (const note of notes) {

        const article = document.createElement("article");
        article.className = "note-entry";

        article.innerHTML = `
            <h4 class="author" data-field="author_name"></h4>
            <p data-field="comment"></p>
            <time data-field="created_at" data-format="datetime"></time>
        `;

        populateFields(article, note);

        // Set datetime attribute.
        if (note.created_at) {
            article.querySelector("time").dateTime =
                note.created_at.replace(" ", "T"); // Standardize datetime format. 
        }
        // add constructed "note" to the respective setion. 
        noteEntries.appendChild(article);
    }    
    
}

/*
    Helper function used to get a contact's data from the server.
    To be utilized each time data needs to be refreshed.
*/
async function getContactDetails(contactId) {

    const response = await fetch(
        `./api/get_contact_details.php?id=${encodeURIComponent(contactId)}`
    );

    const data = await response.json();

    if (!response.ok || !data.success) {
        throw new Error(data.message || "Unable to retrieve contact details.");
    }

    return data;
}

/* 
    SQL returns the datetime data in a "MM/dd/yyyy hh:mm:ss" format, but assignment requires
    "MMMM d yyyy" format and for notes "MMMM d yyyy hh:mm zz". Function to be used to 
    standardize date and datetime formats. 
*/
function formatDate(value, includeTime = false) {

    if (!value) return "";  // Terminates if input is blank

    const date = new Date(value);

    // date formatting requirements
    const options =
    {
        year: "numeric",
        month: "long",
        day: "numeric"
    }

    // If time is required in still, additional formatting specification is included
    if (includeTime) {
        options.hour = "numeric";
        options.minute = "2-digit";
        options.hour12 = true;
    }

    return date.toLocaleDateString('en-US', options);
}

/*
    Function is used to handle the submission of notes. Should only run for the form on the contact-details page.
*/
async function handleNoteSubmit(event){
    const form = event.target;

    if (form.id !== "note-form") return;    // ensures form is the one on contact-details page. 

    event.preventDefault();                 // No full refresh on submission. 

    const view = form.closest("#contact-details");
    const contactId = view.dataset.contactId;   // Extract contact_id saved in view on initial load. 
    const comment = form.querySelector("#comment");
    const button = form.querySelector("#btn-add-note");

    // Button is temp disabled when submitting Prevent duplicate submissions.
    if (button.disabled) return;

    // Validate comment exists.
    if (!comment.value.trim()) {
        alert("Please enter a note.");
        return;
    }

    const formData = new FormData(form);
    formData.set("contact_id", contactId);
    // Temporarily disable button and textbox while data is being sent to server.
    button.disabled = true;
    comment.readOnly = true;

    try {
        const response = await fetch(form.action, {
            method: "POST",
            body: formData
        });

        const result = await response.json();

        if (!response.ok || !result.success) {

            throw new Error(
                result.message || "Unable to save the note."
            );
        }

        // Clear form once comment is saved. 
        form.reset();

        // Repopulate notes all notes after newest addition.
        const data = await getContactDetails(contactId);
        populateNotes(view, data.notes);
        const modifiedBy = view.querySelector("#modified-by");
        populateFields(modifiedBy, data.contact);

    } catch (error) {
        
        if (saved) {
            alert("Note saved. Reopen the contact to see it.");
        } else {
            alert(error.message);
        }
    } finally {
        // Re-enable access to submit button and comment box. 
        button.disabled = false;
        comment.readOnly = false;
    }

}

async function handleAssignToMe(event) {

    // Determine whether the Assign to me button was clicked.
    const button = event.target.closest("#btn-assign-to-me");

    // Ignore unrelated clicks and duplicate submissions.
    if (!button || button.disabled) return;

    // Retrieve the contact details section and stored contact_id.
    const view = button.closest("#contact-details");
    const contactId = view.dataset.contactId;

    // Create an empty FormData object.
    const formData = new FormData();
    formData.set("contact_id", contactId);

    // Temporarily prevent additional assignment requests to prevent duplication submissions
    button.disabled = true;

    try {
        // Send the assignment request to the PHP endpoint.
        const response = await fetch("./api/assign_contact.php", {
            method: "POST",
            body: formData
        });

        // Convert the server response into a JavaScript object.
        const result = await response.json();

        // Check for HTTP and application-level errors.
        if (!response.ok || !result.success) {
            throw new Error(result.message || "Unable to assign contact.");
        }

        // Retrieve the latest contact information from the database.
        const data = await getContactDetails(contactId);

        // Update the displayed assignee's name.
        view.querySelector("#contact-assigned-to").textContent =
            data.contact.assignee_name;

        // Update the last modified timestamp.
        populateFields(view.querySelector("#modified-by"), data.contact);

        // If value return is 0, contact was already assigned to the user. 
        if (result.contacts_assigned === 0) {
            alert("This contact is already assigned to you.");
        }
    } catch (error) {
        alert(error.message);
    } finally {
        // Restore access to the button regardless of the outcome.
        button.disabled = false;
    }
}

function updateSwitchButton(view, type) {

    // Retrieve the switch type button.
    const button = view.querySelector("#btn-switch-type");

    // Determine the opposite contact type.
    const nextType = (type === "Support") ? "Sales Lead" : "Support";

    // Update the button's displayed text.
    button.textContent = "Switch to " + nextType;
}

async function handleSwitchType(event) {

    // Determine whether the Switch Type button was clicked.
    const button = event.target.closest("#btn-switch-type");

    // Ignore unrelated clicks and duplicate submissions.
    if (!button || button.disabled) return;

    // Retrieve the current contact's ID.
    const view = button.closest("#contact-details");
    const contactId = view.dataset.contactId;

    // Only the contact ID is required.
    // SQL determines the new type using the CASE statement.
    const formData = new FormData();
    formData.set("contact_id", contactId);

    // Temporarily prevent additional requests.
    button.disabled = true;

    try {
        // Submit the request to switch the contact's type.
        const response = await fetch("./api/switch_contact_type.php", {
            method: "POST",
            body: formData
        });

        // Convert the JSON response into a JavaScript object.
        const result = await response.json();

        // Verify that the request succeeded and a record was updated.
        if (!response.ok || !result.success || result.contacts_switched !== 1) {

            alert(result.success ? "No contact was updated." : result.message);

            button.disabled = false;
            return;
        }

        // Retrieve the updated contact information.
        const data = await getContactDetails(contactId);

        // Update the button to reflect the new contact type.
        updateSwitchButton(view, data.contact.type);

        // Refresh the last modified timestamp.
        populateFields(view.querySelector("#modified-by"), data.contact);

        // Restore access to the button.
        button.disabled = false;

    } catch (error) {

        alert(error.message);

    }
}