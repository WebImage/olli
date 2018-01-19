<?php

// CustomerCartPayment
FrameworkManager::loadDAO('customercartpayment');

// CustomerPaymentMethod
FrameworkManager::loadLogic('customerpaymentmethod');
FrameworkManager::loadStruct('customerpaymentmethod');
		
class CustomerCartPaymentLogic {
	
	public static function save($customer_cart_payment_struct) {
		$customer_cart_payment_dao = new CustomerCartPaymentDAO();
		return $customer_cart_payment_dao->save($customer_cart_payment_struct);
	}
	
	public static function getCartPaymentById($id) {
		$customer_cart_payment_dao = new CustomerCartPaymentDAO();
		return $customer_cart_payment_dao->load($id);
	}
	
	public static function createSinglePaymentExecution($customer_id, $payment_struct, $charge) {
		FrameworkManager::debug('CustomerCartPaymentLogic::createSinglePaymentExecution(' . $customer_id . ', {payment_struct}, ' . $charge . ')');

		// CustomerCartPaymentDAO
		$customer_cart_payment_dao				= new CustomerCartPaymentDAO();
		$customer_cart_payment_dao->deleteByCustomerId($customer_id);
		
		if ($customer_payment_method_struct = CustomerPaymentMethodLogic::createPaymentMethod($customer_id, $payment_struct)) {
			
			// CustomerCartPaymentStruct
			$payment_struct					= new CustomerCartPaymentStruct();
			$payment_struct->charge				= $charge;
			$payment_struct->customer_id			= $customer_id;
			$payment_struct->customer_payment_method_id	= $customer_payment_method_struct->id;
			$payment_struct->id				= null;

$struct_vars = get_object_vars($payment_struct);
FrameworkManager::debug('Dumping variables:');
foreach(array('charge', 'customer_id', 'customer_payment_method_id', 'id') as $struct_var) {
	FrameworkManager::debug('$payment_struct->' . $struct_var . ' = ' . $payment_struct->$struct_var);
}
			return CustomerCartPaymentLogic::save($payment_struct);
			
		} else return false;
		
		return false;
	}
	
	public static function getCartPaymentsByCustomerId($customer_id) {
		FrameworkManager::loadLogic('encryption');
		
		// Return payments holder
		$payments = new ResultSet();
		
		// Retrieve payments
		$customer_cart_payment_dao = new CustomerCartPaymentDAO();
		$customer_cart_payment_dao->setCacheResults(false); // Do not cache results
		$cart_payments = $customer_cart_payment_dao->getCartPaymentsByCustomerId($customer_id);
		return $cart_payments;
	}
	
	public static function getUnusedCartPaymentsByCustomerId($customer_id) {
		FrameworkManager::loadLogic('encryption');
		
		// Return payments holder
		$payments = new ResultSet();
		
		// Retrieve payments
		$customer_cart_payment_dao = new CustomerCartPaymentDAO();
		$customer_cart_payment_dao->setCacheResults(false); // Do not cache results
		$cart_payments = $customer_cart_payment_dao->getUnusedCartPaymentsByCustomerId($customer_id);
		return $cart_payments;
	}
}

?>