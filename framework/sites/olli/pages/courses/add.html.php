<?php

FrameworkManager::loadLibrary('string.helper');
FrameworkManager::loadLibrary('string.urlmanipulator');
FrameworkManager::loadLogic('product');
FrameworkManager::loadLogic('cart');
FrameworkManager::loadLogic('memberterm');

$customer = Membership::getProvider();
$cart = $customer->getCart();

$sku_id = Page::get('option');

if ($sku = ProductLogic::getSkuById($sku_id)) {

	$quantity = 1;
	$message = '';
	$merge_item = false;

	$product = ProductLogic::getProductBaseById($sku->product_id);
    $course_key = CWI_STRING_Helper::strToMachineKey($product->getName());
	$return_url = ConfigurationManager::get('DIR_WS_HOME') . 'courses/view/' . $course_key . '-' . $sku->id . '.html';

	$is_considered_member = MemberTermLogic::isMemberOrMembershipInCart($customer);

	if ($is_considered_member) {
        $customer->addCartItem($sku, $quantity, $message, $merge_item);
        Page::redirect(ConfigurationManager::get('DIR_WS_HOME') . 'members/cart/');
    } else {
	    $return_url = CWI_STRING_UrlManipulator::appendUrl($return_url, 'message', 'Please add a membership to your cart before proceeding');
	    Page::redirect($return_url);
	}
}

Page::redirect(ConfigurationManager::get('DIR_WS_HOME') . 'courses/');