<div class="row wrapper border-bottom white-bg page-heading">
    <div class="col-sm-12">
        <div class="row">
            <div class="col-lg-9 col-md-8 col-sm-6">
                <h2><?php __('infoUpdatePropertyTitle');?></h2>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 btn-group-languages">
                <?php if ($tpl['is_flag_ready']) : ?>
				<div class="multilang"></div>
				<?php endif; ?>
        	</div>
        </div><!-- /.row -->

        <p class="m-b-none"><i class="fa fa-info-circle"></i> <?php __('infoUpdatePropertyDesc');?></p>
    </div><!-- /.col-md-12 -->
</div>
<?php
$titles = __('error_titles', true);
$bodies = __('error_bodies', true);

$months = __('months', true);
ksort($months);
$short_days = __('short_days', true);
?>
<div class="wrapper wrapper-content animated fadeInRight">
	<div class="row">
		<div class="col-lg-12">
			<?php include dirname(__FILE__) . '/../pjAdmin/elements/val_alert.php'; ?>
			<?php
        	$error_code = $controller->_get->toString('err');
        	if (!empty($error_code))
        	{
        		switch (true)
        		{
        			case in_array($error_code, array('AL01', 'AL03')):
        				?>
        				<div class="alert alert-success">
        					<i class="fa fa-check m-r-xs"></i>
        					<strong><?php echo @$titles[$error_code]; ?></strong>
        					<?php echo @$bodies[$error_code];?>
        				</div>
        				<?php 
        				break;
        			case in_array($error_code, array('AL04', 'AL08')):	
        				?>
        				<div class="alert alert-danger">
        					<i class="fa fa-exclamation-triangle m-r-xs"></i>
        					<strong><?php echo @$titles[$error_code]; ?></strong>
        					<?php echo @$bodies[$error_code];?>
        				</div>
        				<?php
        				break;
        		}
        	} 
        	
        	$active_tab = $controller->_get->check('tab') ? $controller->_get->toString('tab') : 'summary';
        	?>
			<form action="<?php echo $_SERVER['PHP_SELF']; ?>?controller=pjAdminListings&amp;action=pjActionUpdate" method="post" id="frmUpdateListing" class="form pj-form" enctype="multipart/form-data">
				<input type="hidden" name="property_update" value="1" />
				<input type="hidden" name="csrf_token" value="<?php echo pjAppController::getCsrfToken(); ?>" />
        		<input type="hidden" name="id" value="<?php echo $tpl['arr']['id']; ?>" />
        		<input type="hidden" name="tab" value="<?php echo $active_tab; ?>" />
        		
        		<div id="datePickerOptions" style="display:none;" data-wstart="<?php echo (int) $tpl['option_arr']['o_week_start']; ?>" data-format="<?php echo pjUtil::toBootstrapDate($tpl['option_arr']['o_date_format']); ?>" data-months="<?php echo implode("_", $months);?>" data-days="<?php echo implode("_", $short_days);?>"></div>
        		
        		<div class="tabs-container">
        			<div class="tabs-left">
        				<ul class="nav nav-tabs">
                            <li class="<?php echo $active_tab == 'summary' ? 'active' : NULL;?>"><a data-toggle="tab" data-tab="summary" href="#summary"><?php __('lblListingSummary'); ?></a></li>
                            <li class="<?php echo $active_tab == 'details' ? 'active' : NULL;?>"><a data-toggle="tab" data-tab="details" href="#details"><?php __('lblListingDetails'); ?></a></li>
                            <li class="<?php echo $active_tab == 'amenities' ? 'active' : NULL;?>"><a data-toggle="tab" data-tab="amenities" href="#amenities"><?php __('lblListingAmenities');?></a></li>
                            <li class="<?php echo $active_tab == 'photos' ? 'active' : NULL;?>"><a data-toggle="tab" data-tab="photos" href="#photos"><?php __('lblListingPhotos'); ?></a></li>
                            <li class="<?php echo $active_tab == 'address' ? 'active' : NULL;?>"><a data-toggle="tab" data-tab="address" href="#address"><?php __('lblListingAddress'); ?></a></li>
                            <li class="<?php echo $active_tab == 'contact' ? 'active' : NULL;?>"><a data-toggle="tab" data-tab="contact" href="#contact"><?php __('lblListingContact'); ?></a></li>
                            <li class="<?php echo $active_tab == 'prices' ? 'active' : NULL;?>"><a data-toggle="tab" data-tab="prices" href="#prices"><?php __('lblListingPrices'); ?></a></li>
                            <li class="<?php echo $active_tab == 'bookings' ? 'active' : NULL;?>"><a data-toggle="tab" data-tab="bookings" href="#bookings"><?php __('lblListingBookingOptions'); ?></a></li>
                            <li class="<?php echo $active_tab == 'payments' ? 'active' : NULL;?>"><a data-toggle="tab" data-tab="payments" href="#payments"><?php __('lblListingPayments'); ?></a></li>
                            <li class="<?php echo $active_tab == 'terms' ? 'active' : NULL;?>"><a data-toggle="tab" data-tab="terms" href="#terms"><?php __('lblListingTerms'); ?></a></li>
                            <li class="<?php echo $active_tab == 'emails' ? 'active' : NULL;?>"><a data-toggle="tab" data-tab="emails" href="#emails"><?php __('lblListingEmailNotifications'); ?></a></li>
                            <li class="<?php echo $active_tab == 'seo' ? 'active' : NULL;?>"><a data-toggle="tab" data-tab="seo" href="#seo"><?php __('lblListingSeo'); ?></a></li>
                            <li class="<?php echo $active_tab == 'feeds' ? 'active' : NULL;?>"><a data-toggle="tab" data-tab="feeds" href="#feeds"><?php __('lblListingICalFeeds'); ?></a></li>
                            <li class="<?php echo $active_tab == 'reviews' ? 'active' : NULL;?>"><a data-toggle="tab" data-tab="reviews" href="#reviews"><?php __('lblListingReviews'); ?></a></li>
                        </ul>
                        <div class="tab-content">
                        	<?php
                        	include PJ_VIEWS_PATH . 'pjAdminListings/elements/summary.php';
                        	
                        	include PJ_VIEWS_PATH . 'pjAdminListings/elements/details.php';
                        	
                        	include PJ_VIEWS_PATH . 'pjAdminListings/elements/amenities.php';
                        	
                        	include PJ_VIEWS_PATH . 'pjAdminListings/elements/photos.php';
                        	
                        	include PJ_VIEWS_PATH . 'pjAdminListings/elements/address.php';
                        	
                        	include PJ_VIEWS_PATH . 'pjAdminListings/elements/contact.php';
                        	
                        	include PJ_VIEWS_PATH . 'pjAdminListings/elements/prices.php';
                        	
                        	include PJ_VIEWS_PATH . 'pjAdminListings/elements/bookings.php';
                        	
                        	include PJ_VIEWS_PATH . 'pjAdminListings/elements/payments.php';
                        	
                        	include PJ_VIEWS_PATH . 'pjAdminListings/elements/terms.php';
                        	
                        	include PJ_VIEWS_PATH . 'pjAdminListings/elements/emails.php';
                        	
                        	include PJ_VIEWS_PATH . 'pjAdminListings/elements/seo.php';
                        	
                        	include PJ_VIEWS_PATH . 'pjAdminListings/elements/feeds.php';
                        	
                        	include PJ_VIEWS_PATH . 'pjAdminListings/elements/reviews.php';
                        	?>
                        </div><!-- /.tab-content -->
        			</div><!-- /.tabs-left -->
        		</div><!-- /.tabs-container -->
			</form>
			<?php include PJ_VIEWS_PATH . 'pjAdminListings/elements/price_clone.php';?>
			
			<div class="modal inmodal fade" id="paymentModal" tabindex="-1" role="dialog" aria-hidden="true" style="display: none;">
                <div class="modal-dialog">
                    <div id="modalContent" class="modal-content">
            
                    </div>
                </div>
            </div>
		</div><!-- /.col-lg-12 -->
	</div><!-- /.row -->
</div><!-- /.wrapper wrapper-content animated fadeInRight -->

<script type="text/javascript">	
var pjGrid = pjGrid || {};
pjGrid.queryString = "";
pjGrid.queryString += "&listing_id=<?php echo $tpl['arr']['id']; ?>";

var myLabel = myLabel || {};
myLabel.vr_duplicate_ref_id = <?php x__encode('vr_duplicate_ref_id'); ?>;
myLabel.choose = <?php x__encode('lblChoose'); ?>;

myLabel.property = <?php x__encode('lblListingProperty'); ?>;
myLabel.provider = <?php x__encode('vr_feeds_provider'); ?>;
myLabel.cnt = <?php x__encode('vr_feed_upcoming_reservations'); ?>;
myLabel.alert_btn_import = <?php x__encode('plugin_base_btn_import'); ?>;
myLabel.alert_btn_close = <?php x__encode('plugin_base_btn_close'); ?>;
myLabel.import_title = <?php x__encode('vr_feeds_import_title'); ?>;
myLabel.import_desc = <?php x__encode('vr_feeds_import_desc'); ?>;
myLabel.import_success_desc = <?php x__encode('vr_feeds_import_success_desc'); ?>;
myLabel.import_error_desc = <?php x__encode('vr_feeds_import_error_desc'); ?>;
myLabel.import_standard_title = <?php x__encode('vr_feeds_import_standard_title'); ?>;
myLabel.import_standard_desc = <?php x__encode('vr_feeds_import_standard_desc'); ?>;

myLabel.name = <?php x__encode('lblName'); ?>;
myLabel.email = <?php x__encode('lblListingEmail'); ?>;
myLabel.rating_score = <?php x__encode('lblRatingScore'); ?>;
myLabel.date_time = <?php x__encode('lblReviewDateTime');?>;
myLabel.user_type = <?php x__encode('lblReviewUserType');?>;
myLabel.rating = <?php x__encode('lblRating');?>;
myLabel.show = <?php x__encode('review_statuses_ARRAY_T');?>;
myLabel.hide = <?php x__encode('review_statuses_ARRAY_F');?>;
myLabel.status = <?php x__encode('lblStatus');?>;
myLabel.delete_selected = <?php x__encode('vr_delete_selected'); ?>;
myLabel.delete_confirm = <?php x__encode('vr_delete_confirm'); ?>;

myLabel.valid_price_msg = <?php x__encode('vr_valid_price_msg'); ?>;
var myGallery = myGallery || {};
myGallery.foreign_id = <?php echo $tpl['arr']['id']; ?>;
myGallery.hash = "";
</script>
<?php if ($tpl['is_flag_ready']) : ?>
<script type="text/javascript">
var myLabel = myLabel || {};
var pjBaseLocale = pjBaseLocale || {};
pjBaseLocale.langs = <?php echo $tpl['locale_str']; ?>;
pjBaseLocale.flagPath = "<?php echo PJ_FRAMEWORK_LIBS_PATH; ?>pj/img/flags/";
</script>
<?php endif; ?>