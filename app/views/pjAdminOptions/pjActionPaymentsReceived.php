<div class="row wrapper border-bottom white-bg page-heading">
    <div class="col-sm-12">
        <div class="row">
            <div class="col-sm-10">
                <h2><?php __('infoPaymentsReceivedTitle'); ?></h2>
            </div>
        </div><!-- /.row -->

        <p class="m-b-none"><i class="fa fa-info-circle"></i> <?php __('infoPaymentsReceivedDesc');?></p>
    </div><!-- /.col-md-12 -->
</div>

<div class="wrapper wrapper-content animated fadeInRight">
	
    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-content">
                    <div class="row m-b-md">
                        <div class="col-md-4 col-sm-5">
                            <form action="" method="get" class="form-horizontal frm-filter">
                                <div class="input-group">
                                    <input placeholder="<?php __('plugin_base_btn_search', false, true); ?>" class="form-control" type="text" name="q">

                                    <div class="input-group-btn">
                                        <button class="btn btn-primary" type="submit">
                                            <i class="fa fa-search"></i>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div><!-- /.col-md-3 -->

                        <div class="col-lg-8 col-md-8 col-sm-7 text-right">
							<div class="btn-group" role="group" aria-label="...">
								<button class="btn btn-primary btn-all" type="button"><span class="p-w-xs"><?php __('lblAll'); ?></span></button>
								<button class="btn btn-white btn-filter" type="button" data-column="status" data-value="paid"><i class="fa fa-check m-r-xs"></i><?php __('payment_statuses_ARRAY_paid'); ?></button>
								<button class="btn btn-white btn-filter" type="button" data-column="status" data-value="not_paid"><i class="fa fa-times m-r-xs"></i><?php __('payment_statuses_ARRAY_not_paid'); ?></button>
							</div>
						</div>
                    </div>

                    <div id="payments_received_grid"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
var pjGrid = pjGrid || {};
pjGrid.hasAccessUpdate = <?php echo pjAuth::factory('pjAdminOptions', 'pjActionUpdatePaymentsReceived')->hasAccess() ? 'true' : 'false';?>;
pjGrid.hasAccessDeleteSingle = <?php echo pjAuth::factory('pjAdminOptions', 'pjActionDeletePaymentReceived')->hasAccess() ? 'true' : 'false';?>;
pjGrid.hasAccessDeleteMulti = <?php echo pjAuth::factory('pjAdminOptions', 'pjActionDeletePaymentReceivedBulk')->hasAccess() ? 'true' : 'false';?>;
var myLabel = myLabel || {};
myLabel.date_time = <?php x__encode('lblReviewDateTime'); ?>;
myLabel.property = <?php x__encode('lblListingProperty'); ?>;
myLabel.period = <?php x__encode('listing_payment_period'); ?>;
myLabel.price = <?php x__encode('listing_payment_price'); ?>;
myLabel.payment_method = <?php x__encode('listing_payment_payment_method'); ?>;
myLabel.status = <?php x__encode('plugin_base_status'); ?>;
myLabel.paid = <?php x__encode('payment_statuses_ARRAY_paid'); ?>;
myLabel.not_paid = <?php x__encode('payment_statuses_ARRAY_not_paid'); ?>;
myLabel.delete_selected = <?php x__encode('plugin_base_delete_selected'); ?>;
myLabel.delete_confirmation = <?php x__encode('plugin_base_delete_confirmation'); ?>;
</script>