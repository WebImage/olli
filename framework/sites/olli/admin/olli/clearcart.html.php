<?php
ini_set('display_errors', '1');
error_reporting(E_ALL);

#$log_file = ConfigurationManager::get('DIR_FS_TMP') . 'orderdump.txt';
#file_put_contents( $log_file, "Test\r\n");
#mail('rjones@corporatewebimage.com', 'Test from olli', 'no message');

#die("END");

if (Page::get('action') == 'loginas') {
	$membership_id = Page::get('membershipid');
	
	if (!empty($membership_id)) {
		
		$membership = Membership::getProvider();
		$membership->loginAs($membership_id);
		
		Page::redirect('/members/cart/');
		
	} else die('NEED MEMBERSHIPID');
	
} else if (Page::get('action') == 'closeorder') {
	$order_id = Page::get('orderid');
	
	if (!empty($order_id)) {
		FrameworkManager::loadLibrary('store');
		
		$order = OrderHelper::getFromOrderId($order_id);
		
		if (Page::get('confirm') == '1') {
			$order->changeStatus('new');
			Page::redirect('clearcart.html?action=closeorder&orderid=' . $order_id);
		} else {
			echo '<a href="clearcart.html?action=closeorder&orderid=' . $order_id . '&confirm=1">Close Order</a>';
		}
		echo '<pre>';
		
		print_r($order);
		
	} else die("NEED ORDERID");
	exit;
}
exit;
if (Page::get('confirmdelete') == 1) {
	FrameworkManager::loadLogic('ollicart');
	OlliCartLogic::clearCart();
	echo 'mysql error: ' . mysql_error();exit;
} else {
	die("ADD confirmdelete=1 TO URL");
}

?>