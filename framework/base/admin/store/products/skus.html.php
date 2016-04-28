<?php

FrameworkManager::loadLogic('product');

$prod_id = Page::get('prodid');

$existing_skus = ProductLogic::getSkusByProductId($prod_id, true);

$product_sku_list = &Page::getControlById('product_sku_list');
if ($existing_skus->getCount() > 0) {
	while ($sku = $existing_skus->getNext()) {
	if ($sku->visible == 0) $sku->style = ' style="text-decoration:line-through;background-color:#e1e1e1;"';
		else $sku->style = '';
		$existing_skus->setAt($existing_skus->getCurrentIndex(), $sku);
	}
	$product_sku_list->setData($existing_skus);
} else {
	$product_sku_list = new LiteralControl();
	$product_sku_list->setText('There are not currently any SKUs associated with this product.');
}

?>