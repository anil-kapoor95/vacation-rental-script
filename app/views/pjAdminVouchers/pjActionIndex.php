<?php
$is_admin = !$controller->isOwner();
?>
<div class="row wrapper border-bottom white-bg page-heading">
    <div class="col-sm-12">
        <div class="row">
            <div class="col-sm-10">
                <h2><?php __('infobVouchersTitle'); ?></h2>
            </div>
        </div><!-- /.row -->

        <p class="m-b-none"><i class="fa fa-info-circle"></i> <?php __('infobVouchersDesc');?></p>
    </div><!-- /.col-md-12 -->
</div>

<div class="wrapper wrapper-content animated fadeInRight">
	<?php
	$error_code = $controller->_get->toString('err');
	if (!empty($error_code))
    {
    	$titles = __('error_titles', true);
    	$bodies = __('error_bodies', true);
    	switch (true)
    	{
    		case in_array($error_code, array('AV01', 'AV03')):
    			?>
    			<div class="alert alert-success">
    				<i class="fa fa-check m-r-xs"></i>
    				<strong><?php echo @$titles[$error_code]; ?></strong>
    				<?php echo @$bodies[$error_code]?>
    			</div>
    			<?php 
    			break;
            case in_array($error_code, array('AV04', 'AV08')):	
    			?>
    			<div class="alert alert-danger">
    				<i class="fa fa-exclamation-triangle m-r-xs"></i>
    				<strong><?php echo @$titles[$error_code]; ?></strong>
    				<?php echo @$bodies[$error_code]?>
    			</div>
    			<?php
    			break;
    	}
    }
    ?>
    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-content">
                    <?php include dirname(__FILE__) . '/elements/palette.php'; ?>
                    <style type="text/css">
                    .vch-toolbar .form-control, .vch-toolbar .btn { height: 34px; }
                    .vch-toolbar select.form-control { padding-top: 6px; padding-bottom: 6px; }
                    .vch-toolbar .btn { white-space: nowrap; }
                    .vch-toolbar .vch-col { margin-bottom: 10px; }
                    .vch-toolbar .frm-filter { margin: 0; }
                    .vch-toolbar .frm-filter .input-group { width: 100%; }
                    @media (max-width: 767px) { .vch-toolbar .text-right { text-align: left; } }
                    .vch-code-chip { display: inline-flex; align-items: center; gap: 6px; font-weight: 700; letter-spacing: .05em; color: var(--vch-b); background: var(--vch-tint); border: 1px solid var(--vch-tint-bd); border-radius: 6px; padding: 3px 10px; white-space: nowrap; }
                    .vch-code-chip .fa { color: var(--vch-b); }
                    .vch-prop-chip { display: inline-block; margin: 2px 4px 2px 0; padding: 2px 9px; font-size: 12px; color: #4b5b52; background: #f3f5f4; border: 1px solid #e3e8e5; border-radius: 12px; }
                    .vch-disc-badge { display: inline-block; font-weight: 700; color: #7a4b00; background: #fff4dc; border: 1px solid #f3dca4; border-radius: 6px; padding: 2px 9px; white-space: nowrap; }
                    .vch-valid-text { color: #6a746e; white-space: nowrap; }
                    .vch-valid-text .fa { margin-right: 4px; color: #9aa6a0; }
                    </style>
                    <div class="vch-toolbar">
                        <div class="row">
                            <div class="col-sm-6 vch-col">
                            <?php 
                            if(pjAuth::factory('pjAdminVouchers', 'pjActionCreate')->hasAccess())
                            {
                            	?>
                                <a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=pjAdminVouchers&amp;action=pjActionCreate" class="btn btn-primary"><i class="fa fa-plus"></i> <?php __('btnAddVoucher'); ?></a>
                                <?php 
                            }
                            ?>
                            </div>
                            <div class="col-sm-6 vch-col text-right">
                                <div class="btn-group" role="group">
                                    <button type="button" class="btn btn-primary btn-all active"><?php __('plugin_base_lbl_all');?></button>
                                    <button type="button" class="btn btn-default btn-filter" data-column="status" data-value="T"><i class="fa fa-check"></i> <?php __('plugin_base_filter_ARRAY_active'); ?></button>
                                    <button type="button" class="btn btn-default btn-filter" data-column="status" data-value="F"><i class="fa fa-times"></i> <?php __('plugin_base_filter_ARRAY_inactive'); ?></button>
                                </div>
                            </div>
                        </div>
                        <div class="row m-b-md">
                            <div class="<?php echo $is_admin ? 'col-md-4' : 'col-md-6'; ?> col-sm-12 vch-col">
                                <form action="" method="get" class="form-horizontal frm-filter">
                                    <div class="input-group">
                                        <input type="text" name="q" placeholder="<?php __('plugin_base_btn_search', false, true); ?>" class="form-control">
                                        <div class="input-group-btn">
                                            <button class="btn btn-primary" type="submit">
                                                <i class="fa fa-search"></i>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <div class="<?php echo $is_admin ? 'col-md-4' : 'col-md-6'; ?> col-sm-6 vch-col">
                                <select id="filter_listing_id" class="form-control">
                                    <option value=""><?php __('lblVoucherAllProperties'); ?></option>
                                    <?php foreach ($tpl['listing_arr'] as $l) { ?>
                                        <option value="<?php echo (int) $l['id']; ?>"><?php echo pjSanitize::html(stripslashes($l['title'])); ?><?php echo !empty($l['listing_refid']) ? ' (' . pjSanitize::html($l['listing_refid']) . ')' : ''; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                            <?php if ($is_admin) { ?>
                            <div class="col-md-4 col-sm-6 vch-col">
                                <select id="filter_owner_id" class="form-control">
                                    <option value=""><?php __('lblVoucherAllOwners'); ?></option>
                                    <?php foreach ($tpl['owner_arr'] as $oid => $oname) { ?>
                                        <option value="<?php echo (int) $oid; ?>"><?php echo pjSanitize::html($oname); ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                            <?php } ?>
                        </div>
                    </div>
                    <div id="grid"></div>
                </div>
            </div>
        </div><!-- /.col-lg-12 -->
    </div><!-- /.row -->
</div>

<script type="text/javascript">
var pjGrid = pjGrid || {};
pjGrid.is_admin = <?php echo $is_admin ? 'true' : 'false'; ?>;
pjGrid.has_update = <?php echo pjAuth::factory('pjAdminVouchers', 'pjActionUpdate')->hasAccess() ? 'true' : 'false'; ?>;
pjGrid.has_delete = <?php echo pjAuth::factory('pjAdminVouchers', 'pjActionDeleteVoucher')->hasAccess() ? 'true' : 'false'; ?>;
pjGrid.has_delete_bulk = <?php echo pjAuth::factory('pjAdminVouchers', 'pjActionDeleteVoucherBulk')->hasAccess() ? 'true' : 'false'; ?>;
var myLabel = myLabel || {};
myLabel.code = <?php x__encode('lblVoucherCode'); ?>;
myLabel.property = <?php x__encode('lblVoucherProperty'); ?>;
myLabel.owner = <?php x__encode('lblVoucherOwner'); ?>;
myLabel.discount = <?php x__encode('lblVoucherDiscount'); ?>;
myLabel.validity = <?php x__encode('lblVoucherValidity'); ?>;
myLabel.used = <?php x__encode('lblVoucherUsed'); ?>;
myLabel.status = <?php x__encode('plugin_base_status'); ?>;
myLabel.active = <?php x__encode('plugin_base_filter_ARRAY_active'); ?>;
myLabel.inactive = <?php x__encode('plugin_base_filter_ARRAY_inactive'); ?>;
myLabel.revert_status = <?php x__encode('plugin_base_revert_status'); ?>;
myLabel.delete_selected = <?php x__encode('plugin_base_delete_selected'); ?>;
myLabel.delete_confirmation = <?php x__encode('plugin_base_delete_confirmation'); ?>;
</script>
