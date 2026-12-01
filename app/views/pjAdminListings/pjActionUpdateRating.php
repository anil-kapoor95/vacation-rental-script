<div class="row wrapper border-bottom white-bg page-heading">
    <div class="col-sm-12">
        <div class="row">
            <div class="col-lg-9 col-md-8 col-sm-6">
                <h2><?php __('infoUpdatePropertyTitle');?></h2>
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
			
			<form action="<?php echo $_SERVER['PHP_SELF']; ?>?controller=pjAdminListings&amp;action=pjActionUpdateRating&amp;listing_id=<?php echo $tpl['listing']['id'];?>" method="post" id="frmUpdateRating" class="form pj-form" enctype="multipart/form-data">
				<input type="hidden" name="rating_update" value="1" />
				<input type="hidden" name="csrf_token" value="<?php echo pjAppController::getCsrfToken(); ?>" />
        		<input type="hidden" name="id" value="<?php echo $tpl['arr']['id']; ?>" />
        		<input type="hidden" name="listing_id" value="<?php echo $tpl['arr']['listing_id']; ?>" />
        		
        		<?php $url = $_SERVER['PHP_SELF'] . '?controller=pjAdminListings&amp;action=pjActionUpdate&amp;id=' . $tpl['listing']['id'] . '&tab=';?>
        		
        		<div class="tabs-container">
        			<div class="tabs-left">
        				<ul class="nav nav-tabs">
                            <li class=""><a href="<?php echo $url;?>summary"><?php __('lblListingSummary'); ?></a></li>
                            <li class=""><a href="<?php echo $url;?>details"><?php __('lblListingDetails'); ?></a></li>
                            <li class=""><a href="<?php echo $url;?>amenities"><?php __('lblListingAmenities');?></a></li>
                            <li class=""><a href="<?php echo $url;?>photos"><?php __('lblListingPhotos'); ?></a></li>
                            <li class=""><a href="<?php echo $url;?>address"><?php __('lblListingAddress'); ?></a></li>
                            <li class=""><a href="<?php echo $url;?>contact"><?php __('lblListingContact'); ?></a></li>
                            <li class=""><a href="<?php echo $url;?>prices"><?php __('lblListingPrices'); ?></a></li>
                            <li class=""><a href="<?php echo $url;?>bookings"><?php __('lblListingBookingOptions'); ?></a></li>
                            <li class=""><a href="<?php echo $url;?>payments"><?php __('lblListingPayments'); ?></a></li>
                            <li class=""><a href="<?php echo $url;?>terms"><?php __('lblListingTerms'); ?></a></li>
                            <li class=""><a href="<?php echo $url;?>emails"><?php __('lblListingEmailNotifications'); ?></a></li>
                            <li class=""><a href="<?php echo $url;?>seo"><?php __('lblListingSeo'); ?></a></li>
                            <li class=""><a href="<?php echo $url;?>feeds"><?php __('lblListingICalFeeds'); ?></a></li>
                            <li class="active"><a href="<?php echo $url;?>reviews"><?php __('lblListingReviews'); ?></a></li>
                        </ul>
                        <div class="tab-content">
                        	<div id="reviews" class="tab-pane active">
                                <div class="panel-body">
                                    <div class="panel-body-inner">
                                        
                                        <div class="ibox float-e-margins">
                                        	<div class="ibox-content no-margins no-padding no-top-border">
                                        		<?php
                                        		if($tpl['status'] == 'OK')
                                        		{
                                        		    ?>
                                        		    <div class="row">
                                        		    	<div class="col-lg-3 col-md-3 col-sm-3 col-xs-6">
                                        		    		<div class="form-group">
                                                                <label class="control-label"><?php __('lblListingProperty'); ?></label>
                                                                <p><?php echo pjSanitize::html($tpl['listing']['listing_title']);?></p>
                                                            </div>
                                        		    	</div>
                                        		    	<div class="col-lg-3 col-md-3 col-sm-3 col-xs-6">
                                        		    		<div class="form-group">
                                                                <label class="control-label"><?php __('lblReviewDateTime'); ?></label>
                                                                <p><?php echo date($tpl['option_arr']['o_date_format'] . ', ' . $tpl['option_arr']['o_time_format'], strtotime($tpl['arr']['created']));?></p>
                                                            </div>
                                        		    	</div>
                                        		    	<div class="col-lg-3 col-md-3 col-sm-3 col-xs-6">
                                        		    		<div class="form-group">
                                                                <label class="control-label"><?php __('lblIp'); ?></label>
                                                                <p><?php echo !empty($tpl['arr']['ip']) ? $tpl['arr']['ip'] : '--';?></p>
                                                            </div>
                                        		    	</div>
                                        		    	<div class="col-lg-3 col-md-3 col-sm-3 col-xs-6">
                                        		    		<p>+<?php echo $tpl['arr']['likes'];?> <i class="fa fa-thumbs-up" aria-hidden="true"></i>&nbsp;&nbsp;<i class="fa fa-thumbs-down" aria-hidden="true"></i> -<?php echo $tpl['arr']['dislikes'];?></p>
                                        		    	</div>
                                        		    </div>
                                        		    <div class="hr-line-dashed"></div>
                                        		    <div class="row">
                                        		    	<div class="col-lg-3 col-md-4 col-sm-6">
                                                            <div class="form-group">
                                                                <label class="control-label"><?php __('lblStatus');?></label>
                                
                                                                <div class="clearfix">
                                                                    <div class="switch onoffswitch-data pull-left">
                                                                        <div class="onoffswitch">
                                                                        	<input type="checkbox" class="onoffswitch-checkbox" id="status" name="status"<?php echo $tpl['arr']['status']=='T' ? ' checked' : NULL;?>>
                                                                            <label class="onoffswitch-label" for="status">
                                                                                <span class="onoffswitch-inner" data-on="<?php __('review_statuses_ARRAY_T', false, true); ?>" data-off="<?php __('review_statuses_ARRAY_F', false, true); ?>"></span>
                                                                                <span class="onoffswitch-switch"></span>
                                                                            </label>
                                                                        </div>
                                                                    </div>
                                                                </div><!-- /.clearfix -->
                                                            </div><!-- /.form-group -->
                                                        </div><!-- /.col-md-3 -->
                                        		    	<div class="col-lg-3 col-md-3 col-sm-3 col-xs-6">
                                        		    		<div class="form-group">
                                                                <label class="control-label"><?php __('lblName'); ?></label>
                                                                <input type="text" name="name" value="<?php echo pjSanitize::html($tpl['arr']['name']);?>" class="form-control required" data-msg-required="<?php __('plugin_base_this_field_is_required');?>"/>
                                                            </div>
                                        		    	</div>
                                        		    	<div class="col-lg-3 col-md-3 col-sm-3 col-xs-6">
                                        		    		<div class="form-group">
                                                                <label class="control-label"><?php __('lblListingEmail'); ?></label>
                                                                <input type="text" name="email" value="<?php echo pjSanitize::html($tpl['arr']['email']);?>" class="form-control email required" data-msg-required="<?php __('plugin_base_this_field_is_required');?>" data-msg-email="<?php __('plugin_base_email_invalid');?>"/>
                                                            </div>
                                        		    	</div>
                                        		    </div>
                                        		    <div class="hr-line-dashed"></div>
                                        		    <div class="row">
                                        		    	<div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                                        		    		<div class="form-group">
                                                                <label class="control-label"><?php __('lblReviewOverall'); ?></label>
                                                                <input type="text" name="overall" value="<?php echo pjSanitize::html($tpl['arr']['overall']);?>" class="form-control required" data-msg-required="<?php __('plugin_base_this_field_is_required');?>"/>
                                                            </div>
                                        		    	</div>
                                        		    </div>
                                        		    <div class="row">
                                        		    	<div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                                        		    		<div class="form-group">
                                                                <label class="control-label"><?php __('lblReviewPros'); ?></label>
                                                                <textarea name="pros" rows="3" cols="" class="form-control required" data-msg-required="<?php __('plugin_base_this_field_is_required');?>"><?php echo pjSanitize::html($tpl['arr']['pros']);?></textarea>
                                                            </div>
                                        		    	</div>
                                        		    	<div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                                        		    		<div class="form-group">
                                                                <label class="control-label"><?php __('lblReviewCons'); ?></label>
                                                                <textarea name="cons" rows="3" cols="" class="form-control required" data-msg-required="<?php __('plugin_base_this_field_is_required');?>"><?php echo pjSanitize::html($tpl['arr']['cons']);?></textarea>
                                                            </div>
                                        		    	</div>
                                        		    </div>
                                        		    <div class="hr-line-dashed"></div>
                                        		    <?php
                                        		    if(!empty($tpl['rating_type_arr']))
                                        		    {
                                        		        ?>
                                        		        <div class="row">
                                            		        <?php
                                            		        foreach($tpl['rating_type_arr'] as $v)
                                            		        {
                                            		            $rating_value = 0;
                                            		            if(isset($tpl['arr']['rating'][$v['id']]))
                                            		            {
                                            		                $rating_value = (int) $tpl['arr']['rating'][$v['id']];
                                            		            }
                                            		            ?>
                                            		            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-6">
                                            		            	<div class="form-group">
                                                                        <label class="control-label"><?php echo pjSanitize::html($v['title']); ?></label>
                                                                        <input type="hidden" id="rating_value_<?php echo $v['id'];?>" name="rating[<?php echo $v['id'];?>]" value="<?php echo $rating_value;?>" class="rating-value" data-id="<?php echo $v['id'];?>"/>
                                                                        <p class="rating" data-id="<?php echo $v['id'];?>">
                                                    						<span id="star_<?php echo $v['id'];?>_1" class="star fa fa-star" lang="1"></span>
                                                    						<span id="star_<?php echo $v['id'];?>_2" class="star fa fa-star" lang="2"></span>
                                                    						<span id="star_<?php echo $v['id'];?>_3" class="star fa fa-star" lang="3"></span>
                                                    						<span id="star_<?php echo $v['id'];?>_4" class="star fa fa-star" lang="4"></span>
                                                    						<span id="star_<?php echo $v['id'];?>_5" class="star fa fa-star" lang="5"></span>
                                                    					</p>
                                                                    </div>
                                            		            </div>
                                            		            <?php
                                            		        }
                                            		        ?>
                                        		        </div>
                                        		        <div class="hr-line-dashed"></div>
                                        		        <?php
                                        		    }
                                        		    if(!empty($tpl['user_type_arr']))
                                        		    {
                                        		        ?>
                                        		        <div class="m-b-md">
                                                            <h3 class="m-n"><?php __('lblUserType'); ?></h3>
                                                        </div>
                                                        <div class="row m-t-md">
                                                        	<?php
                                                        	foreach ($tpl['user_type_arr'] as $v)
                                                        	{
                                                            	?>
                                                            	<div class="col-lg-3 col-md-4 col-sm-6">
                                        							<div class="i-checks i-checks2">
                                                                		<label>
                                                                    		<input type="checkbox" name="user_type[<?php echo $v['id']?>]" id="user_type_<?php echo $v['id'];?>" value="<?php echo $v['id']; ?>"<?php echo isset($tpl['arr']['user_type'][$v['id']]) ? ' checked="checked"' : NULL;?> class="i-checks"/> <span><?php echo pjSanitize::html($v['title']); ?></span>
                                                                    	</label>
                                                                    </div>
                                                                </div>
                                                                <?php
                                                        	}
                                                            ?>
                                                        </div>
                                                        <div class="hr-line-dashed"></div>
                                            			<?php
                                            		}
                                            		?>
                                            		<div class="clearfix">
                                                        <button type="submit" class="ladda-button btn btn-primary btn-lg btn-phpjabbers-loader pull-left" data-style="zoom-in" style="margin-right: 15px;">
                                                            <span class="ladda-label"><?php __('btnSave'); ?></span>
                                                            <?php include $controller->getConstant('pjBase', 'PLUGIN_VIEWS_PATH') . 'pjLayouts/elements/button-animation.php'; ?>
                                                        </button>
                                                        <a type="button" class="btn btn-white btn-lg pull-right" href="<?php echo PJ_INSTALL_URL; ?>index.php?controller=pjAdminListings&action=pjActionUpdate&id=<?php echo $tpl['listing']['id']?>&tab=reviews"><?php __('btnCancel'); ?></a>
                                                    </div>
                                                    <!-- /.clearfix -->
                                            		<?php
                                        		}else{
                                        		    ?>
                                        		    <div class="alert alert-danger"><?php __('lblReviewNotFound');?></div>
                                        		    <?php
                                        		}
                                        		?>
                                        	</div>
                                        </div>
                                        
                                    </div>
                                </div>
                            </div>
                        </div><!-- /.tab-content -->
        			</div><!-- /.tabs-left -->
        		</div><!-- /.tabs-container -->
			</form>
			
		</div><!-- /.col-lg-12 -->
	</div><!-- /.row -->
</div><!-- /.wrapper wrapper-content animated fadeInRight -->

<script type="text/javascript">	
var pjGrid = pjGrid || {};
pjGrid.queryString = "";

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
myLabel.import_standard_desc = <?php x__encode('vr_import_standard_desc'); ?>;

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
var myGallery = myGallery || {};
myGallery.foreign_id = <?php echo $tpl['arr']['id']; ?>;
myGallery.hash = "";
</script>