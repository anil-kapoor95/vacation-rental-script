<div id="emails" class="tab-pane<?php echo $active_tab == 'emails' ? ' active' : NULL;?>">
    <div class="panel-body">
        <div class="panel-body-inner">
        	<?php
        	if(!empty($tpl['listing_arr']))
        	{
        	    ?>
                <div class="form-group">
                    <div class="input-group">
                        <select class="form-control" id="from_notification_id" name="from_notification_id">
                            <option value="">-- <?php __('lblCopyNotificationsFrom');?> --</option>
                            <?php
                            foreach($tpl['listing_arr'] as $listing)
                            {
                                ?>
                                <option value="<?php echo $listing['id'];?>"><?php echo pjSanitize::html($listing['title']);?> / <?php echo pjSanitize::html($listing['listing_refid']);?></option>
                                <?php
                            }
                            ?>
                        </select>
                        <span class="input-group-addon">
                        	<a href="#" class="copy-notifications"><i class="fa fa-copy"></i><?php __('btnCopy');?> </a>
                        </span>
                    </div>
                </div>
                <?php
            }
        	?>
        	<div id="boxNotificationsWrapper">
            	<div class="ibox float-e-margins settings-box">
                    <div class="ibox-content ibox-heading">
            			<h3><?php __('notifications_main_title'); ?></h3>
            			<small><?php __('notifications_main_subtitle'); ?></small>
            		</div>
                    <div class="ibox-content">
                        <div class="row">
                            <div class="col-lg-3 col-sm-5">
                                <div class="m-b-sm">
                                    <div class="row">
                                        <div class="col-sm-12">
                                            <h3><?php __('notifications_recipient'); ?></h3>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
            						<div class="radio radio-primary">
            							<input type="radio" id="recipient_client" name="recipient" value="client"<?php echo !isset($tpl['query']['recipient']) || $tpl['query']['recipient'] == 'client' ? ' checked' : NULL; ?>>
            							<label for="recipient_client"><?php __('recipients_ARRAY_client'); ?></label>
            						</div>
            					</div>
                                <div class="form-group">
            						<div class="radio radio-primary">
            							<input type="radio" id="recipient_owner" name="recipient" value="owner"<?php echo isset($tpl['query']['recipient']) && $tpl['query']['recipient'] == 'owner' ? ' checked' : NULL; ?>>
            							<label for="recipient_owner"><?php __('recipients_ARRAY_owner'); ?></label>
            						</div>
            					</div>
            
                            </div>
                            <div class="col-lg-9 col-sm-7 ibox-content-notification" id="boxNotificationsMetaData">
                                
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-lg-9 ibox-content-notification" id="boxNotificationsContent">
                        
                    </div>
                    <div class="col-lg-3">
                        <div class="ibox float-e-margins settings-box">
                            <div class="ibox-content ibox-heading">
            					<h3><?php __('notifications_tokens'); ?></h3>
            	
            					<small><?php __('notifications_tokens_note'); ?></small>
            				</div>
                            <div class="ibox-content">
            					<div class="notifyTokens reservationTokens">
            						<div><small><strong>{Name}</strong> - customer's name</small></div>
            						<div><small><strong>{Email}</strong> - customer's email</small></div>
            						<div><small><strong>{Phone}</strong> - customer's phone number</small></div>
            						<div><small><strong>{Notes}</strong> - additional notes</small></div>
            						<div><small><strong>{PaymentMethod}</strong> - payment method</small></div>
            						<div><small><strong>{StartDate}</strong> - Start date</small></div>
            						<div><small><strong>{EndDate}</strong> - End date</small></div>
            						<div><small><strong>{Price}</strong> - price</small></div>
            						<div><small><strong>{Deposit}</strong> - deposit amount</small></div>
            						<div><small><strong>{Security}</strong> - security amount</small></div>
            						<div><small><strong>{Tax}</strong> - tax amount</small></div>
            						<div><small><strong>{Total}</strong> - total price</small></div>
            						<div><small><strong>{PropertyID}</strong> - property ID</small></div>
            						<div><small><strong>{PropertyRefID}</strong> - property reference ID</small></div>
            						<div><small><strong>{ReservationID}</strong> - reservation ID</small></div>
            						<div><small><strong>{ReservationUUID}</strong> - reservation unique ID</small></div>
            						<div><small><strong>{CancelURL}</strong> - cancel reservation URL</small></div>
            						<div><small><strong>{VoucherCode}</strong> - <?php __('lblTokenVoucherCode'); ?></small></div>
            						<div><small><strong>{Discount}</strong> - <?php __('lblTokenDiscount'); ?></small></div>
            					</div>
            				</div>
                        </div>
                    </div>
                </div><!-- /.row -->
            </div>
		</div>
    </div>
</div>