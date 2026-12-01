<?php
$t11_theme = isset($tpl['option_arr']['o_theme']) && $tpl['option_arr']['o_theme'] === 'theme11';
$vr_feat = $controller->_get->toString('action') == 'pjActionFeatured';
$t11_menu = $t11_theme || $vr_feat; // flag selector + dropdown script (theme 11 everywhere, every theme on the Featured widget)
if (!function_exists('pjVrLocaleFlag'))
{
	function pjVrLocaleFlag($locale)
	{
		if (!empty($locale['flag']) && is_file(PJ_INSTALL_PATH . $locale['flag']))
		{
			return PJ_INSTALL_URL . $locale['flag'];
		}
		if (!empty($locale['file']) && is_file(PJ_INSTALL_PATH . PJ_FRAMEWORK_LIBS_PATH . 'pj/img/flags/' . $locale['file']))
		{
			return PJ_INSTALL_URL . PJ_FRAMEWORK_LIBS_PATH . 'pj/img/flags/' . $locale['file'];
		}
		return '';
	}
}
$hide_language_selector = false;
$menu = true;
$lang = count($tpl['locale_arr']) > 0 ? true : false;
$action = $controller->_get->toString('action');
if($controller->_get->check('search_form'))
{
    $menu = false;
}
if((int) $tpl['option_arr']['o_hide_language_selector'] == 1)
{
    $hide_language_selector = true;
}
if($menu || $hide_language_selector == false)
{
    ?>
    <div class="container-fluid pjVrContainer">
    	<nav class="navbar navbar-default pjVrHeader<?php echo $vr_feat ? ' pjVrHeaderFeat' : ''; echo ($t11_theme && $vr_feat) ? ' pjVrHeaderBare' : ''; ?>">
    		<?php
    		if($menu)
    		{ 
    			?>
    			<ul class="nav navbar-nav navbar-left pjVrNav">
    				<?php
    				if ($controller->_get->toString('controller') == 'pjFrontPublic' && $controller->_get->toString('action') == 'pjActionProperty')
    				{ 
    					?>
    					<li>
    						<a href="javascript:history.go(-1)" class="pjVrMenuItemBack" data-hash="Properties" data-action="<?php echo $action;?>"><?php __('front_menu_back'); ?></a>
    					</li><!-- /.active pjVrNavCurrent -->
    					<?php
    				}
    				?>
    				<li<?php echo $action == 'pjActionProperties' ? ' class="active pjVrNavCurrent"' : null;?>>
    					<a href="#" class="pjVrMenuItem" data-hash="Properties" data-action="<?php echo $action;?>"><?php __('front_all_properties'); ?></a>
    				</li><!-- /.active pjVrNavCurrent -->
    				<li<?php echo $action == 'pjActionSearch' ? ' class="active pjVrNavCurrent"' : null;?>>
    					<a href="#" class="pjVrMenuItem" data-hash="Search" data-action="<?php echo $action;?>"><?php __('front_menu_map'); ?></a>
    				</li>
    			</ul><!-- /.nav navbar-nav navbar-left pjVrNav -->
    			<?php
    		}
    		?>
    		<ul class="nav navbar-nav navbar-right pjVrNavAccess">
    			<?php
    			if ($tpl['option_arr']['o_allow_add_property'] == 'No') 
    			{ 
    				if($menu)
    				{
    					?>
    					<li class="pjVrNavLogin<?php echo $action == 'pjActionAdd' || $action == 'pjActionForgot' ? ' active pjVrNavCurrent' : null;?>">
    						<a href="#" class="pjVrMenuItem" data-hash="Add" data-action="<?php echo $action;?>"><?php __('front_login_signup'); ?></a>
    					</li>
    					<?php
    				}
    			}
    			if ($lang && $hide_language_selector == false)
    			{ 
    				if (isset($tpl['locale_arr']))
    				{
    					$cnt = count($tpl['locale_arr']);
    					if ($cnt > 1)
    					{
    						$locale_id = $controller->getLocaleId();
    						$selected_lang = '';
						$selected_flag = '';
    						foreach ($tpl['locale_arr'] as $k => $locale)
    						{
    							if($locale_id == $locale['id'])
    							{
    								$selected_lang = pjSanitize::html($locale['title']);
								$selected_flag = pjVrLocaleFlag($locale);
    							}
    						}
    						?>
    						<li>
    							<div class="btn-group pjVrLanduage">
    								<button type="button" class="btn btn-default dropdown-toggle pjVrLanduageToggle" data-toggle="dropdown" aria-expanded="false"<?php echo $t11_menu ? ' title="' . $selected_lang . '" aria-label="' . $selected_lang . '"' : ''; ?>>
    									<?php if ($t11_menu && $selected_flag !== '') { ?><img class="pjVrLangFlag" src="<?php echo $selected_flag; ?>" alt="<?php echo $selected_lang; ?>"><?php } elseif ($t11_menu) { ?><span class="pjVrLangTitle"><?php echo $selected_lang;?></span><?php } else { echo $selected_lang; } ?>
    									<i class="fa fa-caret-down"></i>
    								</button>
    			
    								<ul class="dropdown-menu pjVrLanduageDropdown">
    									<?php
    									foreach ($tpl['locale_arr'] as $locale)
    									{ 
    									    ?><li<?php echo $controller->getLocaleId() == $locale['id'] ? ' class="pjVrLanduageCurrent"' : null;?>><a href="#" class="pjVrSelectorLocale" data-id="<?php echo $locale['id'];?>"><?php if ($t11_menu) { $lf = pjVrLocaleFlag($locale); if ($lf !== '') { ?><img class="pjVrLangFlag" src="<?php echo $lf; ?>" alt=""><?php } ?><span class="pjVrLangTitle"><?php echo pjSanitize::html($locale['title']);?></span><?php } else { echo pjSanitize::html($locale['title']); } ?></a></li><?php
    									} 
    									?>
    								</ul><!-- /.dropdown-menu pjVrLanduageDropdown -->
    							</div><!-- /.btn-group pjVrLanduage -->
    							<?php if ($t11_menu) { ?>
    							<script type="text/javascript">
    							(function () {
    								if (window.pjVrLangMenuInit) { return; }
    								window.pjVrLangMenuInit = true;
    								function closeAll(except) {
    									var g = document.querySelectorAll('.pjVrLanduage.open');
    									for (var i = 0; i < g.length; i++) {
    										if (g[i] !== except) {
    											g[i].classList.remove('open');
    											var b = g[i].querySelector('.pjVrLanduageToggle');
    											if (b) { b.setAttribute('aria-expanded', 'false'); }
    										}
    									}
    								}
    								document.addEventListener('click', function (e) {
    									var t = e.target.closest ? e.target.closest('.pjVrLanduageToggle') : null;
    									if (t) {
    										e.preventDefault();
    										var g = t.parentNode, open = !g.classList.contains('open');
    										closeAll(g);
    										g.classList.toggle('open', open);
    										t.setAttribute('aria-expanded', open ? 'true' : 'false');
    										return;
    									}
    									closeAll(null);
    								});
    								document.addEventListener('keydown', function (e) { if (e.key === 'Escape') { closeAll(null); } });
    							})();
    							</script>
    							<?php } ?>
    						</li>
    						<?php
    					}
    				}
    			} 
    			?>
    		</ul><!-- /.nav navbar-nav navbar-right pjVrNavAccess -->
    	</nav><!-- /.navbar navbar-default pjVrHeader -->
    </div><!-- /.container-fluid pjVrContainer -->
   	<?php
}
?>