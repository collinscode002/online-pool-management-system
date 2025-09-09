<?php
// player_sidebar.php
// Assumes a toggle button with id="toggleSidebarBtn" exists on each page.
// If not, remove the button block.

?>
<!-- ───────── Player Sidebar ───────── -->
<div class="sidebar">
    <!-- Logo -->
    <img src="images/logo.png" class="logo" alt="Logo">

    <!-- Panel title -->
    <h2>Player Panel</h2>

    <!-- Toggle button (optional) -->
    <button id="toggleSidebarBtn">Show Menu</button>

    <!-- Sidebar links -->
    <div id="sidebarLinks" class="sidebar-links">
        <a href="player_dashboard.php">Dashboard</a>
        <a href="view_tables.php">View Tables</a>
        <a href="my_bookings.php">My Bookings</a>
        <a href="make_payment.php">Make Payment</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<!-- Sidebar / toggle script (include once per page) -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    const toggleBtn   = document.getElementById('toggleSidebarBtn');
    const sidebarLinks= document.getElementById('sidebarLinks');
    if (toggleBtn && sidebarLinks){
        toggleBtn.addEventListener('click',()=>{
            const shown = sidebarLinks.style.display==='flex';
            sidebarLinks.style.display = shown ? 'none':'flex';
            toggleBtn.textContent      = shown ? 'Show Menu':'Hide Menu';
        });
    }
});
</script>
<!-- ─────────────────────────────────── -->
