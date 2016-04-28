<?php

FrameworkManager::loadLogic('product');

$prod_id = Page::get('prodid');

$sku = Page::getStruct('sku');
$redirect = false;
if (Page::isPostBack()) {
	
	if (empty($sku->name))		ErrorManager::addError('Name is required.');
	if (empty($sku->price))		ErrorManager::addError('Price is required.');

	if ($sku->ship_enabled == 1) {
		if (empty($sku->package_id))	ErrorManager::addError('If &quot;Item can be shipped&quot; is checked, a package type must be selected.');
		if (empty($sku->warehouse_id))	ErrorManager::addError('If &quot;Item can be shipped&quot; is checked, a warehouse must be selected.');
	}
	
	if ($sku->ship_enabled == 1 && empty($sku->weight)) ErrorManager::addError('Weight required (&gt; 0) if &quot;Item can be shipped&quot; is checked.');
	
	if (!ErrorManager::anyDisplayErrors()) {
		if (empty($sku->visible))	$sku->visible = 0;

		if ($sku = ProductLogic::saveSku($sku)) {
			//NotificationManager::addMessage('SKU Saved.');
			// REDIRECT BELOW INSTEAD: Page::redirect('skus.html?prodid=' . $sku->product_id);
			$redirect = true;
		}
	}
} else {
	
	if ($sku_id = Page::get('skuid')) { // Existing sku
		$sku = ProductLogic::getSkuById($sku_id);
	} else {
		$sku->product_id		= $prod_id; // New (prod id will be defined)
		$sku->ship_enabled		= 1;
		$sku->visible			= 1;
		$sku->out_of_stock_visible	= 1;
	}
}

$product = ProductLogic::getProductById($sku->product_id);

if (empty($sku->id)) {
	$sku_base = new SkuBase();
} else {
	$sku_base = ProductLogic::getSkuBaseById($sku->id);
}

/////////////////////////////////////////

$form_html = MetaHelper::getFormHtml($sku_base);

if (Page::isPostBack()) {
	if (!ErrorManager::anyDisplayErrors()) {
		MetaHelper::saveMetaObject($sku_base);
		if ($redirect) Page::redirect('skus.html?prodid=' . $sku->product_id);
	}
}

/////////////////////////////////////////

$product_name = &Page::getControlById('product_name');
$product_name->setText($product->name);

Page::setStruct('sku', $sku);

?>