<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<aside class="crs-sidebar">

    <div class="crs-brand">

        <div class="crs-logo">
            <img src="../images/Uniconnect.png" alt="UniConnect">
        </div>

        <div>
            <div class="crs-brand-title">
                UniConnect
            </div>

            <div class="crs-brand-subtitle">
                CRS Portal
            </div>
        </div>

    </div>


    <div class="crs-profile">

        <div class="crs-profile-avatar">
            <?= strtoupper(substr($crs_name ?? 'C', 0, 1)) ?>
        </div>

        <div class="crs-profile-info">

            <strong>
                <?= htmlspecialchars($crs_name ?? 'CRS') ?>
            </strong>

            <span>
                Course Representative
            </span>

        </div>

    </div>


    <nav class="crs-nav">

        <div class="crs-nav-section">
            MAIN
        </div>

        <a href="../Cr/cr_dashboard.php"
           class="crs-nav-link">

            <span class="crs-nav-icon">⌂</span>
            Dashboard

        </a>


        <div class="crs-nav-section">
            ACADEMIC
        </div>

        <a href="../Cr/class_students.php"
           class="crs-nav-link">

            <span class="crs-nav-icon">👥</span>
            Students

        </a>

        <a href="../Cr/notes.php"
           class="crs-nav-link">

            <span class="crs-nav-icon">📝</span>
            Notes

        </a>
    <a href="../Cr/modules.php"
           class="crs-nav-link">

            <span class="crs-nav-icon">📘</span>
            Modules

        </a>
    <a href="../Cr/timetable.php"
           class="crs-nav-link">

            <span class="crs-nav-icon">📅</span>
            Timetable

        </a>

        <a href="../Cr/announcements.php"
           class="crs-nav-link">

            <span class="crs-nav-icon">📢</span>
            Announcements

        </a>

        <a href="../Cr/printing.php"
           class="crs-nav-link">

            <span class="crs-nav-icon">🖨</span>
            Printing

        </a>


        <div class="crs-nav-section">
            COMMUNICATION
        </div>

        <a href="../Cr/feedback.php"
           class="crs-nav-link">

            <span class="crs-nav-icon">💬</span>
            Feedback

        </a>
<a href="../Cr/profile.php" class="crs-nav-link">
            <span class="crs-nav-icon">👤</span>
            Profile
        </a>

        <div class="crs-sidebar-footer">

            <a href="../php/logout.php"
               class="crs-logout">

                <span>↪</span>
                Sign Out

            </a>

        </div>

    </nav>

</aside>