<div id="reviews" class="tab-pane<?php echo $active_tab == 'reviews' ? ' active' : NULL;?>">
    <div class="panel-body">
        <div class="panel-body-inner">
            
            <div class="ibox float-e-margins">
            	<div class="ibox-content no-margins no-padding no-top-border">
            		<div class="row m-b-md">   
                        <div class="col-lg-3 col-lg-offset-9 col-md-12">
                            <select id="rating_type_id" name="rating_type_id" class="form-control">
                                <option value="">-- <?php __('lblAll')?> --</option>
                                <?php
                                foreach($tpl['user_type_arr'] as $k => $v)
                                {
                                    ?>
                                    <option value="<?php echo $v['id'];?>"><?php echo pjSanitize::html($v['title']);?></option>
                                    <?php
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    
            		<div id="reviews_grid" class="pj-grid"></div>
            	</div>
            </div>
            
        </div>
    </div>
</div>