<div class="top-header">
    <div class="header-left">
        <button class="menu-toggle" onclick="toggleSidebar()">
            <i class="fas fa-bars"></i>
        </button>
        <h2><?php echo ucfirst(str_replace('.php', '', basename($_SERVER['PHP_SELF']))); ?></h2>
    </div>
    
    <div class="header-right">
        <div class="admin-profile">
            <i class="fas fa-user-circle"></i>
            <span>Admin</span>
        </div>
    </div>
</div>
