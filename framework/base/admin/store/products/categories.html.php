<?php
FrameworkManager::loadLogic('product');
FrameworkManager::loadLogic('category');

if ($product_id = Page::get('prodid')) {
	
	if ($action = Page::get('action')) {
	
		switch ($action) {
			case 'addcategory':
				if ($category_id = Page::get('catid')) {
					ProductLogic::addProductToCategory($product_id, $category_id);
					NotificationManager::addMessage('Category added.');
				}
				break;
			case 'removecategory':
				if ($category_id = Page::get('catid')) {
					ProductLogic::removeProductFromCategory($product_id, $category_id);
					NotificationManager::addMessage('Category removed.');
				}
				break;
		}
	}
	
	// Get and Set Product Name
	$product = ProductLogic::getProductById($product_id);

	// Get Existing Categories
	$existing_categories = ProductLogic::getProductCategoriesByProductId($product_id);
	$selected_categories = array();
	
	while ($cat = $existing_categories->getNext()) {
		$selected_categories[] = $cat->id;
	}
	
	Page::setTitle('Product Categories for ' . $product->name);
	
	$xtest = &Page::getControlById('dl_existing_product_categories');
	$xtest->setData($existing_categories);

	// Get Available Categories
	$categories = CategoryLogic::getAllCategories();
	$display_results = new ResultSet();

	while ($cat = $categories->getNext()) {
		if (!in_array($cat->id, $selected_categories)) {
			$display_results->add($cat);
		}
	}
	
	$test = &Page::getControlById('dl_product_categories');
	$test->setData($display_results);

} else {
	Page::redirect('../index.html');
}

?>