<?php

ob_start();
print_r($_GET);
print_r($_POST);
$output = ob_get_contents();
ob_end_clean();

$debug = '';

#mail('rjones@corporatewebimage.com', 'OLLI Debug ' . date('Y-m-d H:i:s'), $output);

FrameworkManager::loadLibrary('store');
FrameworkManager::loadLibrary('mail');
FrameworkManager::loadLogic('paymentoption');
FrameworkManager::loadLogic('order');

$payment_option_struct = PaymentOptionLogic::getPaymentOptionByFileKey('cashnet');
$payment_option = PaymentManager::getPaymentOption($payment_option_struct);

$response_message = strtolower(Page::get('respmessage'));

$index = 1;
$order_id = 0;

while ($ref_type = Page::get('ref' . $index . 'type1')) {
	
	$value = Page::get('ref' . $index . 'val1');
	
	$debug .= $ref_type . ' = ' . $value . "\n";
		
	if ($ref_type == 'HIR2_ORDER_ID') {

		$debug .= "FOUND\n";
		
		$order_id = $value;
		break;
		

	} else if ($ref_type == 'UB_ORDER_ID') {
		
		$debug .= "FOUND\n";
		
		$order_id = $value;
		break;
		
	}
	
	$index ++;
	
}

$debug .= 'Response: ' . $response_message . "\n";

$pmt_amt = Page::get('amount1');

if ($response_message == 'success' && $order_id != 0) {
	
	$debug .= "Success\n";
	
	if ($order = OrderHelper::getFromOrderId($order_id)) {

		$debug .= "Order Found\n";
		
		$order_struct = $order->getOrderStruct();
		$order_status = OrderLogic::getOrderStatusById($order_struct->order_status_id);
		$order_status_key = $order_status->key;
		if ($order_status_key == 'incomplete' && number_format($order_struct->total, 2) == number_format($pmt_amt, 2) ) {
			
			$debug .= "Status Valid, Updating to New\n";
			
			$order->changeStatus('new');
			
			$customer = Membership::getProvider();
			$customer->emptyCart();

			$html_email = OrderHelper::getConfirmationHtmlEmail($order);

			$mail = new MailMessage();
			$mail->setFrom('no-reply@olli.csumb.edu');
			$mail->setSubject('OLLI Order #' . $order->getId() . ' confirmation');
			$mail->addRecipient($order->getEmail());
			$mail->setHtmlBody($html_email);
			$mail->send();


		} else {
			
			$debug .= 'Status Invalid? order_status_key = ' . $order_status_key . '; Order Total: ' . number_format($order_struct->total, 2) . ' == ' . number_format($pmt_amt, 2) . "\n";
			
		}
			
	} else {
		
		$debug .= "Invalid Order\n";
		#die("INVALID ORDER");
	}
	
} else {
	/*
	if (isset($fields) && is_array($fields)) {
		ob_start();
		print_r($this);
		$contents = ob_get_contents();
		ob_end_clean();
		mail('rjones@corporatewebimage.com','OLLI upay_controller invalid transactions data', $contents);				
	}
	die("INVALID STATUS AND TRANSACTION KEYS");
	*/
	$debug .= "Not Found\n";
}

$log_file = ConfigurationManager::get('DIR_FS_TMP') . 'orderdump.log';
#$fp = fopen($log_file, 'a+');
#fwrite($fp, "DATE: " . date("Y-m-d H:i:s") . "\r\n" . $debug . "\r\n-------------------------------------------------------------\r\n");
#fclose($fp);
#mail('rjones@corporatewebimage.com', 'OLLI Order Debug', $debug);

Page::redirect('/checkout/ollithankyou.html');
