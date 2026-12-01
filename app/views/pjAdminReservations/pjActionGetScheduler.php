<?php
$date = $tpl['date'];
$first_day_of_month = $tpl['first_day_of_month'];
$last_day_of_month  = $tpl['last_day_of_month'];
$prev_month = date('Y-m-d', strtotime($date . " -1 month"));
$next_month = date('Y-m-d', strtotime($date . " +1 month"));

$month_dates = array();
$run_date = $first_day_of_month;
while(strtotime($run_date) <= strtotime($last_day_of_month))
{
    $month_dates[] = $run_date;
    $run_date = date('Y-m-d', strtotime($run_date . " +1 day"));
}
?>
<div class="m-b-md">
    <div class="row">
        <div class="col-md-2 col-sm-3 col-xs-6">
            <a href="#" class="btn btn-primary btn-outline pjVrMonthNav" data-date="<?php echo $prev_month;?>" title="Prev Month"><i class="fa fa-angle-left"></i></a>
        </div>

        <div class="col-md-2 col-sm-3 col-xs-6 text-right pull-right">
            <a href="#" class="btn btn-primary btn-outline pjVrMonthNav" data-date="<?php echo $next_month;?>" title="Next Month"><i class="fa fa-angle-right"></i></a>
        </div>

        <div class="col-md-8 col-sm-6 col-xs-12 text-center">
            <h2 class="m-n"><?php echo date('F Y', strtotime($date)); ?></h2>
        </div> 
    </div>
</div>
<div class="table-responsive table-reservations m-t-xs">
    <table class="table table-bordered">
        <thead>
        	<tr>
        		<th>&nbsp;</th>
        		<?php
        		foreach($month_dates as $date)
        		{
        		    ?>
        		    <th class="text-center"><?php echo date('d', strtotime($date));?></th>
        		    <?php
        		}
        		?>
        	</tr>
        </thead>
        <tbody>
        	<?php
        	foreach($tpl['listing_arr'] as $listing)
        	{
            	?>
            	<tr>
            		<td><a href="#"><?php echo pjSanitize::html($listing['title']);?></a></td>
            		<?php
            		foreach($month_dates as $date)
            		{
            		    $ts = strtotime($date);
            		    $class = ' donut-color-1';
            		    if(isset($tpl['reservation_arr'][$listing['id']]))
            		    {
            		        $reservation_arr = $tpl['reservation_arr'][$listing['id']];
            		        foreach($reservation_arr as $item)
            		        {
            		            if($ts >= strtotime($item['date_from']) && $ts <= strtotime($item['date_to']))
            		            {
            		                if($item['status'] == 'Confirmed')
            		                {
            		                    $class = ' donut-color-3';
            		                }else if($item['status'] == 'Pending'){
            		                    $class = ' donut-color-2';
            		                }
            		            }
            		        }
            		    }
            		    ?>
            		    <td>
            		    	<div class="car-reservation-inner<?php echo $class;?>"></div>
            		    </td>
            		    <?php
            		}
            		?>
            	</tr>
            	<?php
        	}
            ?>
        </tbody>
    </table>
</div><!-- /.table-responsive table-reservations m-t-xs -->

<div class="donut-chart-legend no-padding">
    <strong class="donut-color-1"></strong>
    <span><?php __('lblAvailable');?></span>

    <strong class="donut-color-2"></strong>
    <span><?php __('lblPending');?></span>
    
    <strong class="bg-danger"></strong>
    <span><?php __('lblConfirmed');?></span>
</div>

<div class="hr-line-dashed"></div>

<?php
$rowCount_arr = array(10, 20, 50, 100, 200, 500);
?>

<input type="hidden" name="date" value="<?php echo $date;?>">
<div class="row table-responsive-actions">
    <div class="col-lg-5 col-md-7 col-sm-7">
        <div class="row">
            <div class="col-md-6 col-sm-5">
                <div class="input-group">
                    <span class="input-group-btn">
                    	<button type="button" class="btn btn-white pj-paginator-list-prev pj-paginator"<?php echo $tpl['paginator']['page'] == 1 ? ' disabled="disabled"' : NULL;?> data-page="<?php echo (int)$tpl['paginator']['page'] > 1 ? $tpl['paginator']['page'] - 1 : 1; ?>"><span class="hidden-sm"><?php __('plugin_base_grid_prev');?></span><i class="fa fa-step-backward visible-sm-inline-block"></i></button>
                    </span>
                    <input type="text" name="page" value="<?php echo $tpl['paginator']['page'];?>" class="form-control pj-selector-goto" data-min="1" data-max="<?php echo $tpl['paginator']['pages'];?>">
                    <span class="input-group-btn">
                    	<button type="button" class="btn btn-white pj-paginator-list-next pj-paginator"<?php echo $tpl['paginator']['page'] == $tpl['paginator']['pages'] ? ' disabled="disabled"' : NULL;?>data-page="<?php echo (int) $tpl['paginator']['page'] <= (int) $tpl['paginator']['pages'] ? $tpl['paginator']['page'] + 1 : $tpl['paginator']['pages']; ?>"><span class="hidden-sm"><?php __('plugin_base_grid_next');?></span><i class="fa fa-step-forward visible-sm-inline-block"></i></button>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-7 col-md-5 col-sm-5">
        <div class="form-inline show-total mobile-text-right">
            <div class="form-group">
                <label><?php __('plugin_base_grid_show');?></label>
            </div>
            <div class="form-group m-l-xs">
                <select name="rowCount" class="form-control pj-selector-row-count">
                	<?php
                	foreach($rowCount_arr as $row)
                	{
                	    ?>
                	    <option value="<?php echo $row;?>"<?php echo $tpl['paginator']['rowCount'] == $row ? ' selected' : NULL;?>><?php echo $row;?></option>
                	    <?php
                	}
                	?>
                </select>
            </div>
            <div class="form-group m-l-xs">
                <label><?php __('plugin_base_grid_total_prefix');?> <strong><?php echo $tpl['paginator']['total'];?></strong> <?php __('plugin_base_grid_total_suffix');?></label>
            </div>
        </div>
    </div>
</div>