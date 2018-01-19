<?php

FrameworkManager::loadDAO('paymentoptionparameter');

class PaymentOptionParameterLogic {

	public static function getPaymentOptionParameterById($id) {
		$parameter_dao = new PaymentOptionParameterDAO();
		return $parameter_dao->load($id);
	}
	
	public static function getAllPaymentOptionParameters() {
		$parameter_dao = new PaymentOptionParameterDAO();
		return $parameter_dao->loadAll();
	}
	
	public static function save($parameter_struct) {
		$parameter_dao = new PaymentOptionParameterDAO();
		return $parameter_dao->save($parameter_struct);
	}
	
	public static function delete($param_id) {
		$parameter_dao = new PaymentOptionParameterDAO();
		return $parameter_dao->delete($param_id);
	}
	
	public static function getParametersByPaymentOptionId($payment_option_id) {
		$parameter_dao = new PaymentOptionParameterDAO();
		return $parameter_dao->getParametersByPaymentOptionId($payment_option_id);
	}
	
}
?>