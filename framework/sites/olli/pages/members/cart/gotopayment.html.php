<?php
FrameworkManager::loadLibrary('store');
FrameworkManager::loadLibrary('logwriter');

$logs = new LogWriter(ConfigurationManager::get('FILE_ORDER_LOG'));
$order_id = Membership::getParameter('CHECKOUT_ORDER_ID');

#Page::set('EXT_TRANS_ID', $order_id);

$order = OrderHelper::getFromOrderId($order_id);
$order_struct = $order->getOrderStruct();
$payments = $order->getPayments();
$payment = $payments[0];

$logs->log('User ' . $order_struct->customer_id . ' is ready to purchase order ' . $order_id);

if ($payment_option = PaymentManager::getPaymentOptionFromFileKey('cashnet')) {
	
	$cashnet_fields = array();
	
	// Item code - links to OLLI product code
	$cashnet_fields[] = array('itemcode1',	ConfigurationManager::get('CASHNET_ITEM_CODE'));
	
	// Description for checkout item
	$cashnet_fields[] = array('desc1', 		'Store Payment');
	
	// Amount
	$cashnet_fields[] = array('amount1', 		number_format($order_struct->total, 2));
	#$cashnet_fields[] = array('amount1', 		number_format(1, 2));

	// Quantity
	$cashnet_fields[] = array('qty1',		'1');

	$reference_fields = array();
	$reference_fields[] = array('NAME_G',		$payment->billing_name);
	$reference_fields[] = array('ADDR_G',		$payment->billing_address1);
	$reference_fields[] = array('CITY_G',		$payment->billing_city);
	$reference_fields[] = array('ZIP_G',		$payment->billing_zip);
	$reference_fields[] = array('STATE_G',		$payment->billing_state_abbrev);
	$reference_fields[] = array('EMAIL_G',		$order_struct->email);
	
	$reference_fields[] = array('HIR2_ORDER_ID',	$order_id);
	$reference_fields[] = array('HIR2_CART_ID',	'OLLI');
	
	#$reference_fields[] = array('UB_ORDER_ID',	$order_id);
	#$reference_fields[] = array('UB_CART_ID',	'OLLI');
	
	for ($i=0; $i < count($reference_fields); $i++) {
		
		$ref_field_type = sprintf('ref%dtype1', $i+1);
		$ref_field_value = sprintf('ref%dval1', $i+1);
		
		$cashnet_fields[] = array($ref_field_type, $reference_fields[$i][0]);
		$cashnet_fields[] = array($ref_field_value, $reference_fields[$i][1]);
		
	}
	
	// Get page control and set it's value to the html for the required hidden fields
	if ($ctl_cashnet_fields = Page::getControlById('cashnet_fields')) {
		
		$fields_html = '';
		
		foreach($cashnet_fields as $cashnet_field) {
			
			$name = $cashnet_field[0];
			$value = $cashnet_field[1];
			
			$fields_html .= sprintf('<input type="hidden" name="%s" value="%s" />', $name, $value);
		}
		
		$ctl_cashnet_fields->setText($fields_html);
		
	}
	
} else {
	
	ErrorManager::addError('The CashNet payment option is missing.  Your payment has not been processed.  Please contact support.');
	
}

if (ErrorManager::anyDisplayErrors()) {
	$payment_form = &Page::getControlById('payment_form');
	$payment_form->visible(false);
}

?>
