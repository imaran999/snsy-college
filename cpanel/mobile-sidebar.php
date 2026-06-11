<!-- Mobile Header -->
<?php require_once 'function.php'; ?>
<header class="mobile-header">
    <div class="header-container">
        <a href="index.php" class="logo-text">SNSY ADMIN PANEL</a>
        
    </div>
</header>

<!-- Sidebar Navigation - Desktop -->
<aside class="sidebar" id="sidebar">
    <ul>
        <?php foreach (getMenuItems() as $url => $item): ?>
            <li class="<?php echo basename($_SERVER['PHP_SELF']) === $url ? 'active' : ''; ?>">
                <a href="<?php echo $url; ?>"><i class="<?php echo $item['icon']; ?>"></i> <?php echo $item['text']; ?></a>
            </li>
        <?php endforeach; ?>
        <div style="border: 1px solid rgb(236, 236, 236);"></div>
    </ul>
</aside>