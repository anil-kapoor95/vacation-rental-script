<?php 
$titles = __('error_titles', true);
$bodies = __('error_bodies', true);
?>
<div class="row wrapper border-bottom white-bg page-heading">
    <div class="col-sm-12">
        <div class="row">
            <div class="col-lg-9 col-md-8 col-sm-6">
                <h2><?php __('infoNotificationsTitle'); ?></h2>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 btn-group-languages">
				<?php if ($tpl['is_flag_ready']) : ?>
				<div class="multilang"></div>
				<?php endif; ?>
			</div>
        </div>

        <p class="m-b-none"><i class="fa fa-info-circle"></i><?php __('infoNotificationsDesc'); ?></p>
    </div>
</div>

<div class="wrapper wrapper-content animated fadeInRight" id="boxNotificationsWrapper">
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
							<input type="radio" id="recipient_owner" name="recipient" value="owner"<?php echo !isset($tpl['query']['recipient']) || $tpl['query']['recipient'] == 'owner' ? ' checked' : NULL; ?>>
							<label for="recipient_owner"><?php __('recipients_ARRAY_owner'); ?></label>
						</div>
					</div>

					<div class="form-group">
						<div class="radio radio-primary">
							<input type="radio" id="recipient_admin" name="recipient" value="admin"<?php echo isset($tpl['query']['recipient']) && $tpl['query']['recipient'] == 'admin' ? ' checked' : NULL; ?>>
							<label for="recipient_admin"><?php __('recipients_ARRAY_admin'); ?></label>
						</div>
					</div>
				</div>

				<div class="col-lg-9 col-sm-7" id="boxNotificationsMetaData">
				
				</div>
			</div>
		</div>
	</div>

	<div class="row">
		<div class="col-lg-9" id="boxNotificationsContent">
		   
		</div>
	
		<div class="col-lg-3">
			<div class="ibox float-e-margins settings-box">
				<div class="ibox-content ibox-heading">
					<h3><?php __('notifications_tokens'); ?></h3>
	
					<small><?php __('notifications_tokens_note'); ?></small>
				</div>
				<?php
				$isReservationTokens = isset($tpl['query']['variant']) && in_array($tpl['query']['variant'], array('new_reservation', 'reservation_cancelled', 'reservation_payment'));
				$isPropertyTokens = isset($tpl['query']['variant']) && in_array($tpl['query']['variant'], array('new_property'));
				$isOwnerTokens = isset($tpl['query']['variant']) && in_array($tpl['query']['variant'], array('new_user', 'password_reminder', 'welcome_msg'));
				$isPropertyPaymentTokens = isset($tpl['query']['variant']) && in_array($tpl['query']['variant'], array('property_payment'));
				$isReservationTokens = !($isPropertyTokens && $isOwnerTokens || $isPropertyPaymentTokens);
				?>
				<div class="ibox-content">
					<div class="notifyTokens reservationTokens" style="display:<?php echo $isReservationTokens ? '' : 'none';?>">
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
					<div class="notifyTokens propertyTokens" style="display:<?php echo $isPropertyTokens ? '' : 'none';?>">
						<div><small><strong>{PropertyID}</strong> - property ID</small></div>
						<div><small><strong>{PropertyRefID}</strong> - property reference ID</small></div>
					</div>
					<div class="notifyTokens ownerTokens" style="display:<?php echo $isOwnerTokens ? '' : 'none';?>">
						<div><small><strong>{Name}</strong> - owner's name</small></div>
						<div><small><strong>{Email}</strong> - owner's email</small></div>
						<div><small><strong>{Phone}</strong> - owner's phone</small></div>
						<div><small><strong>{Password}</strong> - owner's password</small></div>
					</div>
					<div class="notifyTokens propertyPaymentTokens" style="display:<?php echo $isPropertyPaymentTokens ? '' : 'none';?>">
						<div><small><strong>{Name}</strong> - owner's name</small></div>
						<div><small><strong>{Email}</strong> - owner's email</small></div>
						<div><small><strong>{Phone}</strong> - owner's phone</small></div>
						<div><small><strong>{PropertyID}</strong> - property ID</small></div>
						<div><small><strong>{PropertyRefID}</strong> - property reference ID</small></div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<?php if ($tpl['is_flag_ready']) : ?>
<script type="text/javascript">
var myLabel = myLabel || {};
myLabel.localeId = "<?php echo $controller->getLocaleId(); ?>";
var pjBaseLocale = pjBaseLocale || {};
pjBaseLocale.langs = <?php echo $tpl['locale_str']; ?>;
pjBaseLocale.flagPath = "<?php echo PJ_FRAMEWORK_LIBS_PATH; ?>pj/img/flags/";
</script>
<?php endif; ?>