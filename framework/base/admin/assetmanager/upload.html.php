<?php

FrameworkManager::loadLibrary('html.form.imagefileupload');
include('global.php');

FrameworkManager::loadLogic('assetmanager');
$asset = Page::getStruct('asset');

if ($category_id = Page::get('catid')) {
	$asset->category_id = $category_id;
}

/*define('ASSETMANAGER_AUTORENAME', true);
define('ASSETMANAGER_', false);

class AssetManager {
	var $m_assetLocation;
	function AssetManager($file_system_path) {
		$this->m_assetLocation = $file_system_path;
	}

//http://www.php.net/imagecopyresized
}
*/
if (!is_writable(ConfigurationManager::get('DIR_FS_ASSETS_WMS'))) ErrorManager::addError(ConfigurationManager::get('DIR_FS_ASSETS_WMS') . ' is not a writeable directory.');
					  
if (Page::isPostBack()) {
	
	#if (empty($asset->asset_type_id)) ErrorManager::addError('Please select an asset type.');
					  
	if (!ErrorManager::anyDisplayErrors()) {
		$upload_folder = ConfigurationManager::get('DIR_FS_ASSETS_WMS');
		
		$upload = new CWI_HTML_FORM_ImageFileUpload('assetupload', $upload_folder);
		
		if ($upload->handleUpload()) {

			$asset->file_src	= $upload->getWSPath();
			$asset->width		= $upload->getWidth();
			$asset->height		= $upload->getHeight();
			
			$asset->manageable	= 1;
			
			if ($asset_type = AssetManagerLogic::getAssetTypeFromFileName($asset->file_src)) {
				$asset->asset_type_id = $asset_type->id;
				$save_result = AssetManagerLogic::saveUpload($upload, $asset);
				
				Page::redirect($home_url);
				
			} else {
				ErrorManager::addError('Unable to determine a file type for this file.'); 
			}
		} else {
			if (!empty($asset->id)) { // Update category and asset type
				$submitted_asset = $asset;
				$asset = $asset = AssetManagerLogic::getAssetById($asset->id);
				$asset->asset_type_id = $submitted_asset->asset_type_id;
				$asset->category_id = $submitted_asset->category_id;
				$asset->caption = $submitted_asset->caption;
				AssetManagerLogic::save($asset);
				Page::redirect($home_url);
			} else {
				ErrorManager::addError('An error occurred while uploading your file: ' . $upload->getError());
			}
		}
		
	}
} else {
	if ($asset_id = Page::get('assetid')) {
		$asset = AssetManagerLogic::getAssetById($asset_id);
	}
}

Page::setStruct('asset', $asset);

// HTML to display image preview - if there is one
$show_image_html = '';

if (strlen($asset->file_src) > 0) {
	if ($asset->asset_type_id == 1) {
		if ($asset->width > 500) {
			
			$show_image_html = '<p><img src="' . $asset->file_src . '" width="450" border="0" /></p>';
		} else {
			$show_image_html = '<p><img src="' . $asset->file_src . '" width="' . $asset->width . '" height="' . $asset->height . '" border="0" /></p>';
		}
	}
}
?>