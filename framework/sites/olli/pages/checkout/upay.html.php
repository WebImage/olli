<?php
FrameworkManager::loadLibrary('store');
FrameworkManager::loadLogic('paymentoption');
FrameworkManager::loadLogic('order');

$payment_option_struct = PaymentOptionLogic::getPaymentOptionByFileKey('upay');
$payment_option = PaymentManager::getPaymentOption($payment_option_struct);

define('UPAY_POSTING_KEY', $payment_option->getParam('UPAY_POSTING_KEY') );
define('UPAY_SITE_ID', $payment_option->getParam('UPAY_SITE_ID') );

ob_start();
print_r($_GET);
print_r($_POST);
$contents = ob_get_contents();
ob_end_clean();
mail('rjones@corporatewebimage.com','OLLI FORM FIELDS', $contents);

$log_file = ConfigurationManager::get('DIR_FS_TMP') . 'orderdump.txt';
file_put_contents( $log_file, "DATE: " . date("Y-m-d H:i:s") . "\r\n" . $contents . "\r\n-------------------------------------------------------------\r\n");

$posting_key		= Page::get('posting_key');
$tpg_trans_id		= Page::get('tpg_trans_id');
$pmt_status		= Page::get('pmt_status');
$pmt_amt		= Page::get('pmt_amt');
$pmt_date		= Page::get('pmt_date');
$name_on_acct		= Page::get('name_on_acct');
$acct_addr		= Page::get('acct_addr');
$acct_city		= Page::get('acct_city');
$acct_state		= Page::get('acct_state');
$acct_zip		= Page::get('acct_zip');
$card_type		= Page::get('card_type');
$EXT_TRANS_ID		= Page::get('EXT_TRANS_ID');
$UPAY_SITE_ID		= Page::get('UPAY_SITE_ID');
$sys_tracking_id	= Page::get('sys_tracking_id');

/* Testing Values 
$posting_key		= UPAY_POSTING_KEY;
$tpg_trans_id		= '2050504000001';
$pmt_status		= 'success';
$pmt_amt		= 110.00;
$pmt_date		= '08/12/2007';
$name_on_acct		= 'Robert A Jones II';
$acct_addr		= '1610 Quiet Trail Dr';
$acct_city		= 'Chula Vista';
$acct_state		= 'CA';
$acct_zip		= '91915';
$card_type		= 'Visa';
$EXT_TRANS_ID		= 11;
$UPAY_SITE_ID		= UPAY_SITE_ID;
$sys_tracking_id	= 1234;
*/

#OrderHelper::getFromOrderId($

if ($pmt_status == 'success' && $posting_key == UPAY_POSTING_KEY && $UPAY_SITE_ID == UPAY_SITE_ID) {
	if ($order = OrderHelper::getFromOrderId($EXT_TRANS_ID)) {

		$order_struct = $order->getOrderStruct();
		$order_status = OrderLogic::getOrderStatusById($order_struct->order_status_id);
		$order_status_key = $order_status->key;

		if ($order_status_key == 'incomplete' && number_format($order_struct->total, 2) == number_format($pmt_amt, 2) ) {

			$order->changeStatus('new');
		}
			
		/*
		$system_order = $this->Order->read('*', $EXT_TRANS_ID);
		
		// Cross check order ID (EXT_TRANS_ID) being passed with the order total
		if ($system_order['Order']['status'] == 'P' && number_format($system_order['Order']['total'],2) == number_format($pmt_amt,2)) {
			$this->finalizeOrder($system_order);
		} else {
			if (isset($fields) && is_array($fields)) {
				ob_start();
				print_r($this);
				print_r($fields);
				$contents = ob_get_contents();
				ob_end_clean();
				mail('rjones@corporatewebimage.com','OLLI upay_controller invalid transactions data', $contents);				
			}
			die("INVALID ORDER DATA");
		}
		*/
	} else {
		die("INVALID ORDER");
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
}
		
?>