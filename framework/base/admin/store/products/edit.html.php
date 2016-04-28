<?php
Page::addCrumb('Edit Product');

$show_advanced_product_controls = false;

FrameworkManager::loadLogic('product');
FrameworkManager::loadLogic('template');

$product = Page::getStruct('product');
$product_templates = TemplateLogic::getTemplates('Product');

if (Page::isPostBack()) {
	if (empty($product->name)) 		ErrorManager::addError('Product name is required.');
	if (empty($product->meta_class_id)) 	ErrorManager::addError('Attribute class is required.');
	if ($product_templates->getCount() >0 && empty($product->template_id)) 	ErrorManager::addError('Product template is required.');
	if (strlen($product->enable) == 0) $product->enable = 0;
	
	if (!ErrorManager::anyDisplayErrors() && $product = ProductLogic::save($product)) {
		$show_advanced_product_controls = true;
		NotificationManager::addMessage('Product saved.');
	}
	$product_id = $product->id; // For Template
	Page::set('prodid', $product_id);
} else {
	if ($product_id = Page::get('prodid')) {
		$product = ProductLogic::getProductById($product_id);
		$show_advanced_product_controls = true;
	} else {
		$product->enable = 1;
	}
}

$cbo_templates = &Page::getControlById('cbo_templates');
$cbo_templates->setData($product_templates);

Page::setStruct('product', $product);

?>