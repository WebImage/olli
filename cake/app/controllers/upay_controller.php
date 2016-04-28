<?php

class UpayController extends AppController {
	var $name = 'Upay';
	var $uses = array('Order', 'Lineitem');
	var $components = array();
	var $autoRender = false;
	function index() {}
	/**
	 * Upay Responses will be posted here.
	 */
	function receipt() {
		$fields = $this->params['form'];
ob_start();
print_r($_GET);
print_r($_POST);
$contents = ob_get_contents();
ob_end_clean();
mail('rjones@corporatewebimage.com','OLLI FORM FIELDS', $contents);
		$posting_key		= $fields['posting_key'];
		$tpg_trans_id		= $fields['tpg_trans_id'];
		$pmt_status		= $fields['pmt_status'];
		$pmt_amt		= $fields['pmt_amt'];
		$pmt_date		= $fields['pmt_date'];
		$name_on_acct		= $fields['name_on_acct'];
		$acct_addr		= $fields['acct_addr'];
		$acct_city		= $fields['acct_city'];
		$acct_state		= $fields['acct_state'];
		$acct_zip		= $fields['acct_zip'];
		$card_type		= $fields['card_type'];
		$EXT_TRANS_ID		= $fields['EXT_TRANS_ID'];
		$UPAY_SITE_ID		= $fields['UPAY_SITE_ID'];
		$sys_tracking_id	= $fields['sys_tracking_id'];
		
		ob_start();
		print_r($fields);
		print_r($this);
		$contents = ob_get_contents();
		ob_end_clean();
		mail('rjones@corporatewebimage.com','OLLI upay_controller receipt() transaction', $contents);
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
		
		if ($pmt_status == 'success' && $posting_key == UPAY_POSTING_KEY && $UPAY_SITE_ID == UPAY_SITE_ID) {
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
		} else {
			if (isset($fields) && is_array($fields)) {
				ob_start();
				print_r($this);
				$contents = ob_get_contents();
				ob_end_clean();
				mail('rjones@corporatewebimage.com','OLLI upay_controller invalid transactions data', $contents);				
			}
			die("INVALID STATUS AND TRANSACTION KEYS");
		}
		
		
		
		exit;
		/*
			Should accept:
			
			posting_key=[key-goes-here])
			tpg_trans_id	Reference number assigned by Payment Gateway
			pmt_status	success
			pmt_amt		1234.56
			pmt_date	05/04/2005
			name_on_acct	joe player (name on credit card account)
			acct_addr	card address
			acct_city	card city
			acct_state	card state
			acct_zip	card zip
			card type	Type of credit card
			EXT_TRANS_ID	Unique ID passed back associated with order_id
			UPAY_SITE_ID	unique ID
			sys_tracking_id	Internal marketplace identifier  that is also displayed to the customer on the uPay receipt page
			
		*/
		$this->autoRender = false;
		ob_start();
		//phpinfo();
		echo 'POSTING';
		print_r($this->params);
		
		$contents = ob_get_contents();
		ob_end_clean();
		mail('rjones@corporatewebimage.com', 'UPAY Response', $contents);
	}
	function paypal() {
		/**
		 * Can do post back to: https://www.paypal.com/cgi-bin/webscr
		 * POST: cmd=_notify-validate
		 * send back exact fields as sent
		 * Response: VERIFIED or INVALID
		 *
		 * VALID ORDER:
		 * payment_status = 'Completed'
		 * txn_id (check against 
		 * receiver_email - must be same as the email address registered in PayPal account
		 * mc_gross (price) AND mc_currency (currency) must match values original specified
		 */
		
		// assign posted variables to local variables
		$item_name 		= cwi_get_param($this->params['form'], 'item_name');
		$item_number 		= cwi_get_param($this->params['form'], 'item_number');
		$pmt_status 		= cwi_get_param($this->params['form'], 'payment_status');
		$pmt_amt	 	= cwi_get_param($this->params['form'], 'mc_gross');
		$payment_currency 	= cwi_get_param($this->params['form'], 'mc_currency');
		$txn_id 		= cwi_get_param($this->params['form'], 'txn_id');
		$receiver_email 	= cwi_get_param($this->params['form'], 'receiver_email');
		$payer_email 		= cwi_get_param($this->params['form'], 'payer_email');
		$EXT_TRANS_ID		= cwi_get_param($this->params['form'], 'invoice');
		
		ob_start();
		print_r($this);
		$contents = ob_get_contents();
		ob_end_clean();
		mail('rjones@corporatewebimage.com','PayPal', $contents);
		
		if ($pmt_status == 'Completed') {
			$system_order = $this->Order->read('*', $EXT_TRANS_ID);
			
			// Cross check order ID (EXT_TRANS_ID) being passed with the order total
			//if ($system_order['Order']['status'] == 'P' && number_format($system_order['Order']['total'],2) == number_format($pmt_amt,2)) {
			if (number_format($system_order['Order']['total'],2) == number_format($pmt_amt,2)) {
				$this->finalizeOrder($system_order);
			} else {
				ob_start();
				print_r($system_order);
				$contents = ob_get_contents();
				ob_end_clean();
				mail('rjones@corporatewebimage.com','PayPal Failed Dollar Check', $contents);
			}
		} else {
			ob_start();
			print_r($system_order);
			$contents = ob_get_contents();
			ob_end_clean();
			mail('rjones@corporatewebimage.com','PayPal - Failed Status', $contents);
		}
		$this->autoRender = false;
		echo 'PAYPAL';
	}

	function finalizeOrder($system_order) {
		if (is_object($system_order)) { // system_order = order object
			// Okay
			mail('rjones@corporatewebimage.com','PayPal finalizeOrder is_object', '');
		} else if (is_numeric($system_order)) { // system_order = order_id
			$system_order_id = $system_order;
			$system_order = $this->Order->read('*', $system_order);
			mail('rjones@corporatewebimage.com','PayPal finalizeOrder is_numeric('.$system_order_id.')', '');
		} else if (is_array($system_order)) {
			// Okay
			mail('rjones@corporatewebimage.com','PayPal finalizeOrder is_array', '');
		} else {
			ob_start();
			print_r($system_order);
			$contents = ob_get_contents();
			ob_end_clean();
			mail('rjones@corporatewebimage.com','PayPal finalizeOrder else return false', $contents);
			return false;
		}
		
		if ($system_order['Order']['status'] == 'P') {
			$system_order['Order']['status'] = 'C';
			$this->Order->save($system_order);
			
			$system_order_lineitems = $this->Lineitem->findAllByTransaction($system_order['Order']['id']);

			foreach($system_order_lineitems as $li) {
				$post_purchase_file = $li['ProductType']['post_purchase_file'];
				$fs_post_purchase_file = CONTROLLERS . 'orderprocess/' . $post_purchase_file .'.php';
				
				if (file_exists($fs_post_purchase_file)) {
					include_once($fs_post_purchase_file);
					if (function_exists($post_purchase_file)) {
						call_user_func($post_purchase_file, $system_order, $system_order_lineitems, $li);
					} else {
						#$errmsg = 'Could not call function: '. $post_purchase_file;
					}
				} else {
					//echo 'Could not open: ' . $fs_post_purchase_file . '<br />';
				}
			}
			return true;
		} else return false;
	}
}

?>