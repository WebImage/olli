<?php

$customer_id = Page::get('customerid');

if (!$customer_id) {
	NotificationManager::addMessage('Be sure to enter a membership id below.');
} else {
	FrameworkManager::loadLogic('customeraddress');
	FrameworkManager::loadLogic('customercartpayment');
	FrameworkManager::loadLogic('customercartshipment');
	FrameworkManager::loadLogic('customerpaymentmethod');
	
	// Get customer associated data
	$customer_addresses		= CustomerAddressLogic::getCustomerAddressesByCustomerId($customer_id);
	$customer_cart_payments		= CustomerCartPaymentLogic::getCartPaymentsByCustomerId($customer_id);
	$customer_cart_shipments	= CustomerCartShipmentLogic::getShipmentsByCustomerId($customer_id);
	$customer_payment_methods	= CustomerPaymentMethodLogic::getCustomerPaymentMethodsByCustomerId($customer_id);

	$dg_addresses			= &Page::getControlById('dg_addresses');
	$dg_cart_payments		= &Page::getControlById('dg_cart_payments');
	$dg_customer_cart_shipments	= &Page::getControlById('dg_customer_cart_shipments');
	$dg_customer_payment_methods	= &Page::getControlById('dg_customer_payment_methods');
	
	$dg_addresses->setData($customer_addresses);
	$dg_cart_payments->setData($customer_cart_payments);
	$dg_customer_cart_shipments->setData($customer_cart_shipments);
	$dg_customer_payment_methods->setData($customer_payment_methods);
	/*
		echo '<pre>';
	print_r($customer_addresses);
	echo '<hr>';
	print_r($customer_cart_payments);
	echo '<hr>';
	print_r($customer_cart_shipments);
	echo '</pre>';
	exit;*/
}

?>