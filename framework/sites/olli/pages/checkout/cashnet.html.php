<?php

ob_start();
print_r($_GET);
print_r($_POST);
$output = ob_get_contents();
ob_end_clean();

#mail('rjones@corporatewebimage.com', 'OLLI Debug ' . date('Y-m-d H:i:s'), $output);

FrameworkManager::loadLibrary('store');
FrameworkManager::loadLibrary('mail');
FrameworkManager::loadLogic('paymentoption');
FrameworkManager::loadLogic('order');
FrameworkManager::loadLibrary('logwriter');

$logs = new LogWriter(ConfigurationManager::get('FILE_ORDER_LOG'));

$payment_option_struct = PaymentOptionLogic::getPaymentOptionByFileKey('cashnet');
$payment_option = PaymentManager::getPaymentOption($payment_option_struct);

$response_message = strtolower(Page::get('respmessage'));

$index = 1;
$order_id = 0;
$logs->log('Incoming request');
while ($ref_type = Page::get('ref' . $index . 'type1')) {

	$value = Page::get('ref' . $index . 'val1');

	$logs->log($ref_type . ' = ' . $value);;

	if ($ref_type == 'HIR2_ORDER_ID') {
		$order_id = $value;
		break;
	} else if ($ref_type == 'UB_ORDER_ID') {
		$order_id = $value;
		break;
	}

	$index ++;

}

$logs->log('Order: ' . $order_id . '; Response: ' . $response_message);;

$pmt_amt = Page::get('amount1');

if ($response_message == 'success' && $order_id != 0) {

	$logs->log('Order: ' . $order_id . ': Success');

	if ($order = OrderHelper::getFromOrderId($order_id)) {

		$logs->log('Order: ' . $order_id . ': Found');

		$order_struct = $order->getOrderStruct();
		$order_status = OrderLogic::getOrderStatusById($order_struct->order_status_id);
		$order_status_key = $order_status->key;
		if ($order_status_key == 'incomplete' && number_format($order_struct->total, 2) == number_format($pmt_amt, 2) ) {

			$logs->log('Order: ' . $order_id . ': Status Valid, Updating to New');

			$order->changeStatus('new');

			$customer = Membership::getProvider();
			$customer->emptyCart();

			$html_email = OrderHelper::getConfirmationHtmlEmail($order);

			$mail = new MailMessage();
			$mail->setFrom('no-reply@olli.csumb.edu');
			$mail->setReplyTo('no-reply@olli.csumb.edu');
			$mail->setSubject('OLLI Order #' . $order->getId() . ' confirmation');
			$mail->addRecipient($order->getEmail());
			$mail->setHtmlBody($html_email);
			$mail->send();


		} else {

			$logs->log('Order: ' . $order_id . ': Status Invalid? order_status_key = ' . $order_status_key . '; Order Total: ' . number_format($order_struct->total, 2) . ' == ' . number_format($pmt_amt, 2));

		}

	} else {

		$logs->log('Order: ' . $order_id . ': Invalid');
		#die("INVALID ORDER");
	}

} else {
	$logs->log('Not Found');
	$logs->log('GET count: ' . count($_GET));
	foreach($_GET as $key=>$val) $logs->log('  -' . $key . ' = ' . $val);
	$logs->log('POST count: ' . count($_POST));
	foreach($_POST as $key=>$val) $logs->log('  -' . $key . ' = ' . $val);
}

Page::redirect('/checkout/ollithankyou.html');
