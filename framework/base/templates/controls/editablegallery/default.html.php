<?php

FrameworkManager::loadControl('datalist');

FrameworkManager::loadLogic('assetmanager');

$category_id 		= $this->getCategoryId();
$asset_type_id		= null;
$current_page		= 1;

$images_per_row		= $this->getImagesPerRow();
$rows_per_page		= $this->getRowsPerPage();
$results_per_page	= $images_per_row * $rows_per_page;

$max_image_width	= $this->getMaxImageWidth();

// Get Assets
if ($asset_type = AssetManagerLogic::getAssetTypeByName('Image')) {
	$asset_type_id = $asset_type->id;
}
$assets = AssetManagerLogic::searchManageableAssets($category_id, $asset_type_id, null, null, null, null, null, $current_page, $results_per_page);
#echo '<pre>';
#print_r($
if ($assets->getCount() == 0) {
	$gallery_html = '<p>There are not currently any images.</p>';
} else {
	// Setup Gallery Template
	$item_template = '<td valign="top"><a href="<Data field="file_src" />" class="thickbox" title="<Data field="caption"/>"><img src="<Data field="file_src" />" width="100" border="0" /></a></td>';
	
	$datalist = new DataListControl();
	$datalist->setData(new ResultSet());
	$datalist->setData($assets);
	$datalist->setHeaderTemplate('<table cellspacing="' . $this->getImageSpacing() . '" cellpadding="0" border="0" align="center">');
	$datalist->addItemTemplateByHtml($item_template);
	$datalist->setEmptyItemTemplate('<td>&nbsp;</td>');
	$datalist->setGroupItemTemplateByHtml('<tr>%s</tr>');
	$datalist->setItemsPerGroup($images_per_row);
	$datalist->setFooterTemplate('</table>');

	// Render Control Contents
	$gallery_html = $datalist->render();
}

?>