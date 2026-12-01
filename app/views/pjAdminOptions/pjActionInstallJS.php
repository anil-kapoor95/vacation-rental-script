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
			<h3><?php __('infoJavascriptInstall'); ?></h3>
		</div>
	</div>
	<div class="tabs-container tabs-reservations m-b-lg">
		<ul class="nav nav-tabs" role="tablist">
			<li role="presentation" class="<?php echo $js_tab == 'listing' ? 'active' : NULL;?>"><a href="#js_listing" aria-controls="listing" role="tab" data-toggle="tab" aria-expanded="true"><?php __('lblInstallListing'); ?></a></li>
			<li role="presentation" class="<?php echo $js_tab == 'search' ? 'active' : NULL;?>"><a href="#js_search" aria-controls="search" role="tab" data-toggle="tab" aria-expanded="false"><?php __('lblInstallSearch'); ?></a></li>
			<li role="presentation" class="<?php echo $js_tab == 'featured' ? 'active' : NULL;?>"><a href="#js_featured" aria-controls="featured" role="tab" data-toggle="tab" aria-expanded="false"><?php __('lblInstallFeatured'); ?></a></li>
			<li role="presentation" class="<?php echo $js_tab == 'seo' ? 'active' : NULL;?>"><a href="#js_seo" aria-controls="seo" role="tab" data-toggle="tab" aria-expanded="false"><?php __('lblInstallSeo'); ?></a></li>
		</ul>
		<div class="tab-content">
			<div role="tabpanel" class="tab-pane<?php echo $js_tab == 'listing' ? ' active' : NULL;?>" id="js_listing">
				<div class="panel-body form-horizontal">
					<p class="alert alert-info alert-with-icon m-t-xs"><i class="fa fa-info-circle"></i> <?php __('lblInstallJS1Title') ?></p>
					<form action="<?php echo PJ_INSTALL_URL; ?>index.php?controller=pjAdminOptions&amp;action=pjActionUpdate" method="post" class="">
        				<input type="hidden" name="options_update" value="1" />
        				<input type="hidden" name="csrf_token" value="<?php echo pjAppController::getCsrfToken(); ?>" />
        				<input type="hidden" name="next_action" value="pjActionInstallJS" />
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
                                    					<input type="text" class="form-control" name="i18n[<?php echo $v['id']; ?>][o_js_listing_page]" value="<?php echo htmlspecialchars(stripslashes(@$tpl['arr']['i18n'][$v['id']]['o_js_listing_page'])); ?>" data-msg-required="<?php __('pj_field_required', false, true);?>">	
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
    									<select class="form-control js_install_locale" name="js_install_locale">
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
						
					<p class="alert alert-info alert-with-icon m-t-xs"><i class="fa fa-info-circle"></i> <?php __('lblInstallCode') ?></p>
					
					<div class="row">
							<div class="col-lg-8">
								<div class="form-group">
									<label class="col-lg-3 col-md-4 control-label"><?php __('lblInstallJs1_1');?></label>

									<div class="col-lg-9 col-md-8">
									<?php
									if((int) $tpl['option_arr']['o_hide_language_selector'] == 0)
									{
									?>
										<textarea class="form-control textarea_install" id="install_code" rows="8">
&lt;link href="<?php echo PJ_INSTALL_URL.PJ_FRAMEWORK_LIBS_PATH . 'pj/css/'; ?>pj.bootstrap.min.css" type="text/css" rel="stylesheet" /&gt;
&lt;link href="<?php echo PJ_INSTALL_URL; ?>index.php?controller=pjFrontEnd&action=pjActionLoadCss" type="text/css" rel="stylesheet" /&gt;
&lt;script type="text/javascript" src="<?php echo PJ_INSTALL_URL; ?>index.php?controller=pjFrontEnd&action=pjActionLoad"&gt;&lt;/script&gt;</textarea>
<?php
									}else{
									    reset($tpl['menu_locale_arr']);
									    $first_key = key($tpl['menu_locale_arr']);
									    ?>
										<textarea class="form-control textarea_install" id="install_code" rows="8">
&lt;link href="<?php echo PJ_INSTALL_URL.PJ_FRAMEWORK_LIBS_PATH . 'pj/css/'; ?>pj.bootstrap.min.css" type="text/css" rel="stylesheet" /&gt;
&lt;link href="<?php echo PJ_INSTALL_URL; ?>index.php?controller=pjFrontEnd&action=pjActionLoadCss" type="text/css" rel="stylesheet" /&gt;
&lt;script type="text/javascript" src="<?php echo PJ_INSTALL_URL; ?>index.php?controller=pjFrontEnd&action=pjActionLoad&locale=<?php echo $first_key;?>"&gt;&lt;/script&gt;</textarea>
<?php
									}
?>
									</div>
                            	</div>
							</div>

							<div style="display:none" id="hidden_code">&lt;link href="<?php echo PJ_INSTALL_URL.PJ_FRAMEWORK_LIBS_PATH . 'pj/css/'; ?>pj.bootstrap.min.css" type="text/css" rel="stylesheet" /&gt;
&lt;link href="<?php echo PJ_INSTALL_URL; ?>index.php?controller=pjFrontEnd&action=pjActionLoadCss" type="text/css" rel="stylesheet" /&gt;
&lt;script type="text/javascript" src="<?php echo PJ_INSTALL_URL; ?>index.php?controller=pjFrontEnd&action=pjActionLoadJS"&gt;&lt;/script&gt;</div>
						</div>
				</div>
			</div>
			<div role="tabpanel" class="tab-pane<?php echo $js_tab == 'search' ? ' active' : NULL;?>" id="js_search">
				<div class="panel-body form-horizontal">
					<p class="alert alert-info alert-with-icon m-t-xs"><i class="fa fa-info-circle"></i> <?php __('lblInstallJS2Title') ?></p>
    				<div class="row">
                        <div class="col-lg-8">
                        	<h2><?php __('lblInstallConfig');?></h2>
        					<div class="form-group">
								<label class="col-lg-3 col-md-4 control-label"><?php __('lblInstallConfigLocale'); ?></label>
								<div class="col-lg-5 col-md-7">
									<select class="form-control js_install_search_locale" name="js_install_search_locale">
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
						
					<p class="alert alert-info alert-with-icon m-t-xs"><i class="fa fa-info-circle"></i> <?php __('lblInstallCodeJsSearch') ?></p>
					
					<div class="row">
							<div class="col-lg-8">
								<div class="form-group">
									<label class="col-lg-3 col-md-4 control-label"><?php __('lblInstallJs1_1');?></label>

									<div class="col-lg-9 col-md-8">
									<?php
									if((int) $tpl['option_arr']['o_hide_language_selector'] == 0)
									{
									?>
										<textarea class="form-control textarea_install" id="install_search_code" rows="8">
&lt;link href="<?php echo PJ_INSTALL_URL.PJ_FRAMEWORK_LIBS_PATH . 'pj/css/'; ?>pj.bootstrap.min.css" type="text/css" rel="stylesheet" /&gt;
&lt;link href="<?php echo PJ_INSTALL_URL; ?>index.php?controller=pjFrontEnd&action=pjActionLoadSearchCss" type="text/css" rel="stylesheet" /&gt;
&lt;script type="text/javascript" src="<?php echo PJ_INSTALL_URL; ?>index.php?controller=pjFrontEnd&action=pjActionLoadSearch"&gt;&lt;/script&gt;</textarea>
<?php
									}else{
									    reset($tpl['menu_locale_arr']);
									    $first_key = key($tpl['menu_locale_arr']);
									    ?>
										<textarea class="form-control textarea_install" id="install_search_code" rows="8">
&lt;link href="<?php echo PJ_INSTALL_URL.PJ_FRAMEWORK_LIBS_PATH . 'pj/css/'; ?>pj.bootstrap.min.css" type="text/css" rel="stylesheet" /&gt;
&lt;link href="<?php echo PJ_INSTALL_URL; ?>index.php?controller=pjFrontEnd&action=pjActionLoadSearchCss" type="text/css" rel="stylesheet" /&gt;
&lt;script type="text/javascript" src="<?php echo PJ_INSTALL_URL; ?>index.php?controller=pjFrontEnd&action=pjActionLoadSearch&locale=<?php echo $first_key;?>"&gt;&lt;/script&gt;</textarea>
<?php
									}
?>
									</div>
                            	</div>
							</div>

							<div style="display:none" id="hidden_search_code">&lt;link href="<?php echo PJ_INSTALL_URL.PJ_FRAMEWORK_LIBS_PATH . 'pj/css/'; ?>pj.bootstrap.min.css" type="text/css" rel="stylesheet" /&gt;
&lt;link href="<?php echo PJ_INSTALL_URL; ?>index.php?controller=pjFrontEnd&action=pjActionLoadSearchCss" type="text/css" rel="stylesheet" /&gt;
&lt;script type="text/javascript" src="<?php echo PJ_INSTALL_URL; ?>index.php?controller=pjFrontEnd&action=pjActionLoadSearchJS"&gt;&lt;/script&gt;</div>
						</div>
				</div>
			</div>
			<div role="tabpanel" class="tab-pane<?php echo $js_tab == 'featured' ? ' active' : NULL;?>" id="js_featured">
				<div class="panel-body form-horizontal">
					<p class="alert alert-info alert-with-icon m-t-xs"><i class="fa fa-info-circle"></i> <?php __('lblInstallJS3Title') ?></p>
    				<div class="row">
                        <div class="col-lg-8">
                        	<h2><?php __('lblInstallConfig');?></h2>
                        	<div class="form-group">
                                <label class="col-lg-3 col-md-4 control-label"><?php __('lblIntegrateSearchForm');?></label>

                                <div class="col-lg-5 col-md-8">
                                    <div class="clearfix">
                                        <div class="switch onoffswitch-data pull-left">
                                            <div class="onoffswitch">
                                                <input type="checkbox" class="onoffswitch-checkbox" id="js_integrate_search_form" name="js_integrate_search_form">
                                                <label class="onoffswitch-label" for="js_integrate_search_form">
                                                    <span class="onoffswitch-inner" data-on="<?php __('plugin_base_yesno_ARRAY_T', false, true); ?>" data-off="<?php __('plugin_base_yesno_ARRAY_F', false, true); ?>"></span>
                                                    <span class="onoffswitch-switch"></span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
        					<div class="form-group">
								<label class="col-lg-3 col-md-4 control-label"><?php __('lblInstallConfigLocale'); ?></label>
								<div class="col-lg-5 col-md-7">
									<select class="form-control js_install_featured_locale" name="js_install_featured_locale">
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
						
					<p class="alert alert-info alert-with-icon m-t-xs"><i class="fa fa-info-circle"></i> <?php __('lblInstallCodeJsFeatured') ?></p>
					
					<div class="row">
							<div class="col-lg-8">
								<div class="form-group">
									<label class="col-lg-3 col-md-4 control-label"><?php __('lblInstallJs1_1');?></label>

									<div class="col-lg-9 col-md-8">
									<?php
									if((int) $tpl['option_arr']['o_hide_language_selector'] == 0)
									{
									?>
										<textarea class="form-control textarea_install" id="install_featured_code" rows="8">
&lt;link href="<?php echo PJ_INSTALL_URL.PJ_FRAMEWORK_LIBS_PATH . 'pj/css/'; ?>pj.bootstrap.min.css" type="text/css" rel="stylesheet" /&gt;
&lt;link href="<?php echo PJ_INSTALL_URL; ?>index.php?controller=pjFrontEnd&action=pjActionLoadFeaturedCss" type="text/css" rel="stylesheet" /&gt;
&lt;script type="text/javascript" src="<?php echo PJ_INSTALL_URL; ?>index.php?controller=pjFrontEnd&action=pjActionLoadFeatured"&gt;&lt;/script&gt;</textarea>
<?php
									}else{
									    reset($tpl['menu_locale_arr']);
									    $first_key = key($tpl['menu_locale_arr']);
									    ?>
										<textarea class="form-control textarea_install" id="install_featured_code" rows="8">
&lt;link href="<?php echo PJ_INSTALL_URL.PJ_FRAMEWORK_LIBS_PATH . 'pj/css/'; ?>pj.bootstrap.min.css" type="text/css" rel="stylesheet" /&gt;
&lt;link href="<?php echo PJ_INSTALL_URL; ?>index.php?controller=pjFrontEnd&action=pjActionLoadFeaturedCss" type="text/css" rel="stylesheet" /&gt;
&lt;script type="text/javascript" src="<?php echo PJ_INSTALL_URL; ?>index.php?controller=pjFrontEnd&action=pjActionLoadFeatured&locale=<?php echo $first_key;?>"&gt;&lt;/script&gt;</textarea>
<?php
									}
?>
									</div>
                            	</div>
							</div>

							<div style="display:none" id="hidden_featured_code">&lt;link href="<?php echo PJ_INSTALL_URL.PJ_FRAMEWORK_LIBS_PATH . 'pj/css/'; ?>pj.bootstrap.min.css" type="text/css" rel="stylesheet" /&gt;
&lt;link href="<?php echo PJ_INSTALL_URL; ?>index.php?controller=pjFrontEnd&action=pjActionLoadFeaturedCss" type="text/css" rel="stylesheet" /&gt;
&lt;script type="text/javascript" src="<?php echo PJ_INSTALL_URL; ?>index.php?controller=pjFrontEnd&action=pjActionLoadFeaturedJS"&gt;&lt;/script&gt;</div>
						</div>
				</div>
			</div>
			<div role="tabpanel" class="tab-pane<?php echo $js_tab == 'seo' ? ' active' : NULL;?>" id="js_seo">
				<div class="panel-body">
					<p class="alert alert-info alert-with-icon m-t-xs"><i class="fa fa-info-circle"></i> <?php __('infoInstallSEO'); ?></p>
					
					<div class="form-group">
						<label class="control-label"><?php __('lblInstallSeo_1');?></label>

						<input type="text" id="uri_page" class="form-control" value="myPage.php" />
					</div>
					<div class="form-group">
						<label class="control-label"><?php __('lblInstallSeo_2');?></label>

						<textarea class="form-control textarea_install" style="overflow: auto; height:50px">
&lt;meta name="fragment" content="!"&gt;</textarea>
					</div>
					<div class="form-group">
							<label class="control-label"><?php __('lblInstallSeo_3');?></label>

							<textarea class="form-control textarea_install" id="install_htaccess" style="overflow: auto; height:80px">
RewriteEngine On
RewriteCond %{QUERY_STRING} _escaped_fragment_=(.*)
RewriteRule ^myPage.php <?php echo PJ_INSTALL_FOLDER; ?>index.php?controller=pjFrontPublic&action=pjActionRouter&_escaped_fragment_=%1 [L,NC]</textarea>

			<div style="display: none" id="hidden_htaccess">RewriteEngine On
RewriteCond %{QUERY_STRING} _escaped_fragment_=(.*)
RewriteRule ^::URI_PAGE:: <?php echo PJ_INSTALL_FOLDER; ?>index.php?controller=pjFrontPublic&action=pjActionRouter&_escaped_fragment_=%1 [L,NC]</div>
					</div>
					<div class="form-group">
							<label class="control-label"><?php __('lblInstallSeo_4');?></label>

							<textarea class="form-control textarea_install" id="install_htaccess_remote" style="overflow: auto; height:80px">
RewriteEngine On
RewriteCond %{QUERY_STRING} _escaped_fragment_=(.*)
RewriteRule ^myPage.php <?php echo PJ_INSTALL_URL; ?>index.php?controller=pjFrontPublic&action=pjActionRouter&_escaped_fragment_=%1 [L,NC,R=302]</textarea>

			<div style="display: none" id="hidden_htaccess_remote">RewriteEngine On
RewriteCond %{QUERY_STRING} _escaped_fragment_=(.*)
RewriteRule ^::URI_PAGE:: <?php echo PJ_INSTALL_URL; ?>index.php?controller=pjFrontPublic&action=pjActionRouter&_escaped_fragment_=%1 [L,NC,R=302]</div>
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