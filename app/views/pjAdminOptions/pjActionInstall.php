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
					<form action="<?php echo PJ_INSTALL_URL; ?>index.php?controller=pjAdminOptions&amp;action=pjActionUpdate" method="post" class="">
        				<input type="hidden" name="options_update" value="1" />
        				<input type="hidden" name="csrf_token" value="<?php echo pjAppController::getCsrfToken(); ?>" />
        				<input type="hidden" name="next_action" value="pjActionInstall" />
        				<div class="row">
                            <div class="col-lg-8">
                				<?php
            					$listing_page = NULL;
            					foreach ($tpl['o_arr'] as $item)
            					{
            						if ($item['key'] == 'o_listing_page')
            						{
            							$listing_page = $item['value'];
            							?>
            							<div class="form-group">
            								<label class="col-lg-3 col-md-4 control-label"><?php __('lblPageURL');?></label>
            								<div class="col-lg-9 col-md-8">
            									<div class="row">
            										<div class="col-lg-9 col-md-8">
            											<input type="text" name="value-<?php echo $item['type']; ?>-<?php echo $item['key']; ?>" class="form-control" value="<?php echo htmlspecialchars(stripslashes($item['value'])); ?>" />
            											<small><?php __('opt_' . $item['key']); ?></small>
            										</div>
            										<div class="col-lg-3 col-md-4">
            											<button type="submit" class="btn btn-primary"><?php __('btnSave'); ?></button>
            										</div>
            									</div>
                                            </div>
            							</div>
            							<?php
            							break;
            						}
            					}
            					?>
            					<div class="form-group">
    								<label class="col-lg-3 col-md-4 control-label"><?php __('lblInstallConfigLocale'); ?></label>
    								<div class="col-lg-5 col-md-7">
    									<select class="form-control js_install_locale" name="js_install_locale">
                							<option value=""><?php __('lblInstallConfigLang'); ?></option>
                							<?php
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
										<textarea class="form-control textarea_install" id="install_code" rows="8">
&lt;link href="<?php echo PJ_INSTALL_URL.PJ_FRAMEWORK_LIBS_PATH . 'pj/css/'; ?>pj.bootstrap.min.css" type="text/css" rel="stylesheet" /&gt;
&lt;link href="<?php echo PJ_INSTALL_URL; ?>index.php?controller=pjFrontEnd&action=pjActionLoadCss" type="text/css" rel="stylesheet" /&gt;
&lt;script type="text/javascript" src="<?php echo PJ_INSTALL_URL; ?>index.php?controller=pjFrontEnd&action=pjActionLoad"&gt;&lt;/script&gt;</textarea>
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
    				<div class="row">
                        <div class="col-lg-8">
        					<div class="form-group">
								<label class="col-lg-3 col-md-4 control-label"><?php __('lblInstallConfigLocale'); ?></label>
								<div class="col-lg-5 col-md-7">
									<select class="form-control js_install_search_locale" name="js_install_search_locale">
            							<option value=""><?php __('lblInstallConfigLang'); ?></option>
            							<?php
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
						
					<p class="alert alert-info alert-with-icon m-t-xs"><i class="fa fa-info-circle"></i> <?php __('lblInstallCode') ?></p>
					
					<div class="row">
							<div class="col-lg-8">
								<div class="form-group">
									<label class="col-lg-3 col-md-4 control-label"><?php __('lblInstallJs1_1');?></label>

									<div class="col-lg-9 col-md-8">
										<textarea class="form-control textarea_install" id="install_search_code" rows="8">
&lt;link href="<?php echo PJ_INSTALL_URL.PJ_FRAMEWORK_LIBS_PATH . 'pj/css/'; ?>pj.bootstrap.min.css" type="text/css" rel="stylesheet" /&gt;
&lt;link href="<?php echo PJ_INSTALL_URL; ?>index.php?controller=pjFrontEnd&action=pjActionLoadSearchCss" type="text/css" rel="stylesheet" /&gt;
&lt;script type="text/javascript" src="<?php echo PJ_INSTALL_URL; ?>index.php?controller=pjFrontEnd&action=pjActionLoadSearch"&gt;&lt;/script&gt;</textarea>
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
    				<div class="row">
                        <div class="col-lg-8">
        					<div class="form-group">
								<label class="col-lg-3 col-md-4 control-label"><?php __('lblInstallConfigLocale'); ?></label>
								<div class="col-lg-5 col-md-7">
									<select class="form-control js_install_featured_locale" name="js_install_featured_locale">
            							<option value=""><?php __('lblInstallConfigLang'); ?></option>
            							<?php
            							foreach ($tpl['menu_locale_arr'] as $locale)
            							{
            								?><option value="<?php echo $locale['id']; ?>"><?php echo pjSanitize::html($locale['title']); ?></option><?php
            							}
            							?>
            						</select>
                                </div>
							</div>
							<div class="form-group">
								<label class="col-lg-3 col-md-4 control-label"><?php __('lblIntegrateSearchForm'); ?></label>
								<div class="col-lg-5 col-md-7">
									<select class="form-control" name="js_integrate_search_form">
            							<?php
            							foreach ($yesno as $k => $v)
            							{
            								?><option value="<?php echo $k;?>"<?php echo $k=='F' ? 'selected="selected"' : NULL;?>><?php echo pjSanitize::html($v); ?></option><?php
            							}
            							?>
            						</select>
                                </div>
							</div>
        				</div><!-- /.col-lg-8 -->
        			</div><!-- /.row -->
        			
        			<div class="hr-line-dashed"></div>
						
					<p class="alert alert-info alert-with-icon m-t-xs"><i class="fa fa-info-circle"></i> <?php __('lblInstallCode') ?></p>
					
					<div class="row">
							<div class="col-lg-8">
								<div class="form-group">
									<label class="col-lg-3 col-md-4 control-label"><?php __('lblInstallJs1_1');?></label>

									<div class="col-lg-9 col-md-8">
										<textarea class="form-control textarea_install" id="install_featured_code" rows="8">
&lt;link href="<?php echo PJ_INSTALL_URL.PJ_FRAMEWORK_LIBS_PATH . 'pj/css/'; ?>pj.bootstrap.min.css" type="text/css" rel="stylesheet" /&gt;
&lt;link href="<?php echo PJ_INSTALL_URL; ?>index.php?controller=pjFrontEnd&action=pjActionLoadFeaturedCss" type="text/css" rel="stylesheet" /&gt;
&lt;script type="text/javascript" src="<?php echo PJ_INSTALL_URL; ?>index.php?controller=pjFrontEnd&action=pjActionLoadFeatured"&gt;&lt;/script&gt;</textarea>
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
					<form action="<?php echo PJ_INSTALL_URL; ?>index.php?controller=pjAdminOptions&amp;action=pjActionUpdate" method="post" class="">
        				<input type="hidden" name="options_update" value="1" />
        				<input type="hidden" name="next_action" value="pjActionInstall" />
        				<div class="row">
                            <div class="col-lg-8">
                				<?php
            					$listing_page = NULL;
            					foreach ($tpl['o_arr'] as $item)
            					{
            						if ($item['key'] == 'o_listing_page')
            						{
            							$listing_page = $item['value'];
            							?>
            							<div class="form-group">
            								<label class="col-lg-3 col-md-4 control-label"><?php __('lblPageURL');?></label>
            								<div class="col-lg-9 col-md-8">
            									<div class="row">
            										<div class="col-lg-9 col-md-8">
            											<input type="text" name="value-<?php echo $item['type']; ?>-<?php echo $item['key']; ?>" class="form-control" value="<?php echo htmlspecialchars(stripslashes($item['value'])); ?>" />
            											<small><?php __('opt_' . $item['key']); ?></small>
            										</div>
            										<div class="col-lg-3 col-md-4">
            											<button type="submit" class="btn btn-primary"><?php __('btnSave'); ?></button>
            										</div>
            									</div>
                                            </div>
            							</div>
            							<?php
            							break;
            						}
            					}
            					?>
            					<div class="form-group">
    								<label class="col-lg-3 col-md-4 control-label"><?php __('lblInstallConfigLocale'); ?></label>
    								<div class="col-lg-5 col-md-7">
    									<select class="form-control install_locale" name="locale">
                							<option value=""><?php __('lblInstallConfigLang'); ?></option>
                							<?php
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
        			
        			<div id="boxListings" style="display: none">&lt;?php{LOCALE_START}include '<?php echo dirname($_SERVER['SCRIPT_FILENAME']); ?>/app/views/pjLayouts/pjActionListings.php';{LOCALE_END}?&gt;</div>
        			
				</div><!-- /.panel-body form-horizontal -->	
			</div><!-- /.tab-pane -->
            
			<div role="tabpanel" class="tab-pane<?php echo $tab == 'search' ? ' active' : NULL;?>" id="search">
				<div class="panel-body form-horizontal">
					<div class="row">
                        <div class="col-lg-8">
        					<div class="form-group">
								<label class="col-lg-3 col-md-4 control-label"><?php __('lblInstallConfigLocale'); ?></label>
								<div class="col-lg-5 col-md-7">
									<select class="form-control install_locale" data-area="#areaSearch" data-box="#boxSearch" name="locale">
            							<option value=""><?php __('lblInstallConfigLang'); ?></option>
            							<?php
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
					<div id="boxSearch" style="display: none">&lt;?php{LOCALE_START}include '<?php echo dirname($_SERVER['SCRIPT_FILENAME']); ?>/app/views/pjLayouts/pjActionSearch.php';{LOCALE_END}?&gt;</div>
				</div><!-- /.panel-body form-horizontal -->	
			</div><!-- /.tab-pane -->
			
			<div role="tabpanel" class="tab-pane<?php echo $tab == 'featured' ? ' active' : NULL;?>" id="featured">
				<div class="panel-body form-horizontal">
					<div class="row">
                        <div class="col-lg-8">
        					<div class="form-group">
								<label class="col-lg-3 col-md-4 control-label"><?php __('lblInstallConfig'); ?></label>
								<div class="col-lg-5 col-md-7">
									<select class="form-control install_locale" data-area="#areaFeatured" data-box="#boxFeatured" name="locale">
            							<option value=""><?php __('lblInstallConfigLang'); ?></option>
            							<?php
            							foreach ($tpl['menu_locale_arr'] as $locale)
            							{
            								?><option value="<?php echo $locale['id']; ?>"><?php echo pjSanitize::html($locale['title']); ?></option><?php
            							}
            							?>
            						</select>
                                </div>
							</div>
							
							<div class="form-group">
								<label class="col-lg-3 col-md-4 control-label"><?php __('lblIntegrateSearchForm'); ?></label>
								<div class="col-lg-5 col-md-7">
									<select class="form-control" name="integrate_search_form">
            							<?php
            							foreach ($yesno as $k => $v)
            							{
            								?><option value="<?php echo $k;?>"<?php echo $k=='F' ? 'selected="selected"' : NULL;?>><?php echo pjSanitize::html($v); ?></option><?php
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

					<div id="boxFeatured" style="display: none">&lt;?php{LOCALE_START}include '<?php echo dirname($_SERVER['SCRIPT_FILENAME']); ?>/app/views/pjLayouts/pjActionFeatured.php';{LOCALE_END}?&gt;</div>
				</div><!-- /.panel-body form-horizontal -->	
			</div><!-- /.tab-pane -->
			
			<div role="tabpanel" class="tab-pane<?php echo $tab == 'optional' ? ' active' : NULL;?>" id="optional">
				<div class="panel-body form-horizontal">
					<form action="<?php echo PJ_INSTALL_URL; ?>index.php?controller=pjAdminOptions&amp;action=pjActionUpdate" method="post">
					<input type="hidden" name="options_update" value="1" />
					<input type="hidden" name="next_action" value="pjActionInstall" />
					<input type="hidden" name="tab" value="optional" />
    					<div class="row">
                            <div class="col-lg-8">
            					<?php
            					foreach ($tpl['o_arr'] as $item)
            					{
            						if (in_array($item['key'], array('o_seo_url', 'o_lang_store')))
            						{
            							?>
            							<div class="form-group">
            								<label class="col-lg-3 col-md-4 control-label"><?php __('opt_' . $item['key']); ?></label>
            								<div class="col-lg-5 col-md-7">
            									<select name="value-<?php echo $item['type']; ?>-<?php echo $item['key']; ?>" class="form-control">
                								<?php
                								$default = explode("::", $item['value']);
                								$enum = explode("|", $default[0]);
                								
                								$enumLabels = array();
                								if (!empty($item['label']) && strpos($item['label'], "|") !== false)
                								{
                									$enumLabels = explode("|", $item['label']);
                								}
                								foreach ($enum as $k => $el)
                								{
                									if ($default[1] == $el)
                									{
                										?><option value="<?php echo $default[0].'::'.$el; ?>" selected="selected"><?php echo array_key_exists($k, $enumLabels) ? stripslashes($enumLabels[$k]) : stripslashes($el); ?></option><?php
                									} else {
                										?><option value="<?php echo $default[0].'::'.$el; ?>"><?php echo array_key_exists($k, $enumLabels) ? stripslashes($enumLabels[$k]) : stripslashes($el); ?></option><?php
                									}
                								}
                								?>
                								</select>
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
            					
    					<?php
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
            			<p class="alert alert-info alert-with-icon m-t-xs"><i class="fa fa-info-circle"></i> <?php __('lblInstallPhp1_4') ?></p>
						<textarea class="form-control textarea_install" rows="3">
RewriteEngine On
<?php
switch ($tpl['option_arr']['o_lang_store'])
{
	case 'session':
		?>RewriteRule ^(.*)-(\d+).html$ <?php echo $prefix; ?>controller=pjListings&action=pjActionView&id=$2 [L,NC,QSA]<?php
		break;
	case 'url':
		?>RewriteRule ^([a-z]{2})/(.*)-(\d+).html$ <?php echo $prefix; ?>controller=pjListings&action=pjActionView&language=$1&id=$3 [L,NC,QSA]<?php
		break;
}
?>
</textarea>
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
					<input type="hidden" name="next_action" value="pjActionInstall" />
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
            				</div>
            			</div>
            		</form>
				</div><!-- /.panel-body form-horizontal -->	
			</div><!-- /.tab-pane -->
		</div>
    </div>
</div>

<?php if ($tpl['is_flag_ready']) : ?>
<script type="text/javascript">
var myLabel = myLabel || {};
var pjBaseLocale = pjBaseLocale || {};
pjBaseLocale.langs = <?php echo $tpl['locale_str']; ?>;
pjBaseLocale.flagPath = "<?php echo PJ_FRAMEWORK_LIBS_PATH; ?>pj/img/flags/";
</script>
<?php endif; ?>