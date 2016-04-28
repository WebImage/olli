<?php

if (Page::isPostBack()) {
	$category_id = Page::get('editablegallery_categoryid');
	if (empty($category_id)) {
		ErrorManager::addError('Category must be defined.');
	} else {
		$this->setCategoryId($category_id);
	}
} else {
	if ($category_id = $this->getCategoryId()) {
		Page::set('editablegallery_categoryid', $category_id);
	}
}

$link = ConfigurationManager::get('DIR_WS_ADMIN') . 'assetmanager/';

if ($category_id = $this->getCategoryId()) {
	$link .= '?catid=' . $category_id;
}

$asset_manager_link = '<p><img src="' . ConfigurationManager::get('DIR_WS_ADMIN_ASSETS_IMG') . 'icons/i_film.gif" align="absmiddle" /> <a href="' . $link . '" target="assetmanager" onclick="window.open(\'' . $link . '\', \'assetmanager\', \'width=640,height=480,scrollbars=1\');return false;"><strong>Open Asset Manager</strong></a></p>';

?>