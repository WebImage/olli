<?php

include('global.php');

FrameworkManager::loadLogic('assetmanager');

$asset_category = Page::getStruct('assetcategory');

if (Page::isPostBack())
{
	if (!empty($asset_category->name)) {
		AssetManagerLogic::saveCategory($asset_category);
		Page::redirect('categories.html');
	}
}
else
{
	if ($category_id = Page::get('catid'))
	{
		$asset_category = AssetManagerLogic::getCategoryById($category_id);
	}
}

Page::setStruct('assetcategory', $asset_category);

?>