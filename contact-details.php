<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dolphin CRM - Contact Details</title>
    <link href="/info2180-project2/style.css" rel="stylesheet"/> 
</head>
<body>
    <?php
        include "./page-templates/header-nav.html"
    ?>
        <section id="app-area">
            <!-- Section to display client name and entry timestamp data + buttons to assign and switch sales rep. -->
            <div class="top-row">
                <img src="">
                <h2 class="" id="client-name"></h2>
                <p id="created-by" class="timestamp-data"></p>
                <p id="modified-by" class="timestamp-data"></p>
            </div>
            <!-- Section to display client contact information: Email, Company, Telephone, Assigned To -->
            <div id="contact-info">

            </div>
            <!-- Section to display previously entered notes. Contains three areas per note: user who entered, message and datetime entered. -->
            <div id="notes">
                <div id="notes-header"> <img src=""> <span Notes> </div>
            </div>

            <!-- Section to display previously entered notes. Contains three areas per note: user who entered, message and datetime entered. -->            
            <form>
                <div> <label for="comment">
                    Add a note about <span id="client-fname">
                </label>
                </div>
                <div>
                    <input type=text id="comment" name="comment" placeholder="Enter details here">
                </div>
            </form>

        </section>
    </main>    
</body>
</html>