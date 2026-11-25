<?php
$index = $controller->_get->toString('index');
if($tpl['status'] == 'OK')
{
    ?>
	<div class="row">
		<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 pjRrAside">
			<article class="pjRrAsideArticle">
				<header class="pjRrAsideArticleHead">
					<h1 class="pjRrAsideArticleTitle"><?php __('front_rating_score');?></h1><!-- /.pjRrAsideArticleTitle -->

					<h4 class="pjRrAsideArticleSubTitle"><?php __('front_based_on');?> <strong><?php echo $tpl['thread_arr']['cnt_ratings'];?> <?php echo $tpl['thread_arr']['cnt_ratings'] != 1 ? mb_strtolower(__('front_ratings', true), 'UTF-8') : mb_strtolower(__('front_rating', true), 'UTF-8');?></strong></h4><!-- /.pjRrAsideArticleSubTitle -->

					<div class="pjRrRating">
						<span class="label label-default"><?php echo$tpl['thread_arr']['score'];?></span>
					</div><!-- /.pjRrRating -->
				</header><!-- /.pjRrAsideArticleHead -->
				
				<?php
				if(!empty($tpl['rating_type_arr']))
				{ 
					?>
					<div class="pjRrAsideArticleBody">
						<h3><?php __('front_score_breakdown');?></h3>
						
						<ul class="list-unstyled pjRrProgresses">
							<?php
							foreach($tpl['rating_type_arr'] as $v)
							{
								?>
								<li class="pjRrProgress">
									<h5 class="pjRrProgressTitle"><?php echo pjSanitize::html($v['title']);?></h5><!-- /.pjRrProgressTitle -->
	
									<div class="progress pjRrProgressInner clearfix">
										<div class="progress-bar pjRrProgressBar" role="progressbar" aria-valuenow="<?php echo $v['percentage'];?>" aria-valuemin="0" aria-valuemax="100" style="width: <?php echo $v['percentage'];?>%;">
											<span class="pjRrProgressValue"><?php echo $v['percentage_format'];?></span>
										</div><!-- /.progress-bar pjRrProgressBar -->
									</div><!-- /.progress pjRrProgressInner clearfix -->
								</li><!-- /.pjRrProgress -->
								<?php
							} 
							?>
						</ul><!-- /.list-unstyled pjRrProgresses -->
					</div><!-- /.pjRrAsideArticleBody -->
					<?php
				}
				?>
				
				<footer class="pjRrAsideArticleFoot">
					<div class="pjRrAsideArticleActions">
						<button class="btn btn-default pjRrBtn pjVrBtnPrimary pjVrBtnPrimary pjRrPostRating"><?php __('front_btn_post_a_rating');?></button>
					</div><!-- /.pjRrAsideArticleActions -->
				</footer><!-- /.pjRrAsideArticleFoot -->
				
			</article><!-- /.pjRrAsideArticle -->
		</div><!-- /.col-lg-4 col-md-4 col-sm-4 col-xs-12 pjRrAside -->
		
		<div class="col-lg-8 col-md-8 col-sm-8 col-xs-12 pjRrContent">
			<div class="form-inline">
				<div class="form-group pjRrReviewsSort">
					<label for=""><?php __('front_show_ratings_from');?>:</label>

					<div class="form-control">
						<select name="user_type_id" class="form-control pjPrUserTypeFilter">
							<option value=""><?php __('front_all_ratings');?> (<?php echo $tpl['total_ratings'];?>)</option>
							<?php
							foreach($tpl['user_type_arr'] as $v)
							{
							    ?><option value="<?php echo $v['id']?>"<?php echo $controller->_get->check('user_type_id') ? ($controller->_get->toInt('user_type_id') == $v['id'] ? ' selected="selected"' : NULL) : NULL;?>><?php echo pjSanitize::html($v['title']);?></option><?php
							} 
							?>
						</select>
					</div><!-- /.form-control -->
				</div><!-- /.form-group pjRrReviewsSort -->
			</div><!-- /.form-inline -->
			<?php
			if(!empty($tpl['arr']))
			{
				foreach($tpl['arr'] as $v)
				{ 
					?>
					<div class="panel panel-default pjRrReview">
						<header class="panel-heading clearfix pjRrReviewHead">
							<p class="pull-left pjRrReviewMeta">
								<strong><?php echo pjSanitize::html($v['name']);?></strong> / <small><?php echo date($tpl['option_arr']['o_date_format'], strtotime($v['created']));?>, <?php echo date($tpl['option_arr']['o_time_format'], strtotime($v['created']));?></small>
							</p><!-- /.pull-left pjRrReviewMeta -->
	
							<div class="pull-right reviewActions">
								<span id="pjPrVoteUp_<?php echo $v['id'];?>" class="text-success">+<?php echo intval($v['likes']) ?></span>
		
								<a href="#" class="btn btn-default btn-sm pjPrVote pjPrVote-<?php echo $v['id'];?>" data-id="<?php echo $v['id'];?>" data-direction="up">
									<span class="glyphicon glyphicon-thumbs-up" aria-hidden="true"></span>
								</a>
								
								<a href="#" class="btn btn-default btn-sm pjPrVote pjPrVote-<?php echo $v['id'];?>" data-id="<?php echo $v['id'];?>" data-direction="down">
									<span class="glyphicon glyphicon-thumbs-down" aria-hidden="true"></span>
								</a>
								<span id="pjPrVoteDown_<?php echo $v['id'];?>" class="text-danger">-<?php echo intval($v['dislikes']) ?></span>
							</div><!-- /.pull-right reviewActions -->
						</header><!-- /.panel-heading clearfix pjRrReviewHead -->
						
						<div class="panel-body pjRrReviewBody">
							<h2 class="pjRrReviewTitle">
								<span class="label label-default pjRrRating"><?php echo number_format($v['avg'], 1);?></span>
								"<?php echo pjSanitize::html($v['overall']);?>"
							</h2><!-- /.pjRrReviewTitle -->
							<?php
							if(!empty($v['user_types']))
							{
								?>
								<ul class="list-inline pjRrReviewBadges">
									<?php
									foreach($v['user_types'] as $type)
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
								<li><span class="label label-default pjRrReviewCommentBadge pjRrReviewCommentBadgeGreen">+</span><span><?php echo nl2br(stripslashes($v['pros']));?></span></li>
								<li><span class="label label-default pjRrReviewCommentBadge pjRrReviewCommentBadgeRed">-</span><span><?php echo nl2br(stripslashes($v['cons']));?></span></li>
							</ul><!-- /.list-unstyled pjRrReviewComments -->
						</div><!-- /.panel-body pjRrReviewBody -->
					</div><!-- /.panel panel-default pjRrReview -->
					<?php
				} 
				include_once dirname(__FILE__) . '/elements/reviews_pagination.php';
			}else{
				?>
				<div class="panel panel-default pjRrReview">
					<div class="panel-body pjRrReviewBody">
						<?php __('front_no_ratings_found');?>
					</div><!-- /.panel-body pjRrReviewBody -->
				</div><!-- /.panel panel-default pjRrReview -->
				<?php
			}
			?>
			
			<div class="pjRrPageActions">
				<button class="btn btn-default pjRrBtn pjVrBtnPrimary pjVrBtnPrimary pjRrPostRating"><?php __('front_btn_post_a_rating');?></button>
			</div><!-- /.pjRrPageActions -->
		</div><!-- /.col-lg-8 col-md-8 col-sm-8 col-xs-12 pjRrContent -->
		
	</div><!-- /.row -->
	<?php
}
?>