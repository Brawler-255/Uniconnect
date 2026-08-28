<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>

<aside class="sidebar">
    <div class="brand">
        <img src="../images/Uniconnect.png" alt="UniConnect Logo" class="brand-logo">
        <div class="brand-name">UniConnect</div>
        <div class="brand-subtitle">Student Portal</div>
    </div>

    <button type="button" class="sidebar-toggle" data-sidebar-toggle>☰ Menu</button>

    <nav class="nav">
        <a href="student_dashboard.php" class="nav-link <?= $current_page === 'student_dashboard.php' ? 'active' : '' ?>">Overview</a>
        <a href="timetable.php" class="nav-link <?= $current_page === 'timetable.php' ? 'active' : '' ?>">Timetable</a>
        <a href="notes.php" class="nav-link <?= $current_page === 'notes.php' ? 'active' : '' ?>">Notes</a>
        <a href="announcements.php" class="nav-link <?= $current_page === 'announcements.php' ? 'active' : '' ?>">Announcements</a>
        <a href="printing.php" class="nav-link <?= $current_page === 'printing.php' ? 'active' : '' ?>">Printing</a>
        <a href="feedback.php" class="nav-link <?= $current_page === 'feedback.php' ? 'active' : '' ?>">Feedback / Reports</a>
        <a href="../php/logout.php" class="nav-link logout">Sign out</a>
    </nav>
</aside>
