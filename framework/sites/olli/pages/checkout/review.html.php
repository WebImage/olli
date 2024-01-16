<?php

// Add required CSS
Page::addStyleSheet(ConfigurationManager::get('DIR_WS_ASSETS_CSS') . 'store/checkout.css');

// Load Libraries
FrameworkManager::loadLibrary('store');
FrameworkManager::loadLibrary('mail');


// Load Logic
FrameworkManager::loadLogic('customeraddress');
FrameworkManager::loadLogic('order');
FrameworkManager::loadLogic('paymentoption');

// Load Data Structure
FrameworkManager::loadStruct('store');

$customer = Membership::getProvider();

if (!$user = Membership::getUser()) Page::redirect(ConfigurationManager::get('DIR_WS_HOME') . 'shop/');
else {
	$customer = Membership::getProvider();
	if ($customer->getCartTotalItems() == 0) Page::redirect(ConfigurationManager::get('DIR_WS_HOME'));
	$cart = $customer->getCart();
}

$error_message = '';
$billing_address_text = '';
$shipping_address_text = '';

if ($order = OrderHelper::getFromCart($error_message)) {

	/**
	 *
	 * Working on this:
	 * CustomerAddressLogic::getCustomerAddressById($order
	 */

	$order_shipments	= $order->getShipments();
	$order_payments		= $order->getPayments();

	foreach($order_shipments as $order_shipment) {
		$order_shipment_struct		= $order_shipment['order_shipment_struct'];
		$shipping_address_struct	= CustomerAddressLogic::getCustomerAddressById($order_shipment_struct->customer_address_id);

		$shipping_address_text  = $shipping_address_struct->name . '<br />';
		$shipping_address_text .= $shipping_address_struct->address1 . '<br />';
		if (!empty($shipping_address_struct->address2))	$shipping_address_text .= $shipping_address_struct->address2 . '<br />';
		$shipping_address_text .= $shipping_address_struct->city . ', ' . $shipping_address_struct->state_province_abbrev . ' ' . $shipping_address_struct->zip . '<br />';
		$shipping_address_text .= $shipping_address_struct->country_iso_code_3;
	}
	if (empty($shipping_address_text)) $shipping_address_text = 'Not available.';
	else {
		$shipping_address_text .= '<br />[ <a href="shipping.html">Edit Shipping Information</a> ]';
	}

	foreach($order_payments as $order_payment) {
		// Billing Address
		$billing_address_text  = $order_payment->billing_name . '<br />';
		$billing_address_text .= $order_payment->billing_address1 . '<br />';
		if (!empty($order_payment->billing_address2))	$billing_address_text .= $order_payment->billing_address2 . '<br />';
		$billing_address_text .= $order_payment->billing_city . ', ' . $order_payment->billing_state_abbrev. ' ' .$order_payment->billing_zip . '<br />';
		$billing_address_text .= $order_payment->billing_country_iso_code_3;
	}
	$billing_address_text .= '<br />[ <a href="billing.html">Edit Billing Information</a> ]';

	if (Page::isPostBack()) {

		if (!ErrorManager::anyDisplayErrors()) {

			if ($order->processPayments()) {
				$order_struct = $order->getOrderStruct();

				#mail('rjones@corporatewebimage.com', 'Order Confirmation for Order #' . $order_struct->id . ' (rjones)', 'Order completed at ' . date('Y-m-d H:i:s') . '.  Should also be sent to: ' . $order_struct->email);
				$customer->emptyCart();

				$html_email = OrderHelper::getConfirmationHtmlEmail($order);

				$mail = new MailMessage();
				$mail->setFrom('no-reply@olli.csumb.edu');
				$mail->setReplyTo('no-reply@olli.csumb.edu');
				$mail->setSubject('OLLI Order #' . $order->getId() . ' confirmation');
				$mail->addRecipient($order->getEmail());
				$mail->setHtmlBody($html_email);
				$mail->send();

				Page::redirect('ollithankyou.html');
			}

			if ($order->anyErrors()) {
				$order_errors = $order->getErrors();
				foreach($order_errors as $order_error) {
					ErrorManager::addError($order_error);
				}
			}
		}
	}

	/**
	 * For Display
	 */
	$cart_items = $cart->getCartItems();
	$shopping_cart = new Collection();

	foreach($cart_items as $cart_item) {
		$sku = $cart_item->getSku();
		$product = $cart_item->getProduct();

		$item = new stdClass();
		$item->quantity = $cart_item->getQuantity();
		$item->name = $product->getName();
		$item->price = '$'.number_format($cart_item->getUnitPrice(), 2);
		$item->total_price = '$'.number_format($cart_item->getTotalPrice(), 2);

		$shopping_cart->add($item);
	}

	// Get Page Controls for Display
	$dl_cart_items		= Page::getControlById('dl_cart_items');
	$dl_cart_items->setData($shopping_cart);

	$lbl_shipping_info	= Page::getControlById('lbl_shipping');
	$lbl_billing_info	= Page::getControlById('lbl_billing');

	$lbl_subtotal		= Page::getControlById('lbl_subtotal');
	$lbl_tax		= Page::getControlByid('lbl_tax');
	$lbl_shipping		= Page::getControlById('lbl_shipping_cost');
	$lbl_total		= Page::getControlById('lbl_total');

	// Display Billing & Shipping Address Information
	$lbl_shipping_info->setText(	$shipping_address_text);
	$lbl_billing_info->setText(	$billing_address_text);

	// Display Pricing Information
	$lbl_subtotal->setText(	'$' . number_format($cart->getSubTotal(),2) );
	$lbl_tax->setText(	'$' . number_format($order->getTax(),2) );
	$lbl_shipping->setText(	'$' . number_format($order->getShippingCost(),2) );
	$lbl_total->setText(	'$' . number_format($order->getTotal(), 2) );

} else {
	ErrorManager::addError($error_message);
}

?>
