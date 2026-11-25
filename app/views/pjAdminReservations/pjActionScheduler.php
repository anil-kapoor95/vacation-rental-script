<div class="row wrapper border-bottom white-bg page-heading">
    <div class="col-sm-12">
        <div class="row">
            <div class="col-sm-10">
                <h2><?php __('infoSchedulerTitle')?></h2>
            </div>
        </div><!-- /.row -->

        <p class="m-b-none"><i class="fa fa-info-circle"></i> <?php __('infoSchedulerDesc')?></p>
    </div><!-- /.col-md-12 -->
</div>

<div class="wrapper wrapper-content animated fadeInRight">
    <div class="tabs-container tabs-reservations m-b-lg">
    	
        <ul class="nav nav-tabs" role="tablist">
            <li role="presentation"><a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=pjAdminReservations&amp;action=pjActionIndex"><?php __('tabReservations'); ?></a></li>
            <li role="presentation" class="active"><a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=pjAdminReservations&amp;action=pjActionScheduler"><?php __('tabAvailability'); ?></a></li>
            <li role="presentation"><a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=pjAdminReservations&amp;action=pjActionExport"><?php __('tabExport'); ?></a></li>
        </ul>
		
        <div class="tab-content">
            <div role="tabpanel" class="tab-pane active" id="schedule">
                <div class="panel-body">
                    <form id="frmScheduler"  action="#">
                    </form>
                </div><!-- /.panel-body -->
            </div><!-- /.tab-pane -->
            
        </div><!-- /.tab-content -->
    </div><!-- /.tabs-container tabs-reservations m-b-lg -->
</div><!-- /.wrapper wrapper-content animated fadeInRight -->

<script type="text/javascript">

var myLabel = myLabel || {};
myLabel.choose = <?php x__encode('lblChoose'); ?>;
myLabel.property = <?php x__encode('lblListingProperty'); ?>;
myLabel.uuid = <?php x__encode('res_uuid', true); ?>;
myLabel.date_from = <?php x__encode('res_date_from', true); ?>;
myLabel.date_to = <?php x__encode('res_date_to', true); ?>;
myLabel.date_fromto = <?php x__encode('res_date_fromto', true); ?>;
myLabel.name_email = <?php x__encode('res_name_email', true); ?>;
myLabel.nights = <?php x__encode('res_nights', true); ?>;
myLabel.listing = <?php x__encode('lblReservationListing', true); ?>;
myLabel.btn_continue = <?php x__encode('btnContinue', true); ?>;
myLabel.btn_cancel = <?php x__encode('btnCancel', true); ?>;
myLabel.delete_selected = <?php x__encode('vr_delete_selected', true); ?>;
myLabel.delete_confirmation = <?php x__encode('vr_delete_confirmation', true); ?>;
myLabel.status = <?php x__encode('lblStatus', true); ?>;
myLabel.pending = <?php x__encode('reservation_statuses_ARRAY_Pending'); ?>;
myLabel.confirmed = <?php x__encode('reservation_statuses_ARRAY_Confirmed'); ?>;
myLabel.cancelled = <?php x__encode('reservation_statuses_ARRAY_Cancelled'); ?>;
</script>