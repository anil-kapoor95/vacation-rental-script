<?php
$controller_name = $controller->_get->toString('controller');
$action_name = $controller->_get->toString('action');

$isScriptPreview = $controller_name == 'pjAdminOptions' && $action_name == 'pjActionPreview';
$isScriptInstall = $controller_name == 'pjAdminOptions' && ($action_name == 'pjActionInstallJS' || $action_name == 'pjActionInstallPHP');

$hasAccessScriptPreview = pjAuth::factory('pjAdminOptions', 'pjActionPreview')->hasAccess();
$hasAccessScriptInstall = pjAuth::factory('pjAdminOptions', 'pjActionInstall')->hasAccess();
?>
<?php if ($hasAccessScriptPreview): ?>
    <li<?php echo $isScriptPreview ? ' class="active"' : NULL; ?>>
        <a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=pjAdminOptions&amp;action=pjActionPreview"><i class="fa fa-eye"></i> <span class="nav-label"><?php __('menuPreview');?></span></a>
    </li>
<?php endif; ?>

<?php if ($hasAccessScriptInstall): ?>
    <li<?php echo $isScriptInstall ? ' class="active"' : NULL; ?>>
         <a href="#"><i class="fa fa-code"></i> <span class="nav-label"><?php __('menuInstall');?></span><span class="fa arrow"></span></a>
        <ul class="nav nav-second-level collapse">
            <li<?php echo $action_name == 'pjActionInstallJS' ? ' class="active"' : NULL; ?>><a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=pjAdminOptions&amp;action=pjActionInstallJS"><?php __('menuJSCode');?></a></li>
            <li<?php echo $action_name == 'pjActionInstallPHP' ? ' class="active"' : NULL; ?>><a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=pjAdminOptions&amp;action=pjActionInstallPHP"><?php __('menuPHPIncludedCode');?></a></li>
        </ul>
    </li>
<?php endif; ?>
