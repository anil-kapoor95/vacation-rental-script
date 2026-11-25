<div class="row">
	<?php
	if($tpl['status'] == 'OK')
	{
		?>
		<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 pjRrAside">
			<article class="pjRrAsideArticle">
				<header class="pjRrAsideArticleHead">
					<h1 class="pjRrAsideArticleTitle"><?php __('front_thank_you')?></h1><!-- /.pjRrAsideArticleTitle -->
				</header><!-- /.pjRrAsideArticleHead -->

				<div class="pjRrAsideArticleBody">
					<?php
					if($controller->_get->check('err'))
					{
					    if($controller->_get->toString('err') == 'PR20')
						{
							__('front_thank_you_posted');
						}else{
							__('front_thank_you_posted2');
						}
					} 
					?>
				</div><!-- /.pjRrAsideArticleBody -->
			</article><!-- /.pjRrAsideArticle -->
		</div><!-- /.col-lg-4 col-md-4 col-sm-4 col-xs-12 pjRrAside -->
		
		<div class="col-lg-8 col-md-8 col-sm-8 col-xs-12 pjRrContent">
			<div class="panel panel-default pjRrReview">
				<header class="panel-heading clearfix pjRrReviewHead">
					<p class="pull-left pjRrReviewMeta">
						<strong><?php echo pjSanitize::html($tpl['arr']['name']);?></strong> / <small><?php echo date($tpl['option_arr']['o_date_format'], strtotime($tpl['arr']['created']));?>, <?php echo date($tpl['option_arr']['o_time_format'], strtotime($tpl['arr']['created']));?></small>
					</p><!-- /.pull-left pjRrReviewMeta -->

					<div class="pull-right reviewActions">
						<span id="pjPrVoteUp_<?php echo $tpl['arr']['id'];?>" class="text-success">+<?php echo intval($tpl['arr']['likes']) ?></span>

						<a href="javascript:void(0);" class="btn btn-default btn-sm pjPrVote pjPrVote-<?php echo $tpl['arr']['id'];?>" data-id="<?php echo $tpl['arr']['id'];?>" data-direction="up">
							<span class="glyphicon glyphicon-thumbs-up" aria-hidden="true"></span>
						</a>
						
						<a href="javascript:void(0);" class="btn btn-default btn-sm pjPrVote pjPrVote-<?php echo $tpl['arr']['id'];?>" data-id="<?php echo $tpl['arr']['id'];?>" data-direction="down">
							<span class="glyphicon glyphicon-thumbs-down" aria-hidden="true"></span>
						</a>
						<span id="pjPrVoteDown_<?php echo $tpl['arr']['id'];?>" class="text-danger">-<?php echo intval($tpl['arr']['dislikes']) ?></span>
					</div><!-- /.pull-right reviewActions -->
				</header><!-- /.panel-heading clearfix pjRrReviewHead -->
				<div class="panel-body pjRrReviewBody">
					<h2 class="pjRrReviewTitle">
						<span class="label label-default pjRrRating"><?php echo number_format($tpl['arr']['avg'], 1);?></span>
						"<?php echo pjSanitize::html($tpl['arr']['overall']);?>"
					</h2><!-- /.pjRrReviewTitle -->
					<?php
					if(!empty($tpl['arr']['user_types']))
					{
						?>
						<ul class="list-inline pjRrReviewBadges">
							<?php
							foreach($tpl['arr']['user_types'] as $type)
							{
								?>
								<li><span class="label label-default pjRrReviewBadge"><?php echo $type;?></span></li>
								<?php
							} 
							?>
						</ul><!-- /.list-inline pjRrReviewBadges -->
						<?php
					} 
					?>
					<ul class="list-unstyled pjRrReviewComments">
						<li><span class="label label-default pjRrReviewCommentBadge pjRrReviewCommentBadgeGreen">+</span><span><?php echo nl2br(stripslashes($tpl['arr']['pros']));?></span></li>
						<li><span class="label label-default pjRrReviewCommentBadge pjRrReviewCommentBadgeRed">-</span><span><?php echo nl2br(stripslashes($tpl['arr']['cons']));?></span></li>
					</ul><!-- /.list-unstyled pjRrReviewComments -->
				</div><!-- /.panel-body pjRrReviewBody -->
			</div><!-- /.panel-body pjRrReviewBody -->
			
			<div class="pjRrPageActions">
				<button class="btn btn-default pjRrBtn pjVrBtnPrimary pjRrBackToReviews"><?php __('front_back_to_ratings');?></button>
			</div><!-- /.pjRrPageActions -->
		</div><!-- /.col-lg-8 col-md-8 col-sm-8 col-xs-12 pjRrContent -->
		<?php
	} else {
		?>
		<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 pjRrAside">
			<article class="pjRrAsideArticle">
				<?php __('front_rating_not_existing');?>
			</article>
			<br/>
			<div class="pjRrPageActions">
				<button class="btn btn-default pjRrBtn pjVrBtnPrimary pjRrBackToReviews"><?php __('front_back_to_ratings');?></button>
			</div><!-- /.pjRrPageActions -->
		</div>
		<?php
	}
	?>
</div><!-- /.row -->