<?php
$index = $controller->_get->toString('index'); 

$front_sys = __('front_sys', true);
?>
<div class="row">
	<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 pjRrAside">
		<article class="pjRrAsideArticle">
			<header class="pjRrAsideArticleHead">
				<h1 class="pjRrAsideArticleTitle"><?php __('front_thank_you');?></h1><!-- /.pjRrAsideArticleTitle -->
			</header><!-- /.pjRrAsideArticleHead -->

			<div class="pjRrAsideArticleBody">
				<?php
				__('front_thank_you_desc');
				?>
			</div><!-- /.pjRrAsideArticleBody -->
		</article><!-- /.pjRrAsideArticle -->
	</div><!-- /.col-lg-4 col-md-4 col-sm-4 col-xs-12 pjRrAside -->
	
	<div class="col-lg-8 col-md-8 col-sm-8 col-xs-12 pjRrContent">
		<div class="pjRrFormPost">
			<form id="pjPrPostRating_<?php echo $index; ?>" name="pjPrPostRating" action="" method="post" data-toggle="validator" role="form">
				<input type="hidden" name="post_rating" value="1" />
				<input type="hidden" name="thread_id" value="<?php echo $controller->_get->toInt('id');?>" />
				
				<section class="pjRrFormSection">
					<h2 class="pjRrFormTitle"><?php __('front_personal_details');?></h2><!-- /.pjRrFormTitle -->

					<div class="form-group">
						<label for=""><?php __('front_your_name');?>: </label>
						<input type="text" name="name" class="form-control required" data-msg-required="<?php __('pj_field_required');?>"/>
						<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
					</div><!-- /.form-group -->

					<div class="form-group">
						<label for=""><?php __('front_your_email');?>: </label>
						<input type="text" name="email" class="form-control required email" data-msg-required="<?php __('pj_field_required');?>" data-msg-email="<?php __('pj_field_email');?>"/>

						<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
					</div><!-- /.form-group -->
				</section><!-- /.pjRrFormSection -->

				<section class="pjRrFormSection">
					<h2 class="pjRrFormTitle"><?php __('front_rating');?></h2><!-- /.pjRrFormTitle -->

					<div class="form-group">
						<label for=""><?php __('front_overall');?>: </label>&nbsp;<span class="pjRrFormHint"><?php __('front_max_characters');?></span>
						<input type="text" name="overall" maxlength="200" class="form-control required" data-msg-required="<?php __('pj_field_required');?>"/>
						<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
					</div><!-- /.form-group -->

					<div class="form-group">
						<label for=""><?php __('front_pros');?>: </label>
						<textarea rows="2" name="pros" class="form-control required" data-msg-required="<?php __('pj_field_required');?>"></textarea>
						<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
					</div><!-- /.form-group -->

					<div class="form-group">
						<label for=""><?php __('front_cons');?>: </label>
						<textarea rows="2" name="cons" class="form-control required" data-msg-required="<?php __('pj_field_required');?>"></textarea>
						<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
					</div><!-- /.form-group -->
					<?php
					if(!empty($tpl['rating_type_arr']))
					{ 
						foreach($tpl['rating_type_arr'] as $v)
						{
							?>
							<div class="form-group pjRrRatingStars">
								<label for=""><?php echo pjSanitize::html($v['title']);?>: </label>
								<ul class="list-inline pjRrStars" data-id="<?php echo $v['id']?>">
									<?php
									for($i = 1; $i <= 5; $i++)
									{
										?>
										<li><a id="pjRrStar_<?php echo $v['id'];?>_<?php echo $i;?>" href="#" class="pjRrStar" data-star="<?php echo $i;?>"><i class="fa fa-star"></i></a></li>
										<?php
									} 
									?>
								</ul><!-- /.list-inline pjRrStars -->
								<input type="hidden" id="pjStartValue_<?php echo $v['id'];?>" name="rating[<?php echo $v['id'];?>]" value="0" />
							</div><!-- /.form-group pjRrRatingStars -->
							<?php
						}
					}
					if(!empty($tpl['user_type_arr']))
					{ 
						?>
						<div class="form-group">
							<label for=""><?php __('front_i_am');?>: </label>

							<div class="pjRrCustomRadios">
								<?php
								foreach($tpl['user_type_arr'] as $v)
								{
									?>
									<div class="radio pjRrCustomRadio">
										<input type="checkbox" id="pjRrCustomRadioGroup<?php echo $v['id']?>" name="user_type[<?php echo $v['id']?>]" class="pjPrCheckType" value="<?php echo $v['id'];?>"/>
											
										<label for="pjRrCustomRadioGroup<?php echo $v['id']?>">
											<span class="pjRrCustomRadioFake"></span>
											
											<?php echo $v['title'];?>
										</label>
									</div><!-- /.radio pjRrCustomRadio -->
									<?php
								} 
								?>
							</div><!-- /.pjRrCustomRadios -->
							<input type="hidden" name="iam" value="" data-msg-required="<?php __('pj_field_required');?>"/>
							<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
						</div><!-- /.form-group -->
						<?php
					} 
					?>

					<div class="form-group pjRrCaptcha">
						<label for=""><?php __('front_captcha');?>: </label>
						<?php
						if($tpl['option_arr']['o_captcha_type_front'] == 'system')
						{
    						?>	
    						<div class="pjRrCaptchaImage">
    							<?php
    							if($controller->_get->toString('controller') == 'pjListings')
    							{
        							?>
        							<img class="property-captcha" src="<?php echo PJ_INSTALL_FOLDER; ?>index.php?controller=pjFront&amp;action=pjActionCaptchaReviews&amp;rand=<?php echo rand(1, 999999); ?><?php echo isset($tpl['pjVrSessionID']) ? '&session_id=' . $tpl['pjVrSessionID'] : NULL;?>" alt="CAPTCHA" style="vertical-align: middle; cursor: pointer;" />
        							<?php
    							}else{
    							    ?>
        							<img class="property-captcha" src="<?php echo PJ_INSTALL_URL; ?>index.php?controller=pjFrontJs&amp;action=pjActionCaptchaReviews&amp;rand=<?php echo rand(1, 999999); ?><?php echo $controller->_get->check('session_id') ? '&session_id=' . $controller->_get->toString('session_id') : NULL;?>" alt="CAPTCHA" style="vertical-align: middle; cursor: pointer;" />
        							<?php
    							}
        						?>
    						</div><!-- /.pjRrCaptchaImage -->
    
    						<input type="text" name="captcha" class="form-control pjRrCaptchaField required" data-msg-required="<?php __('pj_field_required');?>" data-msg-remote="<?php __('pj_field_captcha');?>"/>
    
    						<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
    						<?php
						}else{
						    ?>
						    <div id="g-recaptcha_reviews_<?php echo $index; ?>" class="g-recaptcha" data-sitekey="<?php echo $tpl['option_arr']['o_captcha_site_key_front'] ?>"></div>
							<input type="hidden" id="recaptcha_reviews" name="recaptcha_reviews" class="recaptcha required" autocomplete="off" data-msg-required="<?php __('pj_field_required');?>" data-msg-remote="<?php __('pj_field_captcha');?>"/> 
							<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
							<?php
						}
    					?>
					</div><!-- /.form-group -->
				</section><!-- /.pjRrFormSection -->
				
				<section class="pjRrFormSection" style="display:none;"><div id="pjRrPostError_<?php echo $index;?>" class="text-danger"></div></section>
				
				<div class="pjRrFormActions">
					<input type="submit" class="btn btn-default pjRrBtn pjVrBtnPrimary" value="<?php __('front_btn_post_my_rating');?>" />
					<button class="btn btn-default pjRrBtn pjVrBtnPrimary pjRrBackToReviews"><?php __('front_btn_cancel');?></button>
				</div><!-- /.pjRrFormActions -->
			</form>
		</div><!-- /.pjRrFormPost -->
	</div><!-- /.col-lg-8 col-md-8 col-sm-8 col-xs-12 pjRrContent -->
	
</div><!-- /.row -->