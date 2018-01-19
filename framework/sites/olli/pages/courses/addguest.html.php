<?php

FrameworkManager::loadLogic('course');
FrameworkManager::loadLogic('term');
FrameworkManager::loadLogic('product');
FrameworkManager::loadLogic('cart');

$course_sku_id = Page::get('option');

if ($active_term = TermLogic::getActiveRegistrationTerm()) {
	
	if ($course_sku_struct = CourseLogic::getTermById($course_sku_id)) {
		if ($course_sku_struct->term_id != $active_term->id) Page::redirect(ConfigurationManager::get('DIR_WS_HOME') . 'courses/');
		if ($course_sku_struct->disable_registration == 1) Page::redirect(ConfigurationManager::get('DIR_WS_HOME') . 'courses/?registrationdisabled=true');
		
		if ($course_struct = CourseLogic::getCourseById($course_sku_struct->product_id)) {
			if ($course_name = Page::getControlById('course_name')) {
				$course_name->setText($course_struct->name);
			}
		} else Page::redirect( ConfigurationManager::get('DIR_WS_HOME') );
	} else Page::redirect( ConfigurationManager::get('DIR_WS_HOME') );
} else Page::redirect( ConfigurationManager::get('DIR_WS_HOME') );

$first_name	= Page::get('first');
$last_name	= Page::get('last');
$email		= Page::get('email');
	
if (Page::isPostBack() && $first_name !== false && $last_name !== false) {
	
	###################

	$customer = Membership::getProvider();
	#$cart = $customer->getCart();

	if ($sku = ProductLogic::getSkuById($course_sku_id)) {
	
		$quantity = 1;
		$message = '';
		$merge_item = false;
		
		#$cart_struct = $customer->addCartItem($sku);
		if ($cart_struct = $customer->addCartItem($sku, $quantity, $message, $merge_item)) {
			CartLogic::setOrCreateCartParameterByCartIdAndParam($cart_struct->id, 'for_guest', 1);
			CartLogic::setOrCreateCartParameterByCartIdAndParam($cart_struct->id, 'guest_first_name', $first_name);
			CartLogic::setOrCreateCartParameterByCartIdAndParam($cart_struct->id, 'guest_last_name', $last_name);
			
			if (!empty($email)) {
				CartLogic::setOrCreateCartParameterByCartIdAndParam($cart_struct->id, 'guest_email', $email);
			}
			
			Page::redirect(ConfigurationManager::get('DIR_WS_HOME') . 'members/cart/');
		}
	}
	##################
}

?>