<?php

FrameworkManager::loadLogic('paymentoptionparameter');

if (!$user = Membership::getUser()) Page::redirect(ConfigurationManager::get('DIR_WS_HOME') . 'shop/');
else {
	$customer = Membership::getProvider();
	if ($customer->getCartTotalItems() == 0) Page::redirect(ConfigurationManager::get('DIR_WS_HOME'));
	$cart = $customer->getCart();
}

// Check that the order id is set
if (!$order_id = Membership::getParameter('PAYPAL_ORDER_ID')) Page::redirect(ConfigurationManager::get('DIR_WS_HOME'));


// Check that the order is valid
if ($order = OrderHelper::getFromOrderId($order_id)) {
	 
	#$order_shipments	= $order->getShipments();
	$order_payments		= $order->getPayments();
	
	if (!isset($order_payments[0])) Page::redirect(ConfigurationManager::get('DIR_WS_HOME'));
	if ($user->getId() != $order->getCustomerId()) Page::redirect(ConfigurationManager::get('DIR_WS_HOME'));


	$order_payment = $order_payments[0];
	
	// Get payment option parameters
	$payment_option_parameters = new Dictionary();
	$rs_payment_option_parameters = PaymentOptionParameterLogic::getParametersByPaymentOptionId($order_payment->payment_option_id);
	while ($payment_option_parameter_struct = $rs_payment_option_parameters->getNext()) {
		$payment_option_parameters->set($payment_option_parameter_struct->parameter, $payment_option_parameter_struct->value);
	}
	Page::set('business', $payment_option_parameters->get('account_email'));
	
	/**
	 * Parse name and try to make sense of it
	 */
	$name = preg_replace('/(mr\.? |mrs\.?| ms\.? |miss | jr| sr| ii| iii| iv|[^a-z \.\-]+)/i', '', $order_payment->billing_name);
	$name_parts = explode(' ', $name);
	$first_name = '';
	$last_name = '';
	
	if (count($name_parts) > 0) {
		if (count($name_parts) == 1) {
			$first_name = $name_parts[0];
		} else if (count($name_parts) == 2) {
			$first_name = $name_parts[0];
			$last_name = $name_parts[1];
		} else { // > 2
			$last_name = $name_parts[count($name_parts)-1];
			array_pop($name_parts);
			$first_name = implode(' ', $name_parts);
		}
	}
	
	// Set paypal variables
	Page::set('invoice',	$order->getId());
	Page::set('address1',	$order_payment->billing_address1);
	Page::set('address2',	$order_payment->billing_address2);
	Page::set('city',	$order_payment->billing_city);
	Page::set('country',	$order_payment->billing_country_iso_code_2);
	Page::set('email',	$order->getEmail());
	Page::set('first_name',	$first_name);
	Page::set('last_name',	$last_name);
	Page::set('state',	$order_payment->billing_state_abbrev);
	Page::set('zip',	$order_payment->billing_zip);
	Page::set('return',	'http://' . ConfigurationManager::get('DOMAIN') . ConfigurationManager::get('DIR_WS_HOME') . 'checkout/thankyou.html');

	#$cart_items		= $cart->getCartItems();
	$shopping_cart = new ResultSet();

	$items = $order->getOrderItems();

	$index = 0;
	foreach($items as $order_item) {
		$index++;
		
		$item = new stdClass();
		$item->index		= $index;
		$item->quantity		= $order_item['order_item_struct']->quantity;
		$item->name		= $order_item['order_item_struct']->product_name;
		$item->price		= $order_item['order_item_struct']->price;
		$item->total_price	= $order_item['order_item_struct']->total_price;

		$shopping_cart->add($item);
	}

	// Add shipping and handling as an item since we can't get PayPal to take the "shipping" field
	$shipping = new stdClass();
	$shipping->index	= ($index+1);
	$shipping->quantity	= 1;
	$shipping->name		= 'Shipping and Handling';
	$shipping->price	= number_format($order->getShippingCost(), 2);
	$shipping->total_price	= number_format($order->getShippingCost(), 2);
	$shopping_cart->add($shipping);
	
	// Get Page Controls for Display
	$dl_cart_items		= &Page::getControlById('dl_cart_items');
	$dl_cart_items->setData($shopping_cart);
	
} else {
	Page::redirect(ConfigurationManager::get('DIR_WS_HOME'));
}

?>