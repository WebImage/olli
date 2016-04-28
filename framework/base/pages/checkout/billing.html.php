<?php

if (!$user = Membership::getUser()) Page::redirect(ConfigurationManager::get('DIR_WS_HOME'));
else {
	$customer = Membership::getProvider();
	if ($customer->getCartTotalItems() == 0) Page::redirect(ConfigurationManager::get('DIR_WS_HOME') . 'shop/');
}
// Load logic
FrameworkManager::loadLogic('country');
FrameworkManager::loadLogic('customeraddress');
FrameworkManager::loadLogic('customercartpayment');
// Load structure
FrameworkManager::loadStruct('store');

// Get currently selected billing_address_id from the members parameters
$customer_address_id = Membership::getParameter('billing_address_id');

$customer_address = Page::getStruct('customeraddress');

// Setup reference string for returned errors in the OrderHelper
$order_error_message = '';

// Build order from cart details
$order = OrderHelper::getFromCart($order_error_message, true);

// If the referenced order error was not empty, add it to the error stack
if (!empty($order_error_message)) ErrorManager::addError($order_error_message);
		
if (Page::isPostBack()) {
	
	$name_parts = explode(' ', $customer_address->name);
	if (empty($customer_address->name))			ErrorManager::addError('Name is required.');
	else if (count($name_parts) < 2) 			ErrorManager::addError('Please enter your first and last name.');
	
	if (empty($customer_address->address1))			ErrorManager::addError('Address is required.');
	if (empty($customer_address->city))			ErrorManager::addError('City is required.');
	if (empty($customer_address->country_id))		ErrorManager::addError('Country is required.');
	if (empty($customer_address->phone1))			ErrorManager::addError('Phone is required.');
	
	if (!empty($customer_address->country_id)) {
		$country_struct = CountryLogic::getCountryById($customer_address->country_id);
		if ($country_struct->iso_code_3 == 'USA' && empty($customer_address->state_province_id))ErrorManager::addError('State/province is required.');
	}
	

	if (empty($customer_address->zip))			ErrorManager::addError('Zip is required.');
	
	// Check payment option submission
	$payment_option_key = Page::get('payment_option');
	
	if ($payment_option = PaymentManager::getPaymentOptionFromFileKey($payment_option_key, $order)) {

		if ($payment_option->validateForm()) {
			// Form validates
		} else {
			$payment_option_errors = $payment_option->getErrors();
			foreach($payment_option_errors as $opt_err) {
				ErrorManager::addError($opt_err);
			}
		}
		
	} else {
		ErrorManager::addError('Please select a payment method.');
	}
	
	if (!ErrorManager::anyDisplayErrors()) {
		
		// Create Shipping Addresses
		
		// Set order owner
		$customer_address->customer_id = $user->getId();

		// Save Customer Address
		if ($customer_address = CustomerAddressLogic::save($customer_address)) {
		
			// Make sure the address is an object
			if (!empty($customer_address) && is_object($customer_address) && !empty($customer_address->id)) {
				Membership::setParameter('billing_address_id', $customer_address->id);
				FrameworkManager::debug('Membership::setParam(\'billing_address_id\', ' . $customer_address->id . ')');
				$payment_struct = $payment_option->getPayment();
				$payment_option_struct = $payment_option->getPaymentOption();
				
				$payment_struct->billing_address_id = $customer_address->id;
				$payment_struct->payment_option_id = $payment_option_struct->id;
				
				// Assume for now that we are only processing one payment type per order
				if (CustomerCartPaymentLogic::createSinglePaymentExecution($user->getId(), $payment_struct, $order->getTotal())) {
					Page::redirect('review.html');
				}
			
			// Otherwise, throw error
			} else {
				ErrorManager::addError('Unable to retrieve billing address.  Please contact support.');
			}
			
		// If unable to save address, throw error
		} else {
			ErrorManager::addError('There was a problem saving your billing address.  Please contact support.');
		}
		
	}
	
} else {
	// Use existing address, if available
	if (!empty($customer_address_id)) {
		$customer_address = CustomerAddressLogic::getCustomerAddressById($customer_address_id);
		FrameworkManager::debug('checkout/billing.html.php - Retrieving customer address record: ' . $customer_address_id);
	}
	
	#if ($payments = CustomerCartPaymentLogic::getCartPaymentsByCustomerId($user->getId())) {
	// Order Payments
	$payments = $order->getPayments();

	#if ($payments = $order->getPayments()) {
	
		// Assume one payment
		if (isset($payments[0])) {
			$payment = $payments[0];

			FrameworkManager::loadLogic('paymentoption');
			
			$payment_option_struct = PaymentOptionLogic::getPaymentOptionById($payment->payment_option_id);

		}
	#}
	
}

Page::setStruct('customeraddress', $customer_address);

/**
 * Load Payment Options Interface
 */

PaymentInterfaceHelper::attachPaymentOptionsToControlByName('ph_payment', $order);

?>