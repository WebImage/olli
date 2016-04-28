<?php

FrameworkManager::loadLibrary('store');
FrameworkManager::loadLibrary('upay');

$order_id = Membership::getParameter('CHECKOUT_ORDER_ID');

Page::set('EXT_TRANS_ID', $order_id);

$order = OrderHelper::getFromOrderId($order_id);
$order_struct = $order->getOrderStruct();
$payments = $order->getPayments();
$payment = $payments[0];

// UPay variables
Page::set('EXT_TRANS_ID_LABEL', 'Order Id');
Page::set('EXT_TRANS_ID', $order_id);


Page::set('BILL_NAME', $payment->billing_name);
Page::set('BILL_EMAIL_ADDRESS', $order_struct->email);
Page::set('BILL_STREET1', $payment->billing_address1);
Page::set('BILL_STREET2', $payment->billing_address2);
Page::set('BILL_CITY', $payment->billing_city);
Page::set('BILL_STATE', $payment->billing_state_abbrev);
Page::set('BILL_POSTAL_CODE', $payment->billing_zip);

if ($payment_option = PaymentManager::getPaymentOptionFromFileKey('upay')) {
	$upay_site_id		= $payment_option->getParam('UPAY_SITE_ID');
	$upay_posting_key	= $payment_option->getParam('UPAY_POSTING_KEY');
	$upay_post_link		= $payment_option->getParam('UPAY_POST_LINK');
	
	Page::set('UPAY_SITE_ID', $upay_site_id);
	Page::set('UPAY_POST_LINK', $upay_post_link);
	
	if (empty($upay_site_id) || empty($upay_posting_key) || empty($upay_post_link)) {
		ErrorManager::addError('The UPay payment option is misconfigured.  Your payment has not been processed.  Please contact support.');
	}
	
	Page::set('AMT', number_format($order_struct->total, 2));
	Page::set('VALIDATION_KEY', uPay_create_validation_key( $upay_posting_key, Page::get('EXT_TRANS_ID'), $order_struct->total ));
	/*
	<input type="hidden" name="AMT" value="<?php echo number_format($this->controller->user->cart->getTotalPrice(), 2) ?>" />
	<input type="hidden" name="VALIDATION_KEY" value="<?php echo uPay_create_validation_key($ext_trans_id, $this->controller->user->cart->getTotalPrice()) ?>" />
	*/
} else {
	ErrorManager::addError('The UPay payment option is missing.  Your payment has not been processed.  Please contact support.');
}

/*
<cms:Input type="hidden" id="UPAY_SITE_ID" />
<cms:Input type="hidden" id="EXT_TRANS_ID" />

<cms:Input type="hidden" id="BILL_NAME" />
<cms:Input type="hidden" id="BILL_EMAIL_ADDRESS" />
<cms:Input type="hidden" id="BILL_STREET1" />
<cms:Input type="hidden" id="BILL_STREET2" />
<cms:Input type="hidden" id="BILL_CITY" />
<cms:Input type="hidden" id="BILL_STATE" />
<cms:Input type="hidden" id="BILL_POSTAL_CODE" />

<cms:Input type="hidden" id="AMT" />
<cms:Input type="hidden" id="VALIDATION_KEY" />
*/





#ErrorManager::addError('An unknown error has occurred.  This error will prevent you from properly making a payment.  Please contact support.');

if (ErrorManager::anyDisplayErrors()) {
	$payment_form = &Page::getControlById('payment_form');
	$payment_form->visible(false);
}

?>