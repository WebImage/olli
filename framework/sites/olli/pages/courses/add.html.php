<?php

FrameworkManager::loadLogic('product');
FrameworkManager::loadLogic('cart');

$customer = Membership::getProvider();
$cart = $customer->getCart();

$sku_id = Page::get('option');

if ($sku = ProductLogic::getSkuById($sku_id)) {

	$quantity = 1;
	$message = '';
	$merge_item = false;
	
	#$cart_struct = $customer->addCartItem($sku);
	if ($cart_struct = $customer->addCartItem($sku, $quantity, $message, $merge_item)) {
		#CartLogic::setOrCreateCartParameterByCartIdAndParam($cart_struct->id, 'for_guest', 1);
		Page::redirect(ConfigurationManager::get('DIR_WS_HOME') . 'members/cart/');
	}
}

Page::redirect(ConfigurationManager::get('DIR_WS_HOME') . 'courses/');

?>