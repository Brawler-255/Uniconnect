<?php
$current = basename($_SERVER["PHP_SELF"]);
?>

<aside class="sidebar">

    <!-- BRAND -->
    <div class="brand">

        <img
            src="../images/Uniconnect.png"
            alt="UniConnect Logo"
            class="brand-logo"
        >

        <div class="brand-title">
            UniConnect
        </div>

        <div class="brand-subtitle">
            Administration
        </div>

    </div>


    <!-- NAVIGATION -->
    <nav class="nav">

        <!-- MAIN -->
        <div class="nav-section">
            MAIN
        </div>

        <a
            href="admin_dashboard.php"
            class="nav-link <?= $current === 'admin_dashboard.php' ? 'active' : '' ?>"
        >
            <span class="nav-icon">⌂</span>
            Dashboard
        </a>


        <!-- USER MANAGEMENT -->
        <div class="nav-section">
            USER MANAGEMENT
        </div>

        <a
            href="students.php"
            class="nav-link <?= $current === 'students.php' ? 'active' : '' ?>"
        >
            <span class="nav-icon">◉</span>
            Students
        </a>

        <a
            href="add_crs.php"
            class="nav-link <?= $current === 'add_crs.php' || $current === 'crs.php' ? 'active' : '' ?>"
        >
            <span class="nav-icon">◆</span>
            CRS
        </a>

        <a
            href="add_stationary.php"
            class="nav-link <?= $current === 'add_stationary.php' ? 'active' : '' ?>"
        >
            <span class="nav-icon">◆</span>
            Stationary Staff
        </a>


        <!-- ACADEMIC MANAGEMENT -->
        <div class="nav-section">
            ACADEMIC MANAGEMENT
        </div>

        <a
            href="academic_structure.php"
            class="nav-link <?= $current === 'academic_structure.php' ? 'active' : '' ?>"
        >
            <span class="nav-icon">🏛</span>
            Academic Structure
        </a>

        <a
            href="classes.php"
            class="nav-link <?= $current === 'classes.php' ? 'active' : '' ?>"
        >
            <span class="nav-icon">▤</span>
            Classes
        </a>

        <a
            href="lecturers.php"
            class="nav-link <?= $current === 'lecturers.php' ? 'active' : '' ?>"
        >
            <span class="nav-icon">◈</span>
            Lecturers
        </a>

        <a
            href="modules.php"
            class="nav-link <?= $current === 'modules.php' ? 'active' : '' ?>"
        >
            <span class="nav-icon">▣</span>
            Modules
        </a>

        <a
            href="timetable.php"
            class="nav-link <?= $current === 'timetable.php' ? 'active' : '' ?>"
        >
            <span class="nav-icon">🗓</span>
            Timetable
        </a>

        <a
            href="notes.php"
            class="nav-link <?= $current === 'notes.php' ? 'active' : '' ?>"
        >
            <span class="nav-icon">📝</span>
            Notes
        </a>

        <a
            href="venues.php"
            class="nav-link <?= $current === 'venues.php' ? 'active' : '' ?>"
        >
            <span class="nav-icon">📍</span>
            Venue Directory
        </a>

        <a
            href="announcements.php"
            class="nav-link <?= $current === 'announcements.php' ? 'active' : '' ?>"
        >
            <span class="nav-icon">📢</span>
            Announcements
        </a>


        <!-- FINANCE -->
        <div class="nav-section">
            FINANCE
        </div>

        <a
            href="payments.php"
            class="nav-link <?= $current === 'payments.php' ? 'active' : '' ?>"
        >
            <span class="nav-icon">◆</span>
            Payments
        </a>


        <!-- SERVICES -->
        <div class="nav-section">
            SERVICES
        </div>

        <a
            href="printing.php"
            class="nav-link <?= $current === 'printing.php' ? 'active' : '' ?>"
        >
            <span class="nav-icon">🖨</span>
            Printing Queue
        </a>


        <!-- COMMUNICATION -->
        <div class="nav-section">
            COMMUNICATION
        </div>

        <a
            href="feedback.php"
            class="nav-link <?= $current === 'feedback.php' ? 'active' : '' ?>"
        >
            <span class="nav-icon">✉</span>
            Feedback & Reports
        </a>


        <!-- SYSTEM -->
        <div class="nav-section">
            SYSTEM
        </div>

        <a
            href="../Admin/admin_logout.php"
            class="nav-link logout"
        >
            <span class="nav-icon">↪</span>
            Sign Out
        </a>

    </nav>

</aside>