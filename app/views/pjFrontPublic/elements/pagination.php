<div class="pjVrPagination">
	<?php
	if (isset($tpl['paginator']) && $tpl['paginator']['pages'] > 1)
	{		
		$page = 1 ;
		if($controller->_get->toInt('pjPage') > 0)
		{
		    $page = $controller->_get->toInt('pjPage');
		}
		?>
		<ul class="pagination">
			<?php
			$stages = 3;
			$lastpage = $tpl['paginator']['pages'];
								
			if ($page > 1)
			{
			    ?><li><a class="pjCpBtn pjVrPaging" data-search="<?php echo $controller->_get->toInt('listing_search') > 0 ? 'yes' : 'no';?>" data-page="<?php echo $page - 1; ?>" aria-label="Previous" href="#" ><span aria-hidden="true">&laquo; <?php __('front_paging_previous');?></span></a></li><?php
			}else{
				?><li><a class="pjCpBtn" aria-label="Previous" href="javascript:void(0);" ><span aria-hidden="true">&laquo; <?php __('front_paging_previous');?></span></a></li><?php
			}
			if ($lastpage < 7 + ($stages * 2))
			{
				for ($counter = 1; $counter <= $lastpage; $counter++)
				{
					if ($counter == $page)
					{
						?><li class="active"><a href="javascript:void(0);"><span><?php echo $counter; ?></span></a></li><?php
					}else{
						?><li><a class="pjCpBtn pjVrPaging" data-search="<?php echo $controller->_get->toInt('listing_search') > 0 ? 'yes' : 'no';?>" data-page="<?php echo $counter; ?>" href="#" ><span><?php echo $counter; ?></span></a></li><?php
					}
				}
			} else if ($lastpage > 5 + ($stages * 2)){
				
				if($page < 1 + ($stages * 2))		
				{
					for ($counter = 1; $counter < 4 + ($stages * 2); $counter++)
					{
						if ($counter == $page){
							?><li class="active"><a href="javascript:void(0);"><?php echo $counter; ?></a></li><?php
						}else{
							?><li><a class="pjCpBtn pjVrPaging" data-search="<?php echo $controller->_get->toInt('listing_search') > 0 ? 'yes' : 'no';?>" data-page="<?php echo $counter; ?>" href="#" ><span><?php echo $counter; ?></span></a></li><?php
						}	
					}
					?>
					<li class="dot">.</li>
					<li class="dot">.</li>
					<li class="dot">.</li>
					<li><a class="pjCpBtn pjVrPaging" data-search="<?php echo $controller->_get->toInt('listing_search') > 0 ? 'yes' : 'no';?>" data-page="<?php echo $lastpage - 1; ?>" href="#" ><span><?php echo $lastpage - 1; ?></span></a></li>
					<li><a class="pjCpBtn pjVrPaging" data-search="<?php echo $controller->_get->toInt('listing_search') > 0 ? 'yes' : 'no';?>" data-page="<?php echo $lastpage; ?>" href="#" ><span><?php echo $lastpage; ?></span></a></li>
					<?php
				}else if($lastpage - ($stages * 2) > $page && $page > ($stages * 2)){
					?>
					<li><a class="pjCpBtn pjVrPaging" data-search="<?php echo $controller->_get->toInt('listing_search') > 0 ? 'yes' : 'no';?>" data-page="1" href="#" ><span>1</span></a></li>
					<li><a class="pjCpBtn pjVrPaging" data-search="<?php echo $controller->_get->toInt('listing_search') > 0 ? 'yes' : 'no';?>" data-page="2" href="#" ><span>2</span></a></li>
					<li class="dot">.</li>
					<li class="dot">.</li>
					<li class="dot">.</li>
					<?php
					for ($counter = $page - $stages; $counter <= $page + $stages; $counter++){
						if ($counter == $page)
						{
							?><li class="active"><a href="javascript:void(0);"><span><?php echo $counter; ?></span></a></li><?php
						}else{
						    ?><li><a class="pjCpBtn pjVrPaging" data-search="<?php echo $controller->_get->toInt('listing_search') > 0 ? 'yes' : 'no';?>" data-page="<?php echo $counter; ?>" href="#" ><span><?php echo $counter; ?></span></a></li><?php
						}
					}
					?>
					<li class="dot">.</li>
					<li class="dot">.</li>
					<li class="dot">.</li>
					<li><a class="pjCpBtn pjVrPaging" data-search="<?php echo $controller->_get->toInt('listing_search') > 0 ? 'yes' : 'no';?>" data-page="<?php echo $lastpage - 1; ?>" href="#" ><span><?php echo $lastpage - 1; ?></span></a></li>
					<li><a class="pjCpBtn pjVrPaging" data-search="<?php echo $controller->_get->toInt('listing_search') > 0 ? 'yes' : 'no';?>" data-page="<?php echo $lastpage; ?>" href="#" ><span><?php echo $lastpage; ?></span></a></li>
					<?php
				}else{
					?>
					<li><a class="pjCpBtn pjVrPaging" data-search="<?php echo $controller->_get->toInt('listing_search') > 0 ? 'yes' : 'no';?>" data-page="1" href="#" ><span>1</span></a></li>
					<li><a class="pjCpBtn pjVrPaging" data-search="<?php echo $controller->_get->toInt('listing_search') > 0 ? 'yes' : 'no';?>" data-page="2" href="#" ><span>2</span></a></li>
					<li class="dot">.</li>
					<li class="dot">.</li>
					<li class="dot">.</li>
					<?php
					for ($counter = $lastpage - (2 + ($stages * 2)); $counter <= $lastpage; $counter++)
					{
						if ($counter == $page)
						{
							?><li class="active"><a href="javascript:void(0);"><span><?php echo $counter; ?></span></a></li><?php
						}else{
							?><li><a class="pjCpBtn pjVrPaging" data-search="<?php echo $controller->_get->toInt('listing_search') > 0 ? 'yes' : 'no';?>" data-page="<?php echo $counter; ?>" href="#" ><span><?php echo $counter; ?></span></a></li><?php
						}
					}
				}	
			}
			if ($page < $counter - 1){
			    ?><li><a class="pjCpBtn pjVrPaging" data-search="<?php echo $controller->_get->toInt('listing_search') > 0 ? 'yes' : 'no';?>" data-page="<?php echo $page + 1; ?>" aria-label="Next" href="#" ><span aria-hidden="true"><?php __('front_paging_next');?> &raquo;</span></a></li><?php
			}else{
				?><li><a class="pjCpBtn" aria-label="Next" href="javascript:void(0);" ><span aria-hidden="true"><?php __('front_paging_next');?> &raquo;</span></a></li><?php
			}
			?>
		</ul>
		<?php
	} 
	?>
</div><!-- /.pjVrPagination -->