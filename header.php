<?php
session_start();

header('Cache-Control: no-store');

if (empty($_SESSION['user_id'])) {
    header('Location: ./login.html');
    exit;
}

$isAdmin = ($_SESSION['role'] ?? '') === 'Admin';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dolphin CRM - New Contact</title>

    <link rel="stylesheet" href="./css/dashboard.css">
    <link rel="stylesheet" href="./css/contact.css">
</head>

<body>

    <!-- Navigation Bar -->
    <nav class="navbar">
        <div class="logo">
            <img src="./assets/Logo.PNG" alt="Dolphin Logo" class="logo-image">
            <span>Dolphin CRM</span>
        </div>
    </nav>

    <div class="layout-container">

        <!-- Sidebar -->
        <aside class="sidebar">
            <ul class="sidebar-menu">

                <li>
                    <a href="./index.php">
                        <img src="./crm-icons/home.svg" alt="" height="16">
                        Home
                    </a>
                </li>

                <li>
                    <a href="./header.php" class="active">
                        <img src="./crm-icons/user-circle.svg" alt="" height="16">
                        New Contact
                    </a>
                </li>

                <?php if ($isAdmin): ?>

                    <li>
                        <a href="#" id="users-btn">
                            <img src="./crm-icons/users.svg" alt="" height="16">
                            Users
                        </a>
                    </li>

                <?php endif; ?>

                <li>
                    <a href="#" id="logout-btn">
                        <img src="./crm-icons/logout.svg" alt="" height="16">
                        Logout
                    </a>
                </li>

            </ul>
        </aside>

        <!-- Main Content -->
        <main class="main-content" id="app-view">

            <h2 class="contact-page-title">New Contact</h2>

            <div class="contact-form-card">

                <form id="new-contact-form">

                    <div class="contact-form-grid">

                        <!-- Title -->
                        <div class="contact-field full-width">
                            <label for="title">Title</label>

                            <select id="title" name="title" class="title-select" required>
                                <option value="Mr">Mr</option>
                                <option value="Mrs">Mrs</option>
                                <option value="Miss">Miss</option>
                                <option value="Ms">Ms</option>
                                <option value="Dr">Dr</option>
                            </select>
                        </div>

                        <!-- First Name -->
                        <div class="contact-field">
                            <label for="firstname">First Name</label>

                            <input type="text" id="firstname" name="firstname" placeholder="Jane" required>
                        </div>

                        <!-- Last Name -->
                        <div class="contact-field">
                            <label for="lastname">Last Name</label>

                            <input type="text" id="lastname" name="lastname" placeholder="Doe" required>
                        </div>

                        <!-- Email -->
                        <div class="contact-field">
                            <label for="email">Email</label>

                            <input type="email" id="email" name="email" placeholder="something@example.com" required>
                        </div>

                        <!-- Telephone -->
                        <div class="contact-field">
                            <label for="telephone">Telephone</label>

                            <input type="tel" id="telephone" name="telephone">
                        </div>

                        <!-- Company -->
                        <div class="contact-field">
                            <label for="company">Company</label>

                            <input type="text" id="company" name="company">
                        </div>

                        <!-- Contact Type -->
                        <div class="contact-field">
                            <label for="type">Type</label>

                            <select id="type" name="type" required>
                                <option value="Sales Lead">Sales Lead</option>
                                <option value="Support">Support</option>
                            </select>
                        </div>

                        <!-- Assigned To -->
                        <div class="contact-field">
                            <label for="assigned_to">Assigned To</label>

                            <select id="assigned_to" name="assigned_to" required>
                                <option value="">Select a user</option>
                            </select>
                        </div>

                    </div>

                    <!-- Feedback Message -->
                    <p id="contact-message" role="status"></p>

                    <!-- Save Button -->
                    <div class="contact-form-footer">
                        <button type="submit" class="contact-save-btn">
                            Save
                        </button>
                    </div>

                </form>

            </div>

        </main>

    </div>

</body>

</html>
