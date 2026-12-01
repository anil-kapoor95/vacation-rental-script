<?php
$controller_name = $controller->_get->toString('controller');
$action_name = $controller->_get->toString('action');

// Dashboard
$isScriptDashboard = in_array($controller_name, array('pjAdmin')) && in_array($action_name, array('pjActionIndex'));

// Listings
$isScriptListings = in_array($controller_name, array('pjAdminListings'));

// Reservations
$isScriptReservations = in_array($controller_name, array('pjAdminReservations'));

// Vouchers
$isScriptVouchers = in_array($controller_name, array('pjAdminVouchers'));

// Owners
$isScriptOwners = in_array($controller_name, array('pjAdminOwners'));

// Settings
$isScriptOptionsController = in_array($controller_name, array('pjAdminOptions')) && !in_array($action_name, array('pjActionPreview', 'pjActionInstall', 'pjActionInstallJS', 'pjActionInstallPHP'));

$isScriptOptionsGeneral         = $isScriptOptionsController && in_array($action_name, array('pjActionIndex'));
$isScriptOptionsSubmissions         = $isScriptOptionsController && in_array($action_name, array('pjActionSubmissions'));
$isScriptOptionsMap         = $isScriptOptionsController && in_array($action_name, array('pjActionMapSettings'));
$isScriptPaymentsController = in_array($controller_name, array('pjPayments'));
$isScriptOptionsPaymentsReceived         = $isScriptOptionsController && in_array($action_name, array('pjActionPaymentsReceived'));
$isScriptOptionsNotifications         = $isScriptOptionsController && in_array($action_name, array('pjActionNotifications'));

// Types
$isScriptTypes = in_array($controller_name, array('pjAdminTypes'));

// Extras
$isScriptExtras = in_array($controller_name, array('pjAdminExtras'));

// User types
$isScriptUserTypes = in_array($controller_name, array('pjAdminUserTypes'));

// Rating types
$isScriptRatingTypes = in_array($controller_name, array('pjAdminRatingTypes'));

// Permissions - Dashboard
$hasAccessScriptDashboard = pjAuth::factory('pjAdmin', 'pjActionIndex')->hasAccess();

// Permissions - Listings
$hasAccessScriptListings          = pjAuth::factory('pjAdminListings')->hasAccess();

// Permissions - Reservations
$hasAccessScriptReservations          = pjAuth::factory('pjAdminReservations')->hasAccess();

// Permissions - Vouchers
$hasAccessScriptVouchers          = pjAuth::factory('pjAdminVouchers')->hasAccess();

// Permissions - Owners
$hasAccessScriptOwners          = pjAuth::factory('pjAdminOwners')->hasAccess();

// Permissions - Settings
$hasAccessScriptOptions                 = pjAuth::factory('pjAdminOptions')->hasAccess();
$hasAccessScriptOptionsGeneral          = pjAuth::factory('pjAdminOptions', 'pjActionIndex')->hasAccess();
$hasAccessScriptOptionsSubmissions          = pjAuth::factory('pjAdminOptions', 'pjActionSubmissions')->hasAccess();
$hasAccessScriptOptionsMap          = pjAuth::factory('pjAdminOptions', 'pjActionMapSettings')->hasAccess();
$hasAccessScriptPayments = pjAuth::factory('pjPayments', 'pjActionIndex')->hasAccess();
$hasAccessScriptOptionsPaymentsReceived          = pjAuth::factory('pjAdminOptions', 'pjActionPaymentsReceived')->hasAccess();
$hasAccessScriptOptionsNotifications          = pjAuth::factory('pjAdminOptions', 'pjActionNotifications')->hasAccess();

// Permissions - Types
$hasAccessScriptTypes          = pjAuth::factory('pjAdminTypes', 'pjActionIndex')->hasAccess();

// Permissions - Extras
$hasAccessScriptExtras          = pjAuth::factory('pjAdminExtras', 'pjActionIndex')->hasAccess();

// Permissions - User types
$hasAccessScriptUserTypes          = pjAuth::factory('pjAdminUserTypes', 'pjActionIndex')->hasAccess();

// Permissions - rating types
$hasAccessScriptRatingTypes          = pjAuth::factory('pjAdminRatingTypes', 'pjActionIndex')->hasAccess();
?>

<?php if ($hasAccessScriptDashboard): ?>
    <li<?php echo $isScriptDashboard ? ' class="active"' : NULL; ?>>
        <a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=pjAdmin&amp;action=pjActionIndex"><i class="fa fa-th-large"></i> <span class="nav-label"><?php __('plugin_base_menu_dashboard');?></span></a>
    </li>
<?php endif; ?>

<?php if ($hasAccessScriptListings): ?>
    <li<?php echo $isScriptListings ? ' class="active"' : NULL; ?>>
        <a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=pjAdminListings&amp;action=pjActionIndex"><i class="fa fa-building"></i> <span class="nav-label"><?php __('menuProperties');?></span></a>
    </li>
<?php endif; ?>

<?php if ($hasAccessScriptReservations): ?>
    <li<?php echo $isScriptReservations ? ' class="active"' : NULL; ?>>
        <a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=pjAdminReservations&amp;action=pjActionIndex"><i class="fa fa-list"></i> <span class="nav-label"><?php __('menuReservations');?></span></a>
    </li>
<?php endif; ?>

<?php if ($hasAccessScriptVouchers): ?>
    <li<?php echo $isScriptVouchers ? ' class="active"' : NULL; ?>>
        <a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=pjAdminVouchers&amp;action=pjActionIndex"><i class="fa fa-tags"></i> <span class="nav-label"><?php __('menuVouchers');?></span></a>
    </li>
<?php endif; ?>

<?php if ($hasAccessScriptOwners): ?>
    <li<?php echo $isScriptOwners ? ' class="active"' : NULL; ?>>
        <a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=pjAdminOwners&amp;action=pjActionIndex"><i class="fa fa-user"></i> <span class="nav-label"><?php __('menuOwners');?></span></a>
    </li>
<?php endif; ?>

<?php if ($hasAccessScriptOptions || $hasAccessScriptTypes || $hasAccessScriptExtras || $hasAccessScriptRatingTypes || $hasAccessScriptUserTypes || $hasAccessScriptPayments): ?>
    <li<?php echo $isScriptOptionsController || $isScriptTypes || $isScriptExtras || $isScriptRatingTypes || $isScriptUserTypes || $isScriptPaymentsController? ' class="active"' : NULL; ?>>
        <a href="#"><i class="fa fa-cogs"></i> <span class="nav-label"><?php __('menuOptions');?></span><span class="fa arrow"></span></a>
        <ul class="nav nav-second-level collapse">
            <?php if ($hasAccessScriptOptionsGeneral): ?>
                <li<?php echo $isScriptOptionsGeneral ? ' class="active"' : NULL; ?>><a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=pjAdminOptions&amp;action=pjActionIndex"><?php __('menuGeneral');?></a></li>
            <?php endif; ?>

            <?php if ($hasAccessScriptOptionsSubmissions): ?>
                <li<?php echo $isScriptOptionsSubmissions ? ' class="active"' : NULL; ?>><a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=pjAdminOptions&amp;action=pjActionSubmissions"><?php __('menuProperty');?></a></li>
            <?php endif; ?>
            
            <?php if ($hasAccessScriptPayments): ?>
                <li<?php echo $isScriptPaymentsController ? ' class="active"' : NULL; ?>><a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=pjPayments&amp;action=pjActionIndex"><?php __('menuPayments');?></a></li>
            <?php endif; ?>
            
            <?php if ($hasAccessScriptOptionsPaymentsReceived): ?>
                <li<?php echo $isScriptOptionsPaymentsReceived ? ' class="active"' : NULL; ?>><a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=pjAdminOptions&amp;action=pjActionPaymentsReceived"><?php __('menuPaymentsReceived');?></a></li>
            <?php endif; ?>
            
            <?php if ($hasAccessScriptOptionsNotifications): ?>
                <li<?php echo $isScriptOptionsNotifications ? ' class="active"' : NULL; ?>><a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=pjAdminOptions&amp;action=pjActionNotifications"><?php __('menuNotifications');?></a></li>
            <?php endif; ?>
            
            <?php if ($hasAccessScriptTypes): ?>
                <li<?php echo $isScriptTypes ? ' class="active"' : NULL; ?>><a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=pjAdminTypes&amp;action=pjActionIndex"><?php __('menuTypes');?></a></li>
            <?php endif; ?>
            
            <?php if ($hasAccessScriptExtras): ?>
                <li<?php echo $isScriptExtras ? ' class="active"' : NULL; ?>><a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=pjAdminExtras&amp;action=pjActionIndex"><?php __('menuExtras');?></a></li>
            <?php endif; ?>
            
            <?php if ($hasAccessScriptRatingTypes): ?>
                <li<?php echo $isScriptRatingTypes ? ' class="active"' : NULL; ?>><a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=pjAdminRatingTypes&amp;action=pjActionIndex"><?php __('menuRatingCriteria');?></a></li>
            <?php endif; ?>
            
            <?php if ($hasAccessScriptUserTypes): ?>
                <li<?php echo $isScriptUserTypes ? ' class="active"' : NULL; ?>><a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=pjAdminUserTypes&amp;action=pjActionIndex"><?php __('menuUserTypes');?></a></li>
            <?php endif; ?>
            
            <?php if ($hasAccessScriptOptionsMap): ?>
                <li<?php echo $isScriptOptionsMap ? ' class="active"' : NULL; ?>><a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=pjAdminOptions&amp;action=pjActionMapSettings"><?php __('menuMap');?></a></li>
            <?php endif; ?>
        </ul>
    </li>
<?php endif; ?>