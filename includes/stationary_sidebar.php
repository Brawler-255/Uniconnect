<?php
$current = basename($_SERVER["PHP_SELF"]);
?>
<aside class="stn-sidebar">
    <div class="stn-brand">
        <img src="../images/Uniconnect.png" alt="UniConnect Logo" class="stn-brand-logo">
        <div class="stn-brand-name">UniConnect</div>
        <div class="stn-brand-subtitle">Stationary</div>
    </div>

    <nav class="stn-nav">
        <a href="stationary_dashboard.php" class="stn-nav-link <?= $current === 'stationary_dashboard.php' ? 'active' : '' ?>">
            <span class="stn-nav-icon">⌂</span> Printing Queue
        </a>

        <div class="stn-sidebar-footer">
            <a href="../php/logout.php" class="stn-logout">
                <span>↪</span> Sign Out
            </a>
        </div>
    </nav>
</aside>
