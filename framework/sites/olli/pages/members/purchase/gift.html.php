<?php

// Load logic
FrameworkManager::loadLogic('membership'); // Core membership logic
FrameworkManager::loadLogic('member'); // OLLI member logic
FrameworkManager::loadLogic('memberprofile'); // OLLI member profile logic
FrameworkManager::loadLogic('cart');

// Load data structure
FrameworkManager::loadStruct('membership');
FrameworkManager::loadStruct('memberprofile');

// Get display controls
$membership_levels = &Page::getControlById('membership_levels');
$membership_nolevels = &Page::getControlById('membership_nolevels');

$membership = Membership::getProvider();

/*
if ($membership->getUser()) { // If the person is already signed in, there's no point in having them fill out the questions again
	$membership_fields = &Page::getControlById('membership_fields');
	$membership_fields->visible(false);
} else {
	$account_message = &Page::getControlById('account_message');
	$account_message->setText('<p>Already have an account?  <a href="' . ConfigurationManager::get('DIR_WS_HOME') . 'login.html?returnpath=' . urlencode(ConfigurationManager::get('DIR_WS_HOME') . 'members/purchase/') .'">Login here first.</a></p>');
}
*/

/**
 * Retrieve the membership types that are available for purchase today
 */
$member_types = MemberSkuLogic::getAvailableMemberTypes();

if ($member_types->getCount() == 0) {
	// If there are not currently any membership types available for purchase (e.g. between semesters), hide controls and display friendly message.
	$membership_levels->visible(false);
	$membership_nolevels->visible(true);
} else {
	// Iterate through membership types and select previously selected membership level
	while ($member_type = $member_types->getNext()) {
		if ($member_type->sku_id == Page::get('member_level') || $member_types->getCount() == 0) {
			$member_type->selected = ' checked="true" ';
		} else {
			$member_type->selected = '';
		}
		$member_types->setAt( $member_types->getCurrentIndex(), $member_type );
	}
	
	// Membership levels data list - set data
	$dl_membership_levels = &Page::getControlById('dl_membership_levels');
	$dl_membership_levels->setData($member_types);
	
	/**
	 * Handle Posted Data
	 */
	if (Page::isPostBack()) {
		if (strlen(Page::get('member_level')) == 0) ErrorManager::addError('Please select a membership level.');
		
		// Only need to check profile if the current user is not already a user
		#if (!$membership->getUser()) {
			
			$first_name		= Page::get('first_name');
			$last_name		= Page::get('last_name');
			$email			= Page::get('email');
			$delivery_method	= Page::get('delivery_method');
			$gift_recipient_message	= Page::get('gift_recipient_message');
			
			if (empty($first_name))		ErrorManager::addError('Please enter a first name.');
			if (empty($last_name))		ErrorManager::addError('Please enter your last name.');
			if (empty($delivery_method))	ErrorManager::addError('Please select a delivery method for the gift recipient.');
			else if ($delivery_method == 'email' && empty($email)) ErrorManager::addError('An email is required if "Electronically" is selected as a delivery method.');
		#}
		
		if (!ErrorManager::anyDisplayErrors()) {
			
			FrameworkManager::loadLogic('product');

			$sku_id = Page::get('member_level');
			
			if ($sku = ProductLogic::getSkuById($sku_id)) {
				$message = '';
				$merge_cart_items = false; // Allows this product type to be added to the cart
				$cart_struct = $membership->addCartItem($sku, 1, $message, $merge_cart_items);
				
				// Set cart item paramters
				CartLogic::setOrCreateCartParameterByCartIdAndParam($cart_struct->id, 'is_gift', 1);
				CartLogic::setOrCreateCartParameterByCartIdAndParam($cart_struct->id, 'first_name', $first_name);
				CartLogic::setOrCreateCartParameterByCartIdAndParam($cart_struct->id, 'last_name', $last_name);
				CartLogic::setOrCreateCartParameterByCartIdAndParam($cart_struct->id, 'delivery_method', $delivery_method);
				CartLogic::setOrCreateCartParameterByCartIdAndParam($cart_struct->id, 'gift_recipient_message', $gift_recipient_message);
				
				if (!empty($email)) {
					CartLogic::setOrCreateCartParameterByCartIdAndParam($cart_struct->id, 'email', $email);
				}
				#Page::redirect(ConfigurationManager::get('DIR_WS_HOME') . 'members/cart/');
			} else {
				ErrorManager::addError('There is an error with the membership you selected.  Please contact support.');
			}
			
			if (!ErrorManager::anyDisplayErrors()) {
				Page::redirect(ConfigurationManager::get('DIR_WS_HOME') . 'members/cart/');
			}
			
		}
		
	}
}

?>