<?php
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
    	<nav class="navbar navbar-default pjVrHeader">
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
    						foreach ($tpl['locale_arr'] as $k => $locale)
    						{
    							if($locale_id == $locale['id'])
    							{
    								$selected_lang = pjSanitize::html($locale['title']);
    							}
    						}
    						?>
    						<li>
    							<div class="btn-group pjVrLanduage">
    								<button type="button" class="btn btn-default dropdown-toggle pjVrLanduageToggle" data-toggle="dropdown" aria-expanded="false">
    									<?php echo $selected_lang;?>
    									<i class="fa fa-caret-down"></i>
    								</button>
    			
    								<ul class="dropdown-menu pjVrLanduageDropdown">
    									<?php
    									foreach ($tpl['locale_arr'] as $locale)
    									{ 
    									    ?><li<?php echo $controller->getLocaleId() == $locale['id'] ? ' class="pjVrLanduageCurrent"' : null;?>><a href="#" class="pjVrSelectorLocale" data-id="<?php echo $locale['id'];?>"><?php echo pjSanitize::html($locale['title']);?></a></li><?php
    									} 
    									?>
    								</ul><!-- /.dropdown-menu pjVrLanduageDropdown -->
    							</div><!-- /.btn-group pjVrLanduage -->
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