document.addEventListener("DOMContentLoaded", function(){

    // Initialize application display area
    const appView = document.getElementById('app-view');
    
    // Even listener applier to application dislay area. 
    appView.addEventListener('click', (event) => {

        const link = event.target.closest(".view-contact"); // Callback will only run when event originates from .view-contact class. 
        if (link === null) return;

        event.preventDefault();     // Prevent page refresh-redirection
        const url = new URL(link);
        const contactId = url.searchParams.get('id');      
        
        loadContactDetails(appView, contactId);
    });

    appView.addEventListener("submit", handleNoteSubmit);






});

/*
    Function used to retrieve contact-details view, and query the database.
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
        view.dataset.contactId = data.contact.id;

        populateFields(view, data.contact);
        populateNotes(view, data.notes);

    } catch (error) {
        console.error(error) ;
        return;
    }    
}

function populateFields(container, data) {

    const fields = container.querySelectorAll('[data-field]');

    for (const field of fields) {
        const key = field.dataset.field;
        const format = field.dataset.format;
        let value = data[key]?? "";
        
        if (format === "date" || format === "datetime") {
        value = formatDate(value, format === "datetime");
        }
        
        field.textContent = value; 
    }
}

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

        // Set the machine-readable datetime attribute.
        if (note.created_at) {
            article.querySelector("time").dateTime =
                note.created_at.replace(" ", "T");
        }

        noteEntries.appendChild(article);
    }    
    
}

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

function formatDate(value, includeTime = false) {

    if (!value) return "";

    const date = new Date(value);

    const options =
    {
        year: "numeric",
        month: "long",
        day: "numeric"
    }

    if (includeTime) {
        options.hour = "numeric";
        options.minute = "2-digit";
        options.hour12 = true;
    }

    return date.toLocaleDateString('en-US', options);
}

async function handleNoteSubmit(event){
    const form = event.target;

    if (form.id !== "note-form") return;

    event.preventDefault();

    const view = form.closest("#contact-details");
    const contactId = view.dataset.contactId;
    const comment = form.querySelector("#comment");
    const button = form.querySelector("#btn-add-note");

    // Prevent duplicate submissions.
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

    let saved = false;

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

        saved = true;
        form.reset();


        // Repopulate notes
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
        // Re-enable access to button and comment box. 
        button.disabled = false;
        comment.readOnly = false;
    }

}
