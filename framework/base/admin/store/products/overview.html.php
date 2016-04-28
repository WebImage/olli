<?php
Page::addCrumb('Edit Product');

$show_advanced_product_controls = false;

FrameworkManager::loadLogic('product');

$product = Page::getStruct('product');

if (Page::isPostBack()) {
	if (empty($product->name)) 		ErrorManager::addError('Product name is required.');
	if (empty($product->meta_class_id)) 	ErrorManager::addError('Attribute class is required.');
	if (empty($product->template_id)) 	ErrorManager::addError('Product template is required.');
	
	if (!ErrorManager::anyDisplayErrors() && $product = ProductLogic::save($product)) {
		$show_advanced_product_controls = true;
		NotificationManager::addMessage('Product saved.');
	}
	$product_id = $product->id; // For Template
} else {
	if ($product_id = Page::get('prodid')) {
		$product = ProductLogic::getProductBaseById($product_id);
		$show_advanced_product_controls = true;
	} else {
		$product->enable = 1;
	}
}

// Product Name
$lbl_product_name = &Page::getControlById('lbl_product_name');
$lbl_product_name->setText($product->getName());

// Product Skus
$existing_skus = ProductLogic::getSkusByProductId($product_id);

$product_sku_list = &Page::getControlById('product_sku_list');
if ($existing_skus->getCount() > 0) {
	$product_sku_list->setData($existing_skus);
} else {
	$product_sku_list = new LiteralControl();
	$product_sku_list->setText('There are not currently any SKUs associated with this product.');
}

// Product Categories

$existing_categories = ProductLogic::getProductCategoriesByProductId($product_id);
#$selected_categories = array();

#while ($cat = $existing_categories->getNext()) {
#	$selected_categories[] = $cat->id;
#}


$dl_categories = &Page::getControlById('dl_existing_product_categories');
$dl_categories->setData($existing_categories);

?>