<?php

FrameworkManager::loadDAO('paymentoptionparameter');

class PaymentOptionParameterLogic {

	function getPaymentOptionParameterById($id) {
		$parameter_dao = new PaymentOptionParameterDAO();
		return $parameter_dao->load($id);
	}
	
	function getAllPaymentOptionParameters() {
		$parameter_dao = new PaymentOptionParameterDAO();
		return $parameter_dao->loadAll();
	}
	
	function save($parameter_struct) {
		$parameter_dao = new PaymentOptionParameterDAO();
		return $parameter_dao->save($parameter_struct);
	}
	
	function delete($param_id) {
		$parameter_dao = new PaymentOptionParameterDAO();
		return $parameter_dao->delete($param_id);
	}
	
	function getParametersByPaymentOptionId($payment_option_id) {
		$parameter_dao = new PaymentOptionParameterDAO();
		return $parameter_dao->getParametersByPaymentOptionId($payment_option_id);
	}
	
}
?>