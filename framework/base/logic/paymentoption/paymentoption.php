<?php

FrameworkManager::loadDAO('paymentoption');

class PaymentOptionLogic {
	public static function getPaymentOptions() {
		$payment_option_dao = new PaymentOptionDAO();
		return $payment_option_dao->getPaymentOptions();
	}
	
	public static function getPaymentOptionById($id) {
		$payment_option_dao = new PaymentOptionDAO();
		return $payment_option_dao->load($id);
	}
	
	public static function getPaymentOptionByFileKey($file_key) {
		$payment_option_dao = new PaymentOptionDAO();
		return $payment_option_dao->getPaymentOptionByFileKey($file_key);
	}
	
	public static function save($payment_option_struct) {
		$payment_option_dao = new PaymentOptionDAO();
		return $payment_option_dao->save($payment_option_struct);
	}
}

?>