<?php

// Load Logic
FrameworkManager::loadLogic('category');

// Instantiate result set for categories
$rs_categories = new ResultSet();
	
function build_admin_store_categories_hierarchy(&$result_set, $parent_id=0, $level=0) {
	
	$rs_this_categories = CategoryLogic::getCategoriesByParentId($parent_id);
	
	while ($category_struct = $rs_this_categories->getNext()) {
		$category_struct->space_indent = str_repeat('&nbsp;', ($level*5) );
		$result_set->add($category_struct);
		build_admin_store_categories_hierarchy($result_set, $category_struct->id, $level+1);
	}
}

build_admin_store_categories_hierarchy($rs_categories);

$dl_categories = Page::getControlById('dl_categories');
$dl_categories->setData($rs_categories);

?>