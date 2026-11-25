<?php
$titles = __('error_titles', true);
$bodies = __('error_bodies', true);
$yesno = __('_yesno', true);
$tab = 'listing';
if($controller->_get->check('tab'))
{
    $tab = $controller->_get->toString('tab');
}
$js_tab = 'listing';
if($controller->_get->check('js_tab'))
{
    $js_tab = $controller->_get->toString('js_tab');
}
?>
<div class="row wrapper border-bottom white-bg page-heading">
    <div class="col-sm-12">
        <div class="row">
            <div class="col-lg-9 col-md-8 col-sm-6">
                <h2><?php __('infoInstallTitle'); ?></h2>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 btn-group-languages">
                <?php if ($tpl['is_flag_ready']) : ?>
				<div class="multilang"></div>
				<?php endif; ?>
        	</div>
        </div>

        <p class="m-b-none"><i class="fa fa-info-circle"></i><?php __('infoInstallDesc'); ?></p>
    </div>
</div>

<div class="wrapper wrapper-content animated fadeInRight">
	
	<div class="ibox float-e-margins">
		<div class="ibox-content ibox-heading">
			<h3><?php __('infoPHPIncluded'); ?></h3>
		</div>
	</div>
	
	<div class="tabs-container tabs-reservations m-b-lg">
       	<ul class="nav nav-tabs" role="tablist">
			<li role="presentation" class="<?php echo $tab == 'listing' ? 'active' : NULL;?>"><a href="#listing" aria-controls="listing" role="tab" data-toggle="tab" aria-expanded="true"><?php __('lblInstallListing'); ?></a></li>
			<li role="presentation" class="<?php echo $tab == 'search' ? 'active' : NULL;?>"><a href="#search" aria-controls="search" role="tab" data-toggle="tab" aria-expanded="false"><?php __('lblInstallSearch'); ?></a></li>
			<li role="presentation" class="<?php echo $tab == 'featured' ? 'active' : NULL;?>"><a href="#featured" aria-controls="featured" role="tab" data-toggle="tab" aria-expanded="false"><?php __('lblInstallFeatured'); ?></a></li>
			<li role="presentation" class="<?php echo $tab == 'optional' ? 'active' : NULL;?>"><a href="#optional" aria-controls="optional" role="tab" data-toggle="tab" aria-expanded="false"><?php __('lblInstallOptional'); ?></a></li>
			<li role="presentation" class="<?php echo $tab == 'seo' ? 'active' : NULL;?>"><a href="#seo" aria-controls="seo" role="tab" data-toggle="tab" aria-expanded="false"><?php __('lblInstallSeo'); ?></a></li>
		</ul>

		<div class="tab-content">
			<div role="tabpanel" class="tab-pane<?php echo $tab == 'listing' ? ' active' : NULL;?>" id="listing">
				
				<div class="panel-body form-horizontal">
				
					<p class="alert alert-info alert-with-icon m-t-xs"><i class="fa fa-info-circle"></i> <?php __('lblInstallPhp1Title') ?></p>
					
					<form action="<?php echo PJ_INSTALL_URL; ?>index.php?controller=pjAdminOptions&amp;action=pjActionUpdate" method="post" class="">
        				<input type="hidden" name="options_update" value="1" />
        				<input type="hidden" name="csrf_token" value="<?php echo pjAppController::getCsrfToken(); ?>" />
        				<input type="hidden" name="next_action" value="pjActionInstallPHP" />
        				<div class="row">
                            <div class="col-lg-8">
                            	
                                <h2><?php __('lblInstallConfig');?></h2>
                                
                				<?php
            					foreach ($tpl['lp_arr'] as $v)
            					{
            					    ?>
                                    <div class="form-group pj-multilang-wrap" data-index="<?php echo $v['id']; ?>" style="display: <?php echo (int) $v['is_default'] === 1 ? NULL : 'none'; ?>">
        								<label class="col-lg-3 col-md-4 control-label"><?php __('lblPageURL');?></label>
        								<div class="col-lg-9 col-md-8">
        									<div class="row">
        										<div class="col-lg-9 col-md-8">
        											<div class="<?php echo $tpl['is_flag_ready'] ? 'input-group' : '';?>" data-index="<?php echo $v['id']; ?>">
                                    					<input type="text" class="form-control" name="i18n[<?php echo $v['id']; ?>][o_listing_page]" value="<?php echo htmlspecialchars(stripslashes(@$tpl['arr']['i18n'][$v['id']]['o_listing_page'])); ?>" data-msg-required="<?php __('pj_field_required', false, true);?>">	
                                    					<?php if ($tpl['is_flag_ready']) : ?>
                                    					<span class="input-group-addon pj-multilang-input"><img src="<?php echo PJ_INSTALL_URL . PJ_FRAMEWORK_LIBS_PATH . 'pj/img/flags/' . $v['file']; ?>" alt="<?php echo pjSanitize::html($v['name']); ?>"></span>
                                    					<?php endif; ?>
                                    				</div>
                                    				<small><?php __('opt_o_listing_page');?></small>
        										</div>
        										<div class="col-lg-3 col-md-4">
        											<button type="submit" class="btn btn-primary"><?php __('btnSave'); ?></button>
        										</div>
        									</div>
                                        </div>
        							</div>
                                    <?php
                                }
            					?>
            					<div class="form-group">
    								<label class="col-lg-3 col-md-4 control-label"><?php __('lblInstallConfigLocale'); ?></label>
    								<div class="col-lg-5 col-md-7">
    									<select class="form-control install_locale" name="locale" data-area="#areaListings" data-box="#boxListings">
    										<?php
    										if((int) $tpl['option_arr']['o_hide_language_selector'] == 0)
    										{
        										?>
                    							<option value=""><?php __('lblInstallConfigLang'); ?></option>
                    							<?php
    										}
                							foreach ($tpl['menu_locale_arr'] as $locale)
                							{
                								?><option value="<?php echo $locale['id']; ?>"><?php echo pjSanitize::html($locale['title']); ?></option><?php
                							}
                							?>
                						</select>
                                    </div>
    							</div>
            				</div><!-- /.col-lg-8 -->
            			</div><!-- /.row -->
        			</form>
        			
        			<div class="hr-line-dashed"></div>
        			
        			<p class="alert alert-info alert-with-icon m-t-xs"><i class="fa fa-info-circle"></i> <?php __('lblInstallPhp1_1') ?></p>
        			
        			<textarea class="form-control textarea_install" rows="3">
&lt;?php
ob_start();
?&gt;</textarea>
					<br/>
        			<p class="alert alert-info alert-with-icon m-t-xs"><i class="fa fa-info-circle"></i> <?php __('lblInstallPhp1_2') ?></p>
        			
        			<textarea class="form-control textarea_install" rows="2">{VRL_LISTINGS}</textarea>
        			
        			<br/>
        			<p class="alert alert-info alert-with-icon m-t-xs"><i class="fa fa-info-circle"></i> <?php __('lblInstallPhp1_2a') ?></p>
        			
        			<textarea class="form-control textarea_install" rows="2">{VRL_META}</textarea>
        			
        			<br/>
        			<p class="alert alert-info alert-with-icon m-t-xs"><i class="fa fa-info-circle"></i> <?php __('lblInstallPhp1_3') ?></p>
        			
        			<textarea id="areaListings" class="form-control textarea_install" rows="3">
&lt;?php include '<?php echo dirname($_SERVER['SCRIPT_FILENAME']); ?>/app/views/pjLayouts/pjActionListings.php'; ?&gt;</textarea>
        			
        			<div id="boxListings" style="display: none">&lt;?php{LOCALE_START}{HIDE_START}include '<?php echo dirname($_SERVER['SCRIPT_FILENAME']); ?>/app/views/pjLayouts/pjActionListings.php';{LOCALE_END}?&gt;</div>
        			
				</div><!-- /.panel-body form-horizontal -->	
			</div><!-- /.tab-pane -->
            
			<div role="tabpanel" class="tab-pane<?php echo $tab == 'search' ? ' active' : NULL;?>" id="search">
				<div class="panel-body form-horizontal">
					<p class="alert alert-info alert-with-icon m-t-xs"><i class="fa fa-info-circle"></i> <?php __('lblInstallPhp2Title') ?></p>
					<div class="row">
                        <div class="col-lg-8">
                        	<h2><?php __('lblInstallConfig');?></h2>
        					<div class="form-group">
								<label class="col-lg-3 col-md-4 control-label"><?php __('lblInstallConfigLocale'); ?></label>
								<div class="col-lg-5 col-md-7">
									<select class="form-control install_locale" data-area="#areaSearch" data-box="#boxSearch" name="locale">
										<?php
										if((int) $tpl['option_arr']['o_hide_language_selector'] == 0)
										{
    										?>
                							<option value=""><?php __('lblInstallConfigLang'); ?></option>
                							<?php
										}
            							foreach ($tpl['menu_locale_arr'] as $locale)
            							{
            								?><option value="<?php echo $locale['id']; ?>"><?php echo pjSanitize::html($locale['title']); ?></option><?php
            							}
            							?>
            						</select>
                                </div>
							</div>
        				</div><!-- /.col-lg-8 -->
        			</div><!-- /.row -->
        			<div class="hr-line-dashed"></div>
							
					<p class="alert alert-info alert-with-icon m-t-xs"><i class="fa fa-info-circle"></i> <?php __('lblInstallSearch_1') ?></p>
					<textarea class="form-control textarea_install" rows="3">
&lt;?php
ob_start();
?&gt;</textarea>
					<br/>
					<p class="alert alert-info alert-with-icon m-t-xs"><i class="fa fa-info-circle"></i> <?php __('lblInstallSearch_2') ?></p>
					<textarea class="form-control textarea_install" rows="2">{VRL_SEARCH}</textarea>
					
					<br/>
					<p class="alert alert-info alert-with-icon m-t-xs"><i class="fa fa-info-circle"></i> <?php __('lblInstallSearch_3') ?></p>
							<textarea id="areaSearch" class="form-control textarea_install" rows="3">
&lt;?php include '<?php echo dirname($_SERVER['SCRIPT_FILENAME']); ?>/app/views/pjLayouts/pjActionSearch.php'; ?&gt;</textarea>
					<div id="boxSearch" style="display: none">&lt;?php{LOCALE_START}{HIDE_START}include '<?php echo dirname($_SERVER['SCRIPT_FILENAME']); ?>/app/views/pjLayouts/pjActionSearch.php';{LOCALE_END}?&gt;</div>
				</div><!-- /.panel-body form-horizontal -->	
			</div><!-- /.tab-pane -->
			
			<div role="tabpanel" class="tab-pane<?php echo $tab == 'featured' ? ' active' : NULL;?>" id="featured">
				<div class="panel-body form-horizontal">
					<p class="alert alert-info alert-with-icon m-t-xs"><i class="fa fa-info-circle"></i> <?php __('lblInstallPhp3Title') ?></p>
					<div class="row">
                        <div class="col-lg-8">
                        	<h2><?php __('lblInstallConfig');?></h2>
                        	
							<div class="form-group">
                                <label class="col-lg-3 col-md-4 control-label"><?php __('lblIntegrateSearchForm');?></label>

                                <div class="col-lg-5 col-md-8">
                                    <div class="clearfix">
                                        <div class="switch onoffswitch-data pull-left">
                                            <div class="onoffswitch">
                                                <input type="checkbox" class="onoffswitch-checkbox" id="integrate_search_form" name="integrate_search_form">
                                                <label class="onoffswitch-label" for="integrate_search_form">
                                                    <span class="onoffswitch-inner" data-on="<?php __('plugin_base_yesno_ARRAY_T', false, true); ?>" data-off="<?php __('plugin_base_yesno_ARRAY_F', false, true); ?>"></span>
                                                    <span class="onoffswitch-switch"></span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
        					<div class="form-group">
								<label class="col-lg-3 col-md-4 control-label"><?php __('lblInstallConfig'); ?></label>
								<div class="col-lg-5 col-md-7">
									<select class="form-control install_locale" data-area="#areaFeatured" data-box="#boxFeatured" name="locale">
										<?php
										if((int) $tpl['option_arr']['o_hide_language_selector'] == 0)
										{
    										?>
                							<option value=""><?php __('lblInstallConfigLang'); ?></option>
                							<?php
										}
            							foreach ($tpl['menu_locale_arr'] as $locale)
            							{
            								?><option value="<?php echo $locale['id']; ?>"><?php echo pjSanitize::html($locale['title']); ?></option><?php
            							}
            							?>
            						</select>
                                </div>
							</div>
							
        				</div><!-- /.col-lg-8 -->
        			</div><!-- /.row -->
        			<div class="hr-line-dashed"></div>
							
					<p class="alert alert-info alert-with-icon m-t-xs"><i class="fa fa-info-circle"></i> <?php __('lblInstallFeat_1') ?></p>
					<textarea id="featured_ob_start" class="form-control textarea_install" rows="3">
&lt;?php
ob_start();
?&gt;</textarea>
					<br/>
					<p class="alert alert-info alert-with-icon m-t-xs"><i class="fa fa-info-circle"></i> <?php __('lblInstallFeat_2') ?></p>
					<textarea class="form-control textarea_install" rows="2">{VRL_FEATURED}</textarea>
					
					<br/>
					<p class="alert alert-info alert-with-icon m-t-xs"><i class="fa fa-info-circle"></i> <?php __('lblInstallPhp1_2a') ?></p>
					<textarea class="form-control textarea_install" rows="2">{VRL_META}</textarea>
					
					<br/>
					<p class="alert alert-info alert-with-icon m-t-xs"><i class="fa fa-info-circle"></i> <?php __('lblInstallFeat_3') ?></p>
					<textarea id="areaFeatured" class="form-control textarea_install" rows="3">
&lt;?php include '<?php echo dirname($_SERVER['SCRIPT_FILENAME']); ?>/app/views/pjLayouts/pjActionFeatured.php'; ?&gt;</textarea>

					<div id="boxFeatured" style="display: none">&lt;?php{LOCALE_START}{HIDE_START}include '<?php echo dirname($_SERVER['SCRIPT_FILENAME']); ?>/app/views/pjLayouts/pjActionFeatured.php';{LOCALE_END}?&gt;</div>
				</div><!-- /.panel-body form-horizontal -->	
			</div><!-- /.tab-pane -->
			
			<div role="tabpanel" class="tab-pane<?php echo $tab == 'optional' ? ' active' : NULL;?>" id="optional">
				<div class="panel-body form-horizontal">
					<p class="alert alert-info alert-with-icon m-t-xs"><i class="fa fa-info-circle"></i> <?php __('lblInstallPhp4Title') ?></p>
					<form action="<?php echo PJ_INSTALL_URL; ?>index.php?controller=pjAdminOptions&amp;action=pjActionUpdate" method="post">
					<input type="hidden" name="options_update" value="1" />
					<input type="hidden" name="next_action" value="pjActionInstallPHP" />
					<input type="hidden" name="tab" value="optional" />
    					<div class="row">
                            <div class="col-lg-8">
                            	<h2><?php __('lblInstallConfig');?></h2>
            					<?php
            					foreach ($tpl['o_arr'] as $item)
            					{
            						if (in_array($item['key'], array('o_seo_url')))
            						{
            						    $option = $item;
            							?>
            							<div class="form-group">
            								<label class="col-lg-3 col-md-4 control-label"><?php __('opt_' . $item['key']); ?></label>
            								<div class="col-lg-5 col-md-7">
            									<?php include dirname(__FILE__) . '/elements/switch.php';?>
                                            </div>
            							</div>
            							<?php
            							
            						}
            					}
            					?>
            					
            					<div class="form-group">
            						<label class="col-lg-3 col-md-4 control-label">&nbsp;</label>
            						<div class="col-lg-5 col-md-7">
            							<button type="submit" class="btn btn-primary"><?php __('btnSave'); ?></button>
            						</div>
            					</div>
            					
            					
            				</div><!-- /.col-lg-8 -->
            			</div><!-- /.row -->
            			<div class="hr-line-dashed"></div>
            			<p class="alert alert-info alert-with-icon m-t-xs"><i class="fa fa-info-circle"></i> <?php __('lblInstallPhp1_4') ?></p>		
    					<?php
    					foreach ($tpl['lp_arr'] as $v)
    					{
    					    $listing_page = @$tpl['arr']['i18n'][$v['id']]['o_listing_page'];
                			$parts = parse_url($listing_page);
                			$prefix = NULL;
                			if (substr($parts['path'], -1) !== "/")
                			{
                				$prefix = basename($parts['path']);
                			}
                			if (isset($parts['query']) && !empty($parts['query']))
                			{
                				$prefix .= "?" . $parts['query'];
                			}
                			$prefix .= (strpos($prefix, "?") === false) ? "?" : "&";
            			?>
            			<div class="pj-multilang-wrap" data-index="<?php echo $v['id']; ?>" style="display: <?php echo (int) $v['is_default'] === 1 ? NULL : 'none'; ?>">
            			<div class="<?php echo $tpl['is_flag_ready'] ? 'input-group' : '';?>" data-index="<?php echo $v['id']; ?>">
						<textarea name="i18n[<?php echo $v['id']; ?>][textarea_install]" class="form-control textarea_install" rows="3">
RewriteEngine On
<?php
switch ($tpl['option_arr']['o_lang_store'])
{
	case 'session':
	    ?>RewriteRule ^(.*)-(\d+)-<?php echo substr($v['language_iso'], 0, 2);?>.html$ <?php echo $prefix; ?>controller=pjListings&action=pjActionView&id=$2 [L,NC,QSA]<?php
		break;
	case 'url':
		?>RewriteRule ^([a-z]{2})/(.*)-(\d+)-<?php echo substr($v['language_iso'], 0, 2);?>.html$ <?php echo $prefix; ?>controller=pjListings&action=pjActionView&language=$1&id=$3 [L,NC,QSA]<?php
		break;
}
?>
</textarea>
<?php if ($tpl['is_flag_ready']) : ?>
<span class="input-group-addon pj-multilang-input"><img src="<?php echo PJ_INSTALL_URL . PJ_FRAMEWORK_LIBS_PATH . 'pj/img/flags/' . $v['file']; ?>" alt="<?php echo pjSanitize::html($v['name']); ?>"></span>
<?php endif; ?>
</div>
</div>
<?php
    					}
?>
						<br/>
						<p class="alert alert-info alert-with-icon m-t-xs"><i class="fa fa-info-circle"></i> <?php __('lblInstallPhp1_5') ?></p>
    							<textarea class="form-control textarea_install" rows="2">
&lt;base href="<?php echo $listing_page; ?>" /&gt;</textarea>
						<br/>
						<p class="alert alert-info alert-with-icon m-t-xs"><i class="fa fa-info-circle"></i> <?php __('lblInstallFeat_4') ?></p>
						<textarea class="form-control textarea_install" rows="3">
&lt;?php
$VRL_SearchForm = true;
include '<?php echo dirname($_SERVER['SCRIPT_FILENAME']); ?>/app/views/pjLayouts/pjActionFeatured.php';
?&gt;</textarea>
            		</form>
				</div><!-- /.panel-body form-horizontal -->	
			</div><!-- /.tab-pane -->
			
			<div role="tabpanel" class="tab-pane<?php echo $tab == 'seo' ? ' active' : NULL;?>" id="seo">
				<div class="panel-body form-horizontal">
					<form action="<?php echo PJ_INSTALL_URL; ?>index.php?controller=pjAdminOptions&amp;action=pjActionUpdate" method="post">
					<input type="hidden" name="options_update" value="1" />
					<input type="hidden" name="next_action" value="pjActionInstallPHP" />
					<input type="hidden" name="tab" value="seo" />
    					<div class="row">
                            <div class="col-lg-8">
                            	<div class="m-t-sm m-b-sm">
                                    <h2><?php __('lblHomePage');?></h2>

                                    <?php
                                	foreach ($tpl['lp_arr'] as $v)
                                	{
                                	    ?>
                                        <div class="form-group pj-multilang-wrap" data-index="<?php echo $v['id']; ?>" style="display: <?php echo (int) $v['is_default'] === 1 ? NULL : 'none'; ?>">
                                            <label class="col-lg-3 col-md-4 control-label"><?php __('lblListingMetaTitle'); ?></label>
                                            <div class="col-lg-9 col-md-8">                        
                                                <div class="<?php echo $tpl['is_flag_ready'] ? 'input-group' : '';?>" data-index="<?php echo $v['id']; ?>">
                                					<input type="text" class="form-control" name="i18n[<?php echo $v['id']; ?>][home_meta_title]" value="<?php echo htmlspecialchars(stripslashes(@$tpl['arr']['i18n'][$v['id']]['home_meta_title'])); ?>" data-msg-required="<?php __('pj_field_required', false, true);?>">	
                                					<?php if ($tpl['is_flag_ready']) : ?>
                                					<span class="input-group-addon pj-multilang-input"><img src="<?php echo PJ_INSTALL_URL . PJ_FRAMEWORK_LIBS_PATH . 'pj/img/flags/' . $v['file']; ?>" alt="<?php echo pjSanitize::html($v['name']); ?>"></span>
                                					<?php endif; ?>
                                				</div>
                                			</div>
                                        </div>
                                        <?php
                                    }
                                	
                                	foreach ($tpl['lp_arr'] as $v)
                                	{
                                	    ?>
                                        <div class="form-group pj-multilang-wrap" data-index="<?php echo $v['id']; ?>" style="display: <?php echo (int) $v['is_default'] === 1 ? NULL : 'none'; ?>">
                                            <label class="col-lg-3 col-md-4 control-label"><?php __('lblListingMetaKeywords'); ?></label>
                                            <div class="col-lg-9 col-md-8">                        
                                                <div class="<?php echo $tpl['is_flag_ready'] ? 'input-group' : '';?>" data-index="<?php echo $v['id']; ?>">
                                					<input type="text" class="form-control" name="i18n[<?php echo $v['id']; ?>][home_meta_keywords]" value="<?php echo htmlspecialchars(stripslashes(@$tpl['arr']['i18n'][$v['id']]['home_meta_keywords'])); ?>" data-msg-required="<?php __('pj_field_required', false, true);?>">	
                                					<?php if ($tpl['is_flag_ready']) : ?>
                                					<span class="input-group-addon pj-multilang-input"><img src="<?php echo PJ_INSTALL_URL . PJ_FRAMEWORK_LIBS_PATH . 'pj/img/flags/' . $v['file']; ?>" alt="<?php echo pjSanitize::html($v['name']); ?>"></span>
                                					<?php endif; ?>
                                				</div>
                                			</div>
                                        </div>
                                        <?php
                                    }
                                    foreach ($tpl['lp_arr'] as $v)
                                    {
                                        ?>
                                        <div class="form-group pj-multilang-wrap" data-index="<?php echo $v['id']; ?>" style="display: <?php echo (int) $v['is_default'] === 1 ? NULL : 'none'; ?>">
                                            <label class="col-lg-3 col-md-4 control-label"><?php __('lblMetaDescription'); ?></label>
                                            <div class="col-lg-9 col-md-8">                        
                                                <div class="<?php echo $tpl['is_flag_ready'] ? 'input-group' : '';?>" data-index="<?php echo $v['id']; ?>">
                                					<textarea class="form-control" name="i18n[<?php echo $v['id']; ?>][home_meta_description]" data-msg-required="<?php __('pj_field_required', false, true);?>" rows="4"><?php echo htmlspecialchars(stripslashes(@$tpl['arr']['i18n'][$v['id']]['home_meta_description'])); ?></textarea>	
                                					<?php if ($tpl['is_flag_ready']) : ?>
                                					<span class="input-group-addon pj-multilang-input"><img src="<?php echo PJ_INSTALL_URL . PJ_FRAMEWORK_LIBS_PATH . 'pj/img/flags/' . $v['file']; ?>" alt="<?php echo pjSanitize::html($v['name']); ?>"></span>
                                					<?php endif; ?>
                                				</div>
                                			</div>
                                        </div>
                                        <?php
                                    }
                                	?>
                                </div><!-- /.m-t-sm m-b-sm -->
                                <div class="hr-line-dashed"></div>
                                <div class="m-t-sm m-b-sm">
                                    <h2><?php __('lblMapPage');?></h2>

                                    <?php
                                	foreach ($tpl['lp_arr'] as $v)
                                	{
                                	    ?>
                                        <div class="form-group pj-multilang-wrap" data-index="<?php echo $v['id']; ?>" style="display: <?php echo (int) $v['is_default'] === 1 ? NULL : 'none'; ?>">
                                            <label class="col-lg-3 col-md-4 control-label"><?php __('lblListingMetaTitle'); ?></label>
                                            <div class="col-lg-9 col-md-8">                        
                                                <div class="<?php echo $tpl['is_flag_ready'] ? 'input-group' : '';?>" data-index="<?php echo $v['id']; ?>">
                                					<input type="text" class="form-control" name="i18n[<?php echo $v['id']; ?>][map_meta_title]" value="<?php echo htmlspecialchars(stripslashes(@$tpl['arr']['i18n'][$v['id']]['map_meta_title'])); ?>" data-msg-required="<?php __('pj_field_required', false, true);?>">	
                                					<?php if ($tpl['is_flag_ready']) : ?>
                                					<span class="input-group-addon pj-multilang-input"><img src="<?php echo PJ_INSTALL_URL . PJ_FRAMEWORK_LIBS_PATH . 'pj/img/flags/' . $v['file']; ?>" alt="<?php echo pjSanitize::html($v['name']); ?>"></span>
                                					<?php endif; ?>
                                				</div>
                                			</div>
                                        </div>
                                        <?php
                                    }
                                	
                                	foreach ($tpl['lp_arr'] as $v)
                                	{
                                	    ?>
                                        <div class="form-group pj-multilang-wrap" data-index="<?php echo $v['id']; ?>" style="display: <?php echo (int) $v['is_default'] === 1 ? NULL : 'none'; ?>">
                                            <label class="col-lg-3 col-md-4 control-label"><?php __('lblListingMetaKeywords'); ?></label>
                                            <div class="col-lg-9 col-md-8">                        
                                                <div class="<?php echo $tpl['is_flag_ready'] ? 'input-group' : '';?>" data-index="<?php echo $v['id']; ?>">
                                					<input type="text" class="form-control" name="i18n[<?php echo $v['id']; ?>][map_meta_keywords]" value="<?php echo htmlspecialchars(stripslashes(@$tpl['arr']['i18n'][$v['id']]['map_meta_keywords'])); ?>" data-msg-required="<?php __('pj_field_required', false, true);?>">	
                                					<?php if ($tpl['is_flag_ready']) : ?>
                                					<span class="input-group-addon pj-multilang-input"><img src="<?php echo PJ_INSTALL_URL . PJ_FRAMEWORK_LIBS_PATH . 'pj/img/flags/' . $v['file']; ?>" alt="<?php echo pjSanitize::html($v['name']); ?>"></span>
                                					<?php endif; ?>
                                				</div>
                                			</div>
                                        </div>
                                        <?php
                                    }
                                    foreach ($tpl['lp_arr'] as $v)
                                    {
                                        ?>
                                        <div class="form-group pj-multilang-wrap" data-index="<?php echo $v['id']; ?>" style="display: <?php echo (int) $v['is_default'] === 1 ? NULL : 'none'; ?>">
                                            <label class="col-lg-3 col-md-4 control-label"><?php __('lblMetaDescription'); ?></label>
                                            <div class="col-lg-9 col-md-8">                        
                                                <div class="<?php echo $tpl['is_flag_ready'] ? 'input-group' : '';?>" data-index="<?php echo $v['id']; ?>">
                                					<textarea class="form-control" name="i18n[<?php echo $v['id']; ?>][map_meta_description]" data-msg-required="<?php __('pj_field_required', false, true);?>" rows="4"><?php echo htmlspecialchars(stripslashes(@$tpl['arr']['i18n'][$v['id']]['map_meta_description'])); ?></textarea>	
                                					<?php if ($tpl['is_flag_ready']) : ?>
                                					<span class="input-group-addon pj-multilang-input"><img src="<?php echo PJ_INSTALL_URL . PJ_FRAMEWORK_LIBS_PATH . 'pj/img/flags/' . $v['file']; ?>" alt="<?php echo pjSanitize::html($v['name']); ?>"></span>
                                					<?php endif; ?>
                                				</div>
                                			</div>
                                        </div>
                                        <?php
                                    }
                                	?>
                                </div><!-- /.m-t-sm m-b-sm -->
                                <div class="hr-line-dashed"></div>
                                <div class="m-t-sm m-b-sm">
                                    <h2><?php __('lblLoginPage');?></h2>

                                    <?php
                                	foreach ($tpl['lp_arr'] as $v)
                                	{
                                	    ?>
                                        <div class="form-group pj-multilang-wrap" data-index="<?php echo $v['id']; ?>" style="display: <?php echo (int) $v['is_default'] === 1 ? NULL : 'none'; ?>">
                                            <label class="col-lg-3 col-md-4 control-label"><?php __('lblListingMetaTitle'); ?></label>
                                            <div class="col-lg-9 col-md-8">                        
                                                <div class="<?php echo $tpl['is_flag_ready'] ? 'input-group' : '';?>" data-index="<?php echo $v['id']; ?>">
                                					<input type="text" class="form-control" name="i18n[<?php echo $v['id']; ?>][login_meta_title]" value="<?php echo htmlspecialchars(stripslashes(@$tpl['arr']['i18n'][$v['id']]['login_meta_title'])); ?>" data-msg-required="<?php __('pj_field_required', false, true);?>">	
                                					<?php if ($tpl['is_flag_ready']) : ?>
                                					<span class="input-group-addon pj-multilang-input"><img src="<?php echo PJ_INSTALL_URL . PJ_FRAMEWORK_LIBS_PATH . 'pj/img/flags/' . $v['file']; ?>" alt="<?php echo pjSanitize::html($v['name']); ?>"></span>
                                					<?php endif; ?>
                                				</div>
                                			</div>
                                        </div>
                                        <?php
                                    }
                                	
                                	foreach ($tpl['lp_arr'] as $v)
                                	{
                                	    ?>
                                        <div class="form-group pj-multilang-wrap" data-index="<?php echo $v['id']; ?>" style="display: <?php echo (int) $v['is_default'] === 1 ? NULL : 'none'; ?>">
                                            <label class="col-lg-3 col-md-4 control-label"><?php __('lblListingMetaKeywords'); ?></label>
                                            <div class="col-lg-9 col-md-8">                        
                                                <div class="<?php echo $tpl['is_flag_ready'] ? 'input-group' : '';?>" data-index="<?php echo $v['id']; ?>">
                                					<input type="text" class="form-control" name="i18n[<?php echo $v['id']; ?>][login_meta_keywords]" value="<?php echo htmlspecialchars(stripslashes(@$tpl['arr']['i18n'][$v['id']]['login_meta_keywords'])); ?>" data-msg-required="<?php __('pj_field_required', false, true);?>">	
                                					<?php if ($tpl['is_flag_ready']) : ?>
                                					<span class="input-group-addon pj-multilang-input"><img src="<?php echo PJ_INSTALL_URL . PJ_FRAMEWORK_LIBS_PATH . 'pj/img/flags/' . $v['file']; ?>" alt="<?php echo pjSanitize::html($v['name']); ?>"></span>
                                					<?php endif; ?>
                                				</div>
                                			</div>
                                        </div>
                                        <?php
                                    }
                                    foreach ($tpl['lp_arr'] as $v)
                                    {
                                        ?>
                                        <div class="form-group pj-multilang-wrap" data-index="<?php echo $v['id']; ?>" style="display: <?php echo (int) $v['is_default'] === 1 ? NULL : 'none'; ?>">
                                            <label class="col-lg-3 col-md-4 control-label"><?php __('lblMetaDescription'); ?></label>
                                            <div class="col-lg-9 col-md-8">                        
                                                <div class="<?php echo $tpl['is_flag_ready'] ? 'input-group' : '';?>" data-index="<?php echo $v['id']; ?>">
                                					<textarea class="form-control" name="i18n[<?php echo $v['id']; ?>][login_meta_description]" data-msg-required="<?php __('pj_field_required', false, true);?>" rows="4"><?php echo htmlspecialchars(stripslashes(@$tpl['arr']['i18n'][$v['id']]['login_meta_description'])); ?></textarea>	
                                					<?php if ($tpl['is_flag_ready']) : ?>
                                					<span class="input-group-addon pj-multilang-input"><img src="<?php echo PJ_INSTALL_URL . PJ_FRAMEWORK_LIBS_PATH . 'pj/img/flags/' . $v['file']; ?>" alt="<?php echo pjSanitize::html($v['name']); ?>"></span>
                                					<?php endif; ?>
                                				</div>
                                			</div>
                                        </div>
                                        <?php
                                    }
                                	?>
                                </div><!-- /.m-t-sm m-b-sm -->
                                
                                <div class="hr-line-dashed"></div>
                                
                                <div class="form-group">
            						<label class="col-lg-3 col-md-4 control-label">&nbsp;</label>
            						<div class="col-lg-9 col-md-8">
            							<button type="submit" class="btn btn-primary"><?php __('btnSave'); ?></button>
            						</div>
            					</div>
            				</div>
            				
            			</div>
            		</form>
				</div><!-- /.panel-body form-horizontal -->	
			</div><!-- /.tab-pane -->
		</div>
    </div>
</div>

<script type="text/javascript">
var myLabel = myLabel || {};
myLabel.localeId = "<?php echo $controller->getLocaleId(); ?>";
myLabel.hideSelector = <?php echo (int) $tpl['option_arr']['o_hide_language_selector'] == 1 ? 'true' : 'false'; ?>;
</script>
<?php if ($tpl['is_flag_ready']) : ?>
<script type="text/javascript">
var pjBaseLocale = pjBaseLocale || {};
pjBaseLocale.langs = <?php echo $tpl['locale_str']; ?>;
pjBaseLocale.flagPath = "<?php echo PJ_FRAMEWORK_LIBS_PATH; ?>pj/img/flags/";
</script>
<?php endif; ?>