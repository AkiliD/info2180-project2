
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

    <title>Dolphin CRM</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="./css/dashboard.css">
    <link rel="stylesheet" href="./css/user.css">
    <link rel="stylesheet" href="./css/new-user.css">
    <link rel="stylesheet" href="./css/contact.css">
    <link rel="stylesheet" href="./css/contact-page.css">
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
                    <a href="./index.php" class="active">
                        <img src="./crm-icons/home.svg" alt="" height="16">
                        Home
                    </a>
                </li>

                <li>
                    <a href="./header.php" id="new-contact-btn">
                        <img src="./crm-icons/user-circle.svg" alt="" height="16">
                        New Contact
                    </a>
                </li>

                <?php if ($isAdmin): ?>

                    <li>
                        <a href="#users" id="users-btn">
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

            <!-- Dashboard Header -->
            <div class="dashboard-header">
                <h1>Dashboard</h1>

                <button type="button" class="btn-add">
                    + Add Contact
                </button>
            </div>

            <!-- Card Container -->
            <div class="dashboard-card">

                <!-- Filter Bar -->
                <div class="filter-bar">

                    <span class="filter-label">

                        <svg width="14" height="14"
                             viewBox="0 0 24 24"
                             fill="currentColor"
                             aria-hidden="true">

                            <path d="M10 18h4v-2h-4v2zM3 6v2h18V6H3zm3 7h12v-2H6z" />

                        </svg>

                        Filter By:

                    </span>

                    <button type="button" class="filter-btn active">
                        All
                    </button>

                    <button type="button" class="filter-btn">
                        Sales Leads
                    </button>

                    <button type="button" class="filter-btn">
                        Support
                    </button>

                    <button type="button" class="filter-btn">
                        Assigned to me
                    </button>

                </div>

                <!-- Contacts Table -->
                <table class="contacts-table">

                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Company</th>
                            <th>Type</th>
                            <th></th>
                        </tr>
                    </thead>

                    <tbody>
                         <!-- TEMPORARY TEST DATA - Remove before final submission -->
                        <tr>
                            <td class="name">
                                <a href="?id=1" class="view-contact">Mr. Michael Scott</a>
                            </td>
                            <td>michael.scott@paper.co</td>
                            <td>The Paper Company</td>
                            <td><span class="badge badge-support">Support</span></td>
                            <td class="action">
                                <a href="?id=1" class="view-contact">View</a>
                            </td>
                        </tr>

                        <tr>
                            <td class="name">
                                <a href="?id=2" class="view-contact">Mr. Jim Halpert</a>
                            </td>
                            <td>jim.halpert@example.com</td>
                            <td>Dunder Mifflin</td>
                            <td><span class="badge badge-sales">Sales Lead</span></td>
                            <td class="action">
                                <a href="?id=2" class="view-contact">View</a>
                            </td>
                        </tr>

                        <tr>
                            <td class="name">
                                <a href="?id=3" class="view-contact">Mr. Dwight Schrute</a>
                            </td>
                            <td>dwight.schrute@example.com</td>
                            <td>Schrute Farms</td>
                            <td><span class="badge badge-support">Support</span></td>
                            <td class="action">
                                <a href="?id=3" class="view-contact">View</a>
                            </td>
                        </tr>
                        <!-- END TEMPORARY TEST DATA -->
                    </tbody>

                </table>

            </div>

        </main>

    </div>

    <!-- JavaScript Files -->
    <script src="./js/logout.js"></script>
    <script src="./js/dashboard.js"></script>
    <script src="./js/contact-details.js"></script>

</body>

</html>
