<!-- Bottom Navigation - Mobile -->
<?php require_once 'function.php'; ?>
<nav class="bottom-nav">
    <?php foreach (getMobileNavItems() as $url => $item): ?>
        <?php if ($url === 'mobileMenu'): ?>
            <a href="#" class="nav-item" id="mobileMenuButton">
                <i class="<?php echo $item['icon']; ?>"></i>
                <span><?php echo $item['text']; ?></span>
            </a>
        <?php else: ?>
            <a href="<?php echo $url; ?>" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) === $url ? 'active' : ''; ?>">
                <i class="<?php echo $item['icon']; ?>"></i>
                <span><?php echo $item['text']; ?></span>
            </a>
        <?php endif; ?>
    <?php endforeach; ?>
</nav>

<!-- Mobile Menu (Hidden by default) -->
<div class="mobile-menu" id="mobileMenu">
    <div class="mobile-menu-header">
        <h3>Menu</h3>
        <button class="close-menu" id="closeMenu">
            <i class="fas fa-times"></i>
        </button>
    </div>
    <ul>
        <?php foreach (getMenuItems() as $url => $item): ?>
            <li class="<?php echo basename($_SERVER['PHP_SELF']) === $url ? 'active' : ''; ?>">
                <a href="<?php echo $url; ?>"><i class="<?php echo $item['icon']; ?>"></i> <?php echo $item['text']; ?></a>
            </li>
        <?php endforeach; ?>
    </ul>
</div>