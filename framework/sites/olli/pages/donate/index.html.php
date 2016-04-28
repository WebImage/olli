<?php

FrameworkManager::loadLogic('product');

if (!$donation_sku = ProductLogic::getSkuBySku('OPENDONATION')) ErrorManager::addError('There is an error with this page.  Please contact OLLI before attempting to make a donation below.');

$customer = Membership::getProvider();

$rs_tribute_types = ResultSetHelper::buildResultSetFromArray(array(
	'in celebration of'	=> 'in celebration of',
	'in honor of'		=> 'in honor of',
	'in memory of'		=> 'in memory of',
	'in name of'		=> 'in name of'
	));

$amount			= Page::get('amount');
$amount_other		= Page::get('amount_other');
$gift_corporate		= Page::get('gift_corporate');
$gift_anonymous		= Page::get('gift_anonymous');
$comments		= Page::get('comments');
$tribute_information	= Page::get('tribute_information');
$tribute_type		= Page::get('tribute_type');
$tribute_description	= Page::get('tribute_description');

if (Page::isPostBack()) {
	$donation_amount = $amount;
	
	if (strlen($gift_corporate) == 0) $gift_corporate = 0;
	if (strlen($gift_anonymous) == 0) $gift_anonymous = 0;
	
	if (empty($amount)) ErrorManager::addError('Please select or enter a valid amount for your donation.');
	else {
		if (!is_numeric($amount)) {
			if ($amount != 'other') ErrorManager::addError('The amount you entered is not valid.  Please select a valid amount for your donation.');
			else {
				if (empty($amount_other)) ErrorManager::addError('Please specify an amount for your donation.');
				else $donation_amount = $amount_other;
	#			else if (!is_numeric($amount_other)) ErrorManager::addError('
			}
		}
	}
	
	if (strlen($comments) > 250) ErrorManager::addError('Comments must be 250 characters or less.  You currently have ' . strlen($comments) . ' characters.');
	if (strlen($tribute_information) > 250) ErrorManager::addError('Tribute name must be 250 characters or less.  You currently have ' . strlen($comments) . ' characters.');
	if (strlen($tribute_description) > 250) ErrorManager::addError('Tribute description must be 250 characters or less.  You currently have ' . strlen($comments) . ' characters.');
	
	if (!ErrorManager::anyDisplayErrors()) {

		$donation_quantity = 1;
			
		if ($cart_item = $customer->addCartItem($donation_sku, $donation_quantity)) {
			
			// Donation Amount
			$cart_item_param = CartLogic::setOrCreateCartParameterByCartIdAndParam($cart_item->id, 'donation_amount', $donation_amount);
			
			// Whether or not this is a corporate donation
			$cart_item_param = CartLogic::setOrCreateCartParameterByCartIdAndParam($cart_item->id, 'is_corporate', $gift_corporate);
			
			// Whether or not this donation should be kept anonymous
			$cart_item_param = CartLogic::setOrCreateCartParameterByCartIdAndParam($cart_item->id, 'is_anonymous', $gift_anonymous);
			
			// Additional Information: comments
			$cart_item_param = CartLogic::setOrCreateCartParameterByCartIdAndParam($cart_item->id, 'comments', $comments);
			
			// Tribute Information: name
			$cart_item_param = CartLogic::setOrCreateCartParameterByCartIdAndParam($cart_item->id, 'tribute_name', $tribute_information);
			
			// Tribute Information: type
			$cart_item_param = CartLogic::setOrCreateCartParameterByCartIdAndParam($cart_item->id, 'tribute_type', $tribute_type);

			// Tribute Information: description
			$cart_item_param = CartLogic::setOrCreateCartParameterByCartIdAndParam($cart_item->id, 'tribute_description', $tribute_description);
			
			Page::redirect( ConfigurationManager::get('DIR_WS_HOME') . 'members/cart/');
			
		} else {
			
			ErrorManager::addError('There was an error while adding this donation to your cart.  Please contact OLLI.');
			
		}
		
	}
} else {
	
	$shopping_cart = $customer->getCart();
	$items = $shopping_cart->getCartItems();
	function olli_donation_get_item_param($parameters, $name) {
		foreach($parameters as $parameter) {
			if (is_a($parameter, 'CartParameterStruct')) {
				if ($parameter->parameter == $name) return $parameter->value;
			}
		}
		return false;
	}
	
	foreach($items as $item) {
		if ($item->getSku()->getCode() == 'OPENDONATION') {
			$parameters = $item->getParameters();
			
			$standard_amounts = array('25.00', '50.00', '75.00', '100.00', '250.00', '500.00');
			
			$amount			= olli_donation_get_item_param($parameters, 'donation_amount');
			$amount_other		= '';
			if (!in_array($amount, $standard_amounts)) {
				$amount_other = $amount;
				$amount = 'other';
			}
			
			$gift_corporate		= olli_donation_get_item_param($parameters, 'is_corporate');
			$gift_anonymous		= olli_donation_get_item_param($parameters, 'is_anonymous');
			$comments		= olli_donation_get_item_param($parameters, 'comments');
			$tribute_information	= olli_donation_get_item_param($parameters, 'tribute_name');
			$tribute_type		= olli_donation_get_item_param($parameters, 'tribute_type');
			$tribute_description	= olli_donation_get_item_param($parameters, 'tribute_description');

			Page::set('amount', $amount);
			Page::set('amount_other', $amount_other);
			Page::set('gift_corporate', $gift_corporate);
			Page::set('gift_anonymous', $gift_anonymous);
			Page::set('comments', $comments);
			Page::set('tribute_information', $tribute_information);
			Page::set('tribute_type', $tribute_type);
			Page::set('tribute_description', $tribute_description);
			
		}
	}
}

$cbo_tribute_type = Page::getControlById('tribute_type');
$cbo_tribute_type->setData($rs_tribute_types);

$comments_len = Page::getControlById('comments_len');
$comments_len->setText(strlen($comments));

?>
