<!DOCTYPE html 
     PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
     "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html>
<head>
<cms:PageHeader debug="true" />
<script type="text/javascript" src="<?php echo ConfigurationManager::get('DIR_WS_ADMIN_ASSETS_JS') ?>global.js"></script>
<script type="text/javascript" src="<?php echo ConfigurationManager::get('DIR_WS_GASSETS_JS') ?>jquery/jquery.js"></script>
<script type="text/javascript" src="<?php echo ConfigurationManager::get('DIR_WS_GASSETS_JS') ?>jquery/jquery-ui.min.js"></script>
<script type="text/javascript" src="<?php echo ConfigurationManager::get('DIR_WS_GASSETS_JS') ?>gears/gears_init.js"></script>
<script type="text/javascript">
if (!window.google || !google.gears) {
	use_google_gears = false;
} else {
	use_google_gears = false;
}

var current_category_id = null;
var DIR_WS_ADMIN_ROOT = '<?php echo ConfigurationManager::get('DIR_WS_ADMIN') ?>';
function insertImage(asset_id, asset_src, asset_width, asset_height) {
	<?php
	if (strlen($callback) > 0) {
		echo $callback . ';';
		?>
		window.close();
		<?php
	} else {
	?>
	return false;
	<?php
	}
	?>
	/**
	 In the future we'll add the ability to return an Asset object:
	var asset_object = new Asset();
	*/
}
function handleReceiveUpdateAssets(data, textStatus) {
	$('#assets').html(data);
	$('#assets').fadeIn('slow');
}
function handleCategoryAdded(data, textStatus) {
	if (data == 'false') {
		alert('There was an error addding your category.  Please contact support.');
	} else {
		current_category_id = data;
		alert('handleCategoryAdded: ' + current_category_id + ' ---' + data);
		$.ajax({
			type:"GET",
			url:refresh_url,
			success:handleReceiveUpdateCategories
			});
	}
}
function handleReceiveUpdateCategories(data, textStatus) {
	$('#categories').html(data);
	changeCategory(current_category_id);
}
function changeCategory(cat_id, name) {
	if (cat_id != current_category_id) { // Prevent from refreshing if it is the same category
		current_category_id = cat_id;
		url = DIR_WS_ADMIN_ROOT + 'assetmanager/ajax_assets.html?catid=' + cat_id;
		//$('#assets').html('Loading...');
		$('#assets').fadeOut('fast');
		$('#category-name').html(name);
		$.ajax({
			type:"GET",
			url:url,
			success:handleReceiveUpdateAssets
			});
	}
}
function addCategory(category_name) {
	if (category_name.length > 0) {
		add_url = DIR_WS_ADMIN_ROOT + 'assetmanager/ajax_addcategory.html?name=' + escape(category_name);
		refresh_url = DIR_WS_ADMIN_ROOT + 'assetmanager/ajax_categories.html';
		$('#categories').html('Refreshing...');
		
		$.ajax({
			type:"GET",
			url:add_url,
			success:handleCategoryAdded,
			error:function(){
				alert('possible error');
			}
			});
	} else {
		alert('You must specify a category name.');
	}
}
$(document).ready(function(){
	changeCategory(0, 'Unassigned Assets');
	$('#categories a').click(function() {
		
		$('#categories li').removeClass('selected');
		
		_this = $(this);
		_this.parent('li').addClass('click-confirm');
		setTimeout(function() {
			 _this.parent('li').removeClass('click-confirm');
		 }, 100);
		 setTimeout(function() {
			 _this.parent('li').addClass('selected');
		 }, 200);
		
	});
	
	//if (!use_google_gears) alert('Did you know that you can use Google Gears to drag and drop files?');

});
function enableAssetEditMode() {
	$('#assets').hide('fast');
	//$('#category-window').hide();
	$('#categories').animate({
	      opacity:.20
	});
	$('#asset-change-window').show();
	/*
	$('#asset-window').animate({
		left:'8px'
		}, 300);
	$('#upload-window').animate({
		left:'8px'
		}, 300);
	*/
	setTimeout(function() {
		disableAssetEditMode();
		}, 2000);
	
}
function disableAssetEditMode() {
	/*
	$('#asset-window').animate({
		left:'216px'
		}, 200);
	$('#upload-window').animate({
		left:'216px'
		}, 200);
	*/
	$('#asset-change-window').hide();
	$('#assets').show('fast');
	
	setTimeout(function() {
		//$('#category-window').show();
		$('#categories').animate({
		      opacity:1
		});
	}, 220);
}
</script>

</head>
<body>
<cms:PlaceHolder id="ph_admin_main" />
</body>
</html>
