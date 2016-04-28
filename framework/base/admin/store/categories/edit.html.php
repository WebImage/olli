<?php

FrameworkManager::loadLogic('category');

Page::setTitle('Edit Category');
Page::addCrumb(Page::getTitle());

$category = Page::getStruct('category');

if (Page::isPostBack()) {
	$new_category = empty($category->id);
	if (empty($category->name)) ErrorManager::addError('Name is requird.');
	if (empty($category->meta_class_id)) ErrorManager::addError('Attribute class is required.');
	if (!ErrorManager::anyDisplayErrors()) {
		if (strlen($category->enable) == 0) $category->enable = 0;
		if ($category = CategoryLogic::save($category)) {
			if ($new_category) {
				NotificationManager::addMessage('Category Saved.');
			} else {
				Page::redirect('index.html');
			}
		}
	}
} else {
	if ($category_id = Page::get('catid')) {
		$category = CategoryLogic::getCategoryById($category_id);
	} else {
		$category->enable = 1;
	}
}


$parent_category = &Page::getControlById('parent_category');
$parent_category->setData(
	CategoryLogic::getAllCategoriesExceptId($category->id)
	);

Page::setStruct('category', $category);

?>