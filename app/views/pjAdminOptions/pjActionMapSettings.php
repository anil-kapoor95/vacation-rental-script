<?php
$titles = __('error_titles', true);
$bodies = __('error_bodies', true);
?>
<div class="row wrapper border-bottom white-bg page-heading">
    <div class="col-sm-12">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12">
                <h2><?php echo __('infoMapSettingsTitle', true); ?></h2>
            </div>
        </div>

        <p class="m-b-none"><i class="fa fa-info-circle"></i><?php echo __('infoMapSettingsDesc', true); ?></p>
    </div>
</div>

<div class="row wrapper wrapper-content animated fadeInRight">
    <div class="col-lg-12">
    	<?php
    	$error_code = $controller->_get->toString('err');
    	if (!empty($error_code))
        {
        	switch (true)
        	{
        		case in_array($error_code, array('AO05')):
        			?>
        			<div class="alert alert-success">
        				<i class="fa fa-check m-r-xs"></i>
        				<strong><?php echo @$titles[$error_code]; ?></strong>
        				<?php echo @$bodies[$error_code]?>
        			</div>
        			<?php
        			break;
        		case in_array($error_code, array('')):
        			?>
        			<div class="alert alert-danger">
        				<i class="fa fa-exclamation-triangle m-r-xs"></i>
        				<strong><?php echo @$titles[$error_code]; ?></strong>
        				<?php echo @$bodies[$error_code]?>
        			</div>
        			<?php
        			break;
        	}
        }
        ?>
        <div class="ibox float-e-margins">
            <div class="ibox-content">
                <?php
    				if (isset($tpl['arr']) && is_array($tpl['arr']) && !empty($tpl['arr']))
    				{
                    ?>
                    <form action="<?php echo $_SERVER['PHP_SELF']; ?>?controller=pjAdminOptions&amp;action=pjActionUpdate" method="post" class="form-horizontal" id="frmMapSettings">
                        <input type="hidden" name="options_update" value="1" />
                        <input type="hidden" name="csrf_token" value="<?php echo pjAppController::getCsrfToken(); ?>" />
                        <input type="hidden" name="tab" value="5" />
                        <input type="hidden" name="next_action" value="pjActionMapSettings" />
                        <?php
                        foreach ($tpl['arr'] as $option)
                        {
                        	if ((int) $option['is_visible'] === 0) continue;
                            
	                        $rowClass = NULL;
							$rowStyle = NULL;
							if($option['key'] == 'o_default_map_address')
							{
							    ?>
							    <div class="form-group <?php echo $rowClass; ?>" style="<?php echo $rowStyle; ?>">
							    	<div class="col-lg-12 col-sm-12">
							    		<div id="drawSearchCanvas" style="width: 100%; height: 300px;"></div>
							    	</div>
							    </div>
							    <?php
							}
                            ?>
                            <div class="form-group <?php echo $rowClass; ?>" style="<?php echo $rowStyle; ?>">

                                <label class="col-sm-3 control-label"><?php __('opt_' . $option['key']); ?></label>
                                <div class="col-lg-7 col-sm-8">
                                    <div class="row">
                                        <div class="col-sm-9">
                                            <?php
                                            switch ($option['type'])
                                            {
                                                case 'string':
                                                    ?><input type="text" name="value-<?php echo $option['type']; ?>-<?php echo $option['key']; ?>" class="form-control" value="<?php echo pjSanitize::html($option['value']); ?>"><?php
                                                    break;
                                                case 'text':
                                                    ?><textarea name="value-<?php echo $option['type']; ?>-<?php echo $option['key']; ?>" class="form-control"><?php echo pjSanitize::html($option['value']); ?></textarea><?php
                                                    break;
                                                case 'int':
                                                	?>
                                                	<input type="text" name="value-<?php echo $option['type']; ?>-<?php echo $option['key']; ?>" class="form-control field-int" value="<?php echo pjSanitize::html($option['value']); ?>">
                                                	<?php
                                                    break;
                                                case 'float':
                                                    ?><input type="text" name="value-<?php echo $option['type']; ?>-<?php echo $option['key']; ?>" class="form-control field-float number" value="<?php echo $option['value']; ?>"><?php
                                                    break;
                                                case 'enum':
													include dirname(__FILE__) . '/elements/enum.php';
                                                    break;
												case 'bool':
													include dirname(__FILE__) . '/elements/switch.php';
													break;
                                            }
                                            $desc = __("opt_{$option['key']}_text", true);
                                            if (!empty($desc))
                                            {
                                                ?>
												<small><?php echo $desc;?></small>	
												<?php
                                            }
											?>
                                        </div>

                        																	
                                    </div>
                                </div>
                            </div>
                            <?php
                        }
                        ?>
                        <div class="hr-line-dashed"></div>

                        <div class="clearfix">
                            <button class="ladda-button btn btn-primary btn-lg pull-left btn-phpjabbers-loader" data-style="zoom-in">
                                <span class="ladda-label"><?php __('plugin_base_btn_save'); ?></span>
                                <?php include $controller->getConstant('pjBase', 'PLUGIN_VIEWS_PATH') . 'pjLayouts/elements/button-animation.php'; ?>
                            </button>
                        </div>
                    </form>
                    <?php
                }
                ?>
            </div>
        </div>
    </div><!-- /.col-lg-12 -->
</div>