<div class="row wrapper border-bottom white-bg page-heading">
    <div class="col-sm-12">
        <div class="row">
            <div class="col-sm-10">
                <h2><?php __('error_titles_ARRAY_AR21')?></h2>
            </div>
        </div><!-- /.row -->

        <p class="m-b-none"><i class="fa fa-info-circle"></i> <?php __('error_bodies_ARRAY_AR21')?></p>
    </div><!-- /.col-md-12 -->
</div>
<?php
$export_formats = __('export_formats', true, false);
$export_types = __('export_types', true, false);
$export_periods = __('export_periods', true, false);
?>
<div class="wrapper wrapper-content animated fadeInRight">
    <div class="tabs-container tabs-reservations m-b-lg">
    	
        <ul class="nav nav-tabs" role="tablist">
            <li role="presentation"><a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=pjAdminReservations&amp;action=pjActionIndex"><?php __('tabReservations'); ?></a></li>
            <li role="presentation"><a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=pjAdminReservations&amp;action=pjActionScheduler"><?php __('tabAvailability'); ?></a></li>
            <li role="presentation" class="active"><a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=pjAdminReservations&amp;action=pjActionExport"><?php __('tabExport'); ?></a></li>
        </ul>
		
        <div class="tab-content">
            <div role="tabpanel" class="tab-pane active" id="export">
                <div class="panel-body">
                    <form action="<?php echo $_SERVER['PHP_SELF']; ?>?controller=pjAdminReservations&amp;action=pjActionExport" method="post" id="frmExportReservations">
						<input type="hidden" name="reservations_export" value="1" />
						<input type="hidden" name="csrf_token" value="<?php echo pjAppController::getCsrfToken(); ?>" />
						<div class="row">
							<div class="col-lg-6 col-md-8 col-sm-12">
								<div class="form-group">
                                    <label class="control-label"><?php __('lblListingProperty'); ?></label>

                                    <select name="listing_id" id="export_listing_id" class="form-control">
                                        <?php
                    					foreach ($tpl['listing_arr'] as $k => $v)
                    					{
                    					    ?><option value="<?php echo $v['id']; ?>"<?php echo $controller->_post->toInt('listing_id') == $v['id'] ? ' selected="selected"' : null; ?>><?php echo pjSanitize::html($v['title']); ?></option><?php
                    					}
                    					?>
                                    </select>
                                </div>
							</div>
						</div>
                        <div class="row">
                            <div class="col-lg-3 col-md-4 col-sm-6">
                                <div class="form-group">
                                    <label class="control-label"><?php __('lblFormat'); ?></label>

                                    <select name="format" id="format" class="form-control">
                                        <?php
                    					foreach ($export_formats as $k => $v)
                    					{
                    						?><option value="<?php echo $k; ?>"<?php echo $controller->_post->toString('format') == $k ? ' selected="selected"' : null; ?>><?php echo pjSanitize::html($v); ?></option><?php
                    					}
                    					?>
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-4 col-sm-6">
                                <div class="form-group">
                                    <label class="control-label"><?php __('lblType'); ?></label>

                                    <div class="m-t-xs">
                                        <div class="clearfix">
                                            <div class="pull-left m-r-lg">
                                                <label>
                                                    <input type="radio" name="type" id="file" value="file"<?php echo $controller->_post->check('type') ? ($controller->_post->toString('type') == 'file' ? ' checked="checked"' : null) : ' checked="checked"'; ?> class="i-checks"/>
                                                    <?php echo $export_types['file'];?>
                                                </label>
                                            </div>

                                            <div class="pull-left">
                                                <label>
                                                    <input type="radio" name="type" id="feed" value="feed"<?php echo $controller->_post->check('type')  ? ($controller->_post->toString('type') == 'feed' ? ' checked="checked"' : null) : null; ?> class="i-checks"/>
                                                    <?php echo $export_types['feed'];?>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div><!-- /.col-md-3 -->

                        <div class="row tsPassowrdContainer" style="display:<?php echo isset($_POST['type']) ? ($_POST['type'] == 'file' ? ' none' : ' block' ) : ' none'; ?>">
                            <div class="col-lg-3 col-md-4 col-sm-6">
                                <div class="form-group">
                                    <label class="control-label"><?php __('lblEnterPassword');?></label>

                                    <input type="text" id="feed_password" name="password" class="form-control" value="<?php echo $controller->_post->check('password') ? $controller->_post->toString('password') : null; ?>"/>
                                </div>
                            </div>
                        </div>

                        <label class="control-label"><?php __('tabReservations'); ?></label>

                        <div class="row">
                            <div class="col-lg-3 col-md-4 col-sm-6">
                                <div class="form-group">
                                    <select name="period" id="export_period" class="form-control">
                                        <option value="next"<?php echo $controller->_post->check('period') ? ($controller->_post->toString('period') == 'next' ? ' selected="selected"' : null) : ' selected="selected"'; ?>><?php echo pjSanitize::html($export_periods['next']); ?></option>
										<option value="last"<?php echo $controller->_post->check('period') ? ($controller->_post->toString('period') == 'last' ? ' selected="selected"' : null) : null; ?>><?php echo pjSanitize::html($export_periods['last']); ?></option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-4 col-sm-6">
                                <div id="next_label" class="form-group" style="display:<?php echo $controller->_post->check('period') ? ($controller->_post->toString('period') == 'next' ? ' block' : ' none') : ' block'; ?>;">
                                    <select name="coming_period" id="coming_period" class="form-control">
                                        <?php
                						foreach(__('coming_arr', true) as $k => $v)
                						{
                						    ?><option value="<?php echo $k;?>"<?php echo $controller->_post->check('coming_period') ? ($controller->_post->toString('coming_period') == $k ? ' selected="selected"' : null) : null; ?>><?php echo $v;?></option><?php 
                						} 
                						?>
                                    </select>
                                </div>
                                <div id="last_label" class="form-group" style="display:<?php echo $controller->_post->check('period') ? ($controller->_post->toString('period') == 'last' ? ' block' : ' none') : ' none'; ?>;">
                                    <select name="made_period" id="made_period" class="form-control">
                                        <?php
                						foreach(__('made_arr', true) as $k => $v)
                						{
                						    ?><option value="<?php echo $k;?>"<?php echo $controller->_post->check('made_period') ? ($controller->_post->toString('made_period') == $k ? ' selected="selected"' : null) : null; ?>><?php echo $v;?></option><?php 
                						} 
                						?>
                                    </select>
                                </div>
                            </div>
                        </div>
                       
                        <div class="hr-line-dashed"></div>

                        <div class="clearfix">
                        	<button type="submit" class="ladda-button btn btn-primary btn-lg btn-phpjabbers-loader pull-left" data-style="zoom-in" style="margin-right: 15px;">
                                <span class="ladda-label" id="tsSubmitButton"><?php $controller->_post->check('type') ? ($controller->_post->toString('type') == 'file' ? __('btnExport') : __('btnGetFeedURL') ) :  __('btnExport'); ?></span>
                                <?php include $controller->getConstant('pjBase', 'PLUGIN_VIEWS_PATH') . 'pjLayouts/elements/button-animation.php'; ?>
                            </button>
                        </div><!-- /.clearfix -->
                        
                        <?php
                        if($controller->_post->check('type') && $controller->_post->toString('type') == 'feed') 
                		{
                			?>
                			<div class="tsFeedContainer">
                    			<div class="hr-line-dashed"></div>
                    			<p class="alert alert-info alert-with-icon m-t-xs"><i class="fa fa-info-circle"></i> <?php  __('infoReservationFeedDesc');?></p>
                    			<div class="form-group">
                    				<textarea id="reservations_feed" name="reservations_feed" class="form-control" rows="3"><?php echo PJ_INSTALL_URL; ?>index.php?controller=pjFront&amp;action=pjActionExportFeed&amp;listing_id=<?php echo $controller->_post->toInt('listing_id'); ?>&amp;format=<?php echo $controller->_post->toString('format'); ?>&amp;type=<?php echo $controller->_post->toString('period'); ?>&amp;period=<?php echo $controller->_post->toString('period') == 'next' ? $controller->_post->toString('coming_period') : $controller->_post->toString('made_period'); ?><?php echo $controller->isOwner() ? '&amp;oid=' . $controller->getUserId() : '';?>&amp;p=<?php echo isset($tpl['password']) ? $tpl['password'] : null;?></textarea>
                    			</div>
                			</div>
                			<?php
                		} 
                		?>
                    </form>
                    
                    <?php
                    if($controller->_post->check('type') && $controller->_post->toString('type') == 'feed')
                	{ 
                		?>
                		<div class="ibox-content no-margins no-padding no-top-border tsFeedContainer">
                			<div id="export_grid"></div>
                		</div>
                		<?php
                	} 
                	?>
                </div>
            </div><!-- /.tab-pane -->
            
        </div><!-- /.tab-content -->
    </div><!-- /.tabs-container tabs-reservations m-b-lg -->
</div><!-- /.wrapper wrapper-content animated fadeInRight -->

<script type="text/javascript">
var myLabel = myLabel || {};
myLabel.btn_export = <?php x__encode('btnExport'); ?>;
myLabel.btn_get_url = <?php x__encode('btnGetFeedURL'); ?>;

var pjGrid = pjGrid || {};
pjGrid.queryString = "";
<?php
if ($controller->_post->toInt('listing_id') > 0)
{
    ?>pjGrid.queryString += "&listing_id=<?php echo $controller->_post->toInt('listing_id'); ?>";<?php
}
?>
var myLabel = myLabel || {};
myLabel.choose = <?php x__encode('lblChoose');?>;
myLabel.format = <?php x__encode('lblFormat'); ?>;
myLabel.reservations = <?php x__encode('tabReservations'); ?>;
myLabel.period = <?php x__encode('lblPeriod'); ?>;
myLabel.delete_selected = <?php x__encode('vr_delete_selected'); ?>;
myLabel.delete_confirmation = <?php x__encode('vr_delete_confirmation'); ?>;
</script>