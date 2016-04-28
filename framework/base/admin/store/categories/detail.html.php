<?php

FrameworkManager::loadLogic('category');

$category_id = Page::get('catid');
$category = CategoryLogic::getCategoryBaseById($category_id);

$form_html = MetaHelper::getFormHtml($category);

if (Page::isPostBack()) {
	if (!ErrorManager::anyDisplayErrors()) {
		MetaHelper::saveMetaObject($category);
	}
}

?>