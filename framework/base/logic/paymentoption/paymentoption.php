<?php

FrameworkManager::loadDAO('paymentoption');

class PaymentOptionLogic {
	function getPaymentOptions() {
		$payment_option_dao = new PaymentOptionDAO();
		return $payment_option_dao->getPaymentOptions();
	}
	
	function getPaymentOptionById($id) {
		$payment_option_dao = new PaymentOptionDAO();
		return $payment_option_dao->load($id);
	}
	
	function getPaymentOptionByFileKey($file_key) {
		$payment_option_dao = new PaymentOptionDAO();
		return $payment_option_dao->getPaymentOptionByFileKey($file_key);
	}
	
	function save($payment_option_struct) {
		$payment_option_dao = new PaymentOptionDAO();
		return $payment_option_dao->save($payment_option_struct);
	}
}

?>