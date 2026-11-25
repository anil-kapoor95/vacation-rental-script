<div class="pjDrawSearch_Holder">
	<div id="pjDrawSearch_Canvas" class="pjDrawSearch_Canvas"></div>
	<textarea id="pjDrawSearch_Json" style="display:none;"><?php echo isset($tpl['arr']) && is_array($tpl['arr']) ? pjAppController::jsonEncode($tpl['arr']) : NULL;?></textarea>
</div>
<?php
if($tpl['arr']['show_clear'] == true)
{
    if (isset($tpl['arr']['clear_tag']) && $tpl['arr']['clear_tag'] == 'button')
    {
    	?><button type="button" class="<?php echo @$tpl['arr']['clear_class']; ?>" id="pjDrawSearch_ClearMap" disabled="disabled"><?php echo @$tpl['arr']['clear_text']; ?></button><?php
    } else {
    	?><input type="button" value="<?php echo @$tpl['arr']['clear_text']; ?>" class="<?php echo @$tpl['arr']['clear_class']; ?>" id="pjDrawSearch_ClearMap" disabled="disabled" /><?php
    }
}
?>