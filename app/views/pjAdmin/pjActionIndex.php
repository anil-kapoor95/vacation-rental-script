<div class="wrapper wrapper-content animated fadeInRight">
	<div class="row">
        <div class="col-lg-4 col-sm-6">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <span class="label label-primary pull-right"><?php __('dash_today');?></span>
                    <h5><?php __('dash_new_reservations');?></h5>
                </div>
                <div class="ibox-content ibox-content-stats">
                    <div class="row">
                        <div class="col-lg-3 col-xs-5">
                            <p class="h1 no-margins">
                            	<?php
                            	if(pjAuth::factory('pjAdminReservations', 'pjActionIndex')->hasAccess())
                            	{
                                	?>
                                    <a href="<?php echo PJ_INSTALL_URL; ?>index.php?controller=pjAdminReservations&amp;action=pjActionIndex&amp;period=today"><?php echo (int) @$tpl['info_arr'][0]['today_reservations']; ?></a>
                                    <?php
                            	}else{
                            	    echo (int) @$tpl['info_arr'][0]['today_reservations'];
                            	}
                                ?>
                            </p>
                        </div>
                        <div class="col-lg-9 col-xs-7 text-right">
                            <p class="h1 no-margins">
                                <?php echo pjCurrency::formatPrice(@$tpl['info_arr'][0]['today_total'])?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-sm-6">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <span class="label label-primary pull-right"><?php __('dash_this_month');?></span>
                    <h5><?php __('dash_total_reservations');?></h5>
                </div>
                <div class="ibox-content ibox-content-stats">
                    <div class="row">
                        <div class="col-lg-3 col-xs-5">
                            <p class="h1 no-margins">
                            	<?php
                            	if(pjAuth::factory('pjAdminReservations', 'pjActionIndex')->hasAccess())
                            	{
                                	?>
                                	<a href="<?php echo PJ_INSTALL_URL; ?>index.php?controller=pjAdminReservations&amp;action=pjActionIndex&amp;period=month"><?php echo (int) @$tpl['info_arr'][0]['this_month_reservations']; ?></a>
                                	<?php
                            	}else{
                            	    echo (int) @$tpl['info_arr'][0]['this_month_reservations'];
                            	}
                                ?>
                            </p>
                        </div>
                        <div class="col-lg-9 col-xs-7 text-right">
                            <p class="h1 no-margins">
                                <?php echo pjCurrency::formatPrice(@$tpl['info_arr'][0]['this_month_total'])?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-2 col-xs-6">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?php __('dash_users');?></h5>
                </div>
                <div class="ibox-content ibox-content-stats">
                    <p class="h1 no-margins">
                    	<?php
                    	if(pjAuth::factory('pjBaseUsers', 'pjActionIndex')->hasAccess())
                    	{
                        	?>
                            <a href="<?php echo PJ_INSTALL_URL; ?>index.php?controller=pjBaseUsers&action=pjActionIndex"><?php echo (int) @$tpl['info_arr'][0]['users']; ?></a>
                            <?php
                    	}else{
                    	    echo (int) @$tpl['info_arr'][0]['users'];
                    	}
                        ?>
                    </p>
                </div>
            </div>
        </div>

        <div class="col-lg-2 col-xs-6">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?php __('dash_properties');?></h5>
                </div>
                <div class="ibox-content ibox-content-stats">
                    <p class="h1 no-margins">
                    	<?php
                    	if(pjAuth::factory('pjAdminListings', 'pjActionIndex')->hasAccess())
                    	{
                        	?>
                            <a href="<?php echo PJ_INSTALL_URL; ?>index.php?controller=pjAdminListings&action=pjActionIndex"><?php echo (int) @$tpl['info_arr'][0]['listings']; ?></a>
                            <?php
                    	}else{
                    	    echo (int) @$tpl['info_arr'][0]['listings'];
                    	}
                        ?>
                    </p>
                </div>
            </div>
        </div>
    </div><!-- /.row -->
    <?php
    $reservation_statuses = __('reservation_statuses', true);
    ?>
    <div class="row">
        <div class="col-lg-4">
            <div class="ibox float-e-margins">
                <div class="ibox-content ibox-heading clearfix">
                    <div class="pull-left">
                        <h3><?php __('lblDashLatestReservations'); ?></h3>
                        <small><?php echo sprintf(__('dash_you_have_receive_reservation_today', true), '<strong>'.(int) @$tpl['info_arr'][0]['today_reservations'].'</strong>');?></small>
                    </div>
                    <!-- /.pull-left -->
                    <div class="pull-right m-t-md">
                    	<?php
                    	if(pjAuth::factory('pjAdminReservations', 'pjActionIndex')->hasAccess())
                    	{
                        	?>
                            <a href="<?php echo PJ_INSTALL_URL; ?>index.php?controller=pjAdminReservations&amp;action=pjActionIndex" class="btn btn-primary btn-sm btn-outline m-n"><?php __('dash_view_all');?></a>
                            <?php
                    	}
                        ?>
                    </div>
                    <!-- /.pull-right -->
                </div>

                <div class="ibox-content inspinia-timeline">
                	<?php
                	if(!empty($tpl['latest_arr']))
                	{
                    	foreach ($tpl['latest_arr'] as $k => $item)
                    	{
                    	    $bg_class = '';
                    	    if($item['status'] == 'Confirmed')
                    	    {
                    	        $bg_class = ' badge-success';
                    	    }else if($item['status'] == 'Pending'){
                    	        $bg_class = ' bg-pending';
                    	    }
                    	    $nights = (strtotime($item['date_to']) - strtotime($item['date_from'])) / 86400;
                    	    $url = '#';
                    	    if(pjAuth::factory('pjAdminReservations', 'pjActionUpdate')->hasAccess())
                    	    {
                    	        $url = PJ_INSTALL_URL . 'index.php?controller=pjAdminReservations&amp;action=pjActionUpdate&id=' . $item['id'];
                    	    }
                        	?>
                            <div class="timeline-item">
                            	<div class="content clearfix">
                                    <div class="col-xs-12">
                                        <div class="row">
                                            <div class="col-xs-6">
                                                <p><i class="fa fa-calendar"></i> <?php echo date($tpl['option_arr']['o_date_format'], strtotime($item['created']));?> </p>
                                            </div>
    
                                            <div class="col-xs-6 text-right">
                                                <div class="badge<?php echo $bg_class;?> b-r-sm"><?php echo $reservation_statuses[$item['status']];?></div>
                                            </div>
                                        </div>
                                    </div>
    
                                    <a href="<?php echo $url;?>" class="item-image-thumb col-xs-12">
                                        <p class="m-n">
                                            <?php __('lblListingProperty')?>: <em><?php echo pjSanitize::html($item['title']);?></em>
                                        </p>
                                        <p class="m-n">
                                            <?php __('dash_id')?>: <em><?php echo pjSanitize::html($item['uuid']);?></em>
                                        </p>
                                        <p class="m-n">
                                            <?php __('dash_client')?>: <em><?php echo pjSanitize::html($item['name']);?></em>
                                        </p>
                                        <p class="m-n">
                                            <?php __('dash_dates')?>: <em><?php echo date($tpl['option_arr']['o_date_format'], strtotime($item['date_from']));?> - <?php echo date($tpl['option_arr']['o_date_format'], strtotime($item['date_to']));?> </em>
                                        </p>
                                        <p class="m-b-sm">
                                            <?php  (int) $item['o_price_based_on'] == 1 ? __('dash_nights') : __('dash_days');?>: <em><?php echo $nights;?></em>
                                        </p>
                                    </a>
                                </div>
                            </div>
                            <?php
                    	}
                	}else{
                	    ?><p><?php __('dash_no_reservations_found');?></p><?php
                	}
                    ?>

                </div>
            </div>
        </div><!-- /.col-lg-4 -->
        
        <div class="col-lg-4">
            <div class="ibox float-e-margins">
                <div class="ibox-content ibox-heading clearfix">
                    <div class="pull-left">
                        <h3><?php __('dash_reservations_arriving_today'); ?></h3>
                        <small><?php echo sprintf(__('dash_you_have_arriving_today', true), '<strong>'.(int) @$tpl['reservation_from_cnt'].'</strong>');?></small>
                    </div>
                    <!-- /.pull-left -->
                    <div class="pull-right m-t-md">
                    	<?php
                    	if(pjAuth::factory('pjAdminReservations', 'pjActionIndex')->hasAccess())
                    	{
                        	?>
                            <a href="<?php echo PJ_INSTALL_URL; ?>index.php?controller=pjAdminReservations&amp;action=pjActionIndex" class="btn btn-primary btn-sm btn-outline m-n"><?php __('dash_view_all');?></a>
                            <?php
                    	}
                        ?>
                    </div>
                    <!-- /.pull-right -->
                </div>

                <div class="ibox-content inspinia-timeline">
                	<?php
                	if(!empty($tpl['reservation_from_arr']))
                	{
                    	foreach ($tpl['reservation_from_arr'] as $k => $item)
                    	{
                    	    $bg_class = '';
                    	    if($item['status'] == 'Confirmed')
                    	    {
                    	        $bg_class = ' badge-success';
                    	    }else if($item['status'] == 'Pending'){
                    	        $bg_class = ' bg-pending';
                    	    }
                    	    $nights = (strtotime($item['date_to']) - strtotime($item['date_from'])) / 86400;
                    	    $url = '#';
                    	    if(pjAuth::factory('pjAdminReservations', 'pjActionUpdate')->hasAccess())
                    	    {
                    	        $url = PJ_INSTALL_URL . 'index.php?controller=pjAdminReservations&amp;action=pjActionUpdate&id=' . $item['id'];
                    	    }
                        	?>
                            <div class="timeline-item">
                            	<div class="content clearfix">
                                    <div class="col-xs-12">
                                        <div class="row">
                                            <div class="col-xs-6">
                                                <p><i class="fa fa-calendar"></i> <?php echo date($tpl['option_arr']['o_date_format'], strtotime($item['created']));?> </p>
                                            </div>
    
                                            <div class="col-xs-6 text-right">
                                                <div class="badge<?php echo $bg_class;?> b-r-sm"><?php echo $reservation_statuses[$item['status']];?></div>
                                            </div>
                                        </div>
                                    </div>
    
                                    <a href="<?php echo $url;?>" class="item-image-thumb col-xs-12">
                                        <p class="m-n">
                                            <?php __('lblListingProperty')?>: <em><?php echo pjSanitize::html($item['title']);?></em>
                                        </p>
                                        <p class="m-n">
                                            <?php __('dash_id')?>: <em><?php echo pjSanitize::html($item['uuid']);?></em>
                                        </p>
                                        <p class="m-n">
                                            <?php __('dash_client')?>: <em><?php echo pjSanitize::html($item['name']);?></em>
                                        </p>
                                        <p class="m-n">
                                            <?php __('dash_dates')?>: <em><?php echo date($tpl['option_arr']['o_date_format'], strtotime($item['date_from']));?> - <?php echo date($tpl['option_arr']['o_date_format'], strtotime($item['date_to']));?> </em>
                                        </p>
                                        <p class="m-b-sm">
                                            <?php  (int) $item['o_price_based_on'] == 1 ? __('dash_nights') : __('dash_days');?>: <em><?php echo $nights;?></em>
                                        </p>
                                    </a>
                                </div>
                            </div>
                            <?php
                    	}
                    }else{
                        ?><p><?php __('dash_no_reservations_found');?></p><?php
                	}
                    ?>

                </div>
            </div>
        </div><!-- /.col-lg-4 -->
        
        <div class="col-lg-4">
            <div class="ibox float-e-margins">
                <div class="ibox-content ibox-heading clearfix">
                    <div class="pull-left">
                        <h3><?php __('dash_reservations_leaving_today'); ?></h3>
                        <small><?php echo sprintf(__('dash_you_have_leaving_today', true), '<strong>'.(int) @$tpl['reservation_to_cnt'].'</strong>');?></small>
                    </div>
                    <!-- /.pull-left -->
                    <div class="pull-right m-t-md">
                    	<?php
                    	if(pjAuth::factory('pjAdminReservations', 'pjActionIndex')->hasAccess())
                    	{
                        	?>
                            <a href="<?php echo PJ_INSTALL_URL; ?>index.php?controller=pjAdminReservations&amp;action=pjActionIndex" class="btn btn-primary btn-sm btn-outline m-n"><?php __('dash_view_all');?></a>
                            <?php
                    	}
                        ?>
                    </div>
                    <!-- /.pull-right -->
                </div>

                <div class="ibox-content inspinia-timeline">
                	<?php
                	if(!empty($tpl['reservation_to_arr']))
                	{
                    	foreach ($tpl['reservation_to_arr'] as $k => $item)
                    	{
                    	    $bg_class = '';
                    	    if($item['status'] == 'Confirmed')
                    	    {
                    	        $bg_class = ' badge-success';
                    	    }else if($item['status'] == 'Pending'){
                    	        $bg_class = ' bg-pending';
                    	    }
                    	    $nights = (strtotime($item['date_to']) - strtotime($item['date_from'])) / 86400;
                    	    $url = '#';
                    	    if(pjAuth::factory('pjAdminReservations', 'pjActionUpdate')->hasAccess())
                    	    {
                    	        $url = PJ_INSTALL_URL . 'index.php?controller=pjAdminReservations&amp;action=pjActionUpdate&id=' . $item['id'];
                    	    }
                        	?>
                            <div class="timeline-item">
                            	<div class="content clearfix">
                                    <div class="col-xs-12">
                                        <div class="row">
                                            <div class="col-xs-6">
                                                <p><i class="fa fa-calendar"></i> <?php echo date($tpl['option_arr']['o_date_format'], strtotime($item['created']));?> </p>
                                            </div>
    
                                            <div class="col-xs-6 text-right">
                                                <div class="badge<?php echo $bg_class;?> b-r-sm"><?php echo $reservation_statuses[$item['status']];?></div>
                                            </div>
                                        </div>
                                    </div>
    
                                    <a href="<?php echo $url;?>" class="item-image-thumb col-xs-12">
                                        <p class="m-n">
                                            <?php __('lblListingProperty')?>: <em><?php echo pjSanitize::html($item['title']);?></em>
                                        </p>
                                        <p class="m-n">
                                            <?php __('dash_id')?>: <em><?php echo pjSanitize::html($item['uuid']);?></em>
                                        </p>
                                        <p class="m-n">
                                            <?php __('dash_client')?>: <em><?php echo pjSanitize::html($item['name']);?></em>
                                        </p>
                                        <p class="m-n">
                                            <?php __('dash_dates')?>: <em><?php echo date($tpl['option_arr']['o_date_format'], strtotime($item['date_from']));?> - <?php echo date($tpl['option_arr']['o_date_format'], strtotime($item['date_to']));?> </em>
                                        </p>
                                        <p class="m-b-sm">
                                            <?php  (int) $item['o_price_based_on'] == 1 ? __('dash_nights') : __('dash_days');?>: <em><?php echo $nights;?></em>
                                        </p>
                                    </a>
                                </div>
                            </div>
                            <?php
                    	}
                	}else{
                	    ?><p><?php __('dash_no_reservations_found');?></p><?php
                	}
                    ?>

                </div>
            </div>
        </div><!-- /.col-lg-4 -->
        
    </div>
</div><!-- /.wrapper wrapper-content -->