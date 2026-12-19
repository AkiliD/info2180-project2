<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dolphin CRM - Contact Details</title>
    <link href="/info2180-project2/css/contact-page.css" rel="stylesheet"/> 
</head>
<body>
    <?php
        include "./page-templates/header-nav.html"
    ?>
        <section id="app-area">
            <!-- Section to display client name and entry timestamp data + buttons to assign and switch sales rep. -->
            <div class="top-row">
                <img src="./icons/user-circle.svg" width="50" alt="">
                <div class="record-info">
                    <h2 id="client-name">Mr. Michael Scott</h2>
                    <p id="created-by" class="timestamp-data">Created on November 9, 2022 by David Wallace</p>
                    <p id="modified-by" class="timestamp-data">Updated on November 13, 2022</p>
                </div>
                <div class="assign-buttons">
                    <button type="button" id="btn-assign-to-me">Assign to me</button>
                    <button type="button" id="btn-switch-type">Switch to Sales Lead</button>
                </div>               
            </div>
            <!-- Section to display client contact information: Email, Company, Telephone, Assigned To -->
            <dl id="contact-info" class="card">
                <div class="contact-details">
                    <dt>Email</dt>
                    <dd id="contact-email">michael.scott@paper.co</dd>
                </div>

                <div class="contact-details">
                    <dt>Telephone</dt>
                    <dd id="contact-telephone">876-999-9999</dd>
                </div>

                <div class="contact-details">
                    <dt>Company</dt>
                    <dd id="contact-company">The Paper Company</dd>
                </div>

                <div class="contact-details">
                    <dt>Assigned To</dt>
                    <dd id="contact-assigned-to">Jen Levinson</dd>
                </div>

            </dl>
            <!-- Section to display previously entered notes. Contains three areas per note: user who entered, message and datetime entered. -->
            <div id="notes" class="card">
                <h3 id="notes-header"> <img src="./icons/notes.svg" width="15" alt=""> Notes </h3>

                <div id="note-entries">
                    <article class="note-entry">
                        <h4 class="author">Jon Doe</h4>
                        <p>
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.
                        </p>
                        <time datetime="2026-12-16T10:30:00">
                            December 16, 2026 at 10:30 AM
                        </time>
                    </article>
                    <article class="note-entry">
                        <h4 class="author">Jane Doe</h4>
                        <p>
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.
                        </p>
                        <time datetime="2026-12-16T10:30:00">
                            December 16, 2026 at 10:30 AM
                        </time>
                    </article>
                </div>

                <!-- Section a form which permits posting of notes. -->            
                <form id="note-form" action="./api/add_note.php" method="post">
                    <label for="comment">
                            Add a note about <span id="form-label-client-fname">Michael</span>
                    </label>    
                    <textarea id="comment" name="comment" placeholder="Enter details here" rows="4" required></textarea>
                    <button type="submit">Add Note</button>
                </form>
            </div>

        </section>
    </main>    
</body>
</html>