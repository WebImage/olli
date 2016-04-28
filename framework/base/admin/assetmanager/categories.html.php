<?php

include('global.php');

FrameworkManager::loadLogic('assetmanager');

$asset_category = Page::getStruct('assetcategory');

if (Page::isPostBack()) {
	if (!empty($asset_category->name)) {
		AssetManagerLogic::saveCategory($asset_category);
	}
} else if (Page::get('delete')) {
	AssetManagerLogic::deleteCategory(Page::get('delete'));
}


?>