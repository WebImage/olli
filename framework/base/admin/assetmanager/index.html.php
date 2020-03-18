<?php

include('global.php');

FrameworkManager::loadLogic('assetmanager');
if (Page::get('delete')) {
	$asset_key_id = Page::get('delete');
	AssetManagerLogic::delete($asset_key_id);
}

$category_id		= Page::get('catid');
$type			= Page::get('type');

if ($category_id == 0) $category_id = '';

if ($type && $asset_type = AssetManagerLogic::getAssetTypeByName($type)) {
	$asset_type_id = $asset_type->id;
} else {
	$asset_type_id		= null;
}
$width_min		= null;
$width_max		= null;
$height_min		= null;
$height_max		= null;
$file_src		= null;
$current_page		= Page::get('p', 1);
$results_per_page	= Page::get('rpp', 12);

$assets = AssetManagerLogic::searchManageableAssets($category_id, $asset_type_id, $width_min, $width_max, $height_min, $height_max, $file_src, $current_page, $results_per_page);

while ($asset = $assets->getNext()) {
	$asset->dimensions = '';
	switch ($asset->asset_type_name) {
		case 'PDF':
			$asset->thumbnail_image = ConfigurationManager::get('DIR_WS_ADMIN_ASSETS_IMG') . 'assetmanager/filetypes/pdf.png';
			$asset->thumbnail_width = 64;
			break;
		case 'DOC':
			$asset->thumbnail_image = ConfigurationManager::get('DIR_WS_ADMIN_ASSETS_IMG') . 'assetmanager/filetypes/doc.png';
			$asset->thumbnail_width = 64;
			break;
		case 'Spreadsheet':
			$asset->thumbnail_image = ConfigurationManager::get('DIR_WS_ADMIN_ASSETS_IMG') . 'assetmanager/filetypes/spreadsheet.png';
			$asset->thumbnail_width = 64;
			break;
		case 'Flash':
			$asset->thumbnail_image = ConfigurationManager::get('DIR_WS_ADMIN_ASSETS_IMG') . 'assetmanager/filetypes/flash.png';
			$asset->thumbnail_width = 64;
			break;
		case 'Image':
		default:
			$asset->thumbnail_image = $asset->file_src;
			$asset->thumbnail_width = 100;
			break;
	}
	
	if (!empty($asset->width) && !empty($asset->height)) $asset->dimensions = $asset->width . ' x ' . $asset->height . '<br />';
	$asset->display_file_name = $asset->original_file_name;
	if (strlen($asset->display_file_name) > 13) {
		$pos = strrpos($asset->display_file_name, '.');
		$asset->display_file_name = substr($asset->display_file_name, 0, 10) . '...' . substr($asset->display_file_name, $pos);
	}
	
	$assets->setAt( $assets->getCurrentIndex(), $asset);
}

$dl_assets = Page::getControlById('dl_assets');
$dl_assets->setData($assets);

$paging_assets = Page::getControlById('paging_assets');
$paging_assets->setLinkBase($base_url);

?>
