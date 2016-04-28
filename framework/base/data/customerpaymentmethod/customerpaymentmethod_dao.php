<?php
/**
 * DataAccessObject for CustomerPaymentMethods
 * 
 * @author Robert Jones II <support@corporatewebimage.com>
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (10/01/2007), Athena_v1.0
 */

// Load required data structures
FrameworkManager::loadStruct('customerpaymentmethod');

class CustomerPaymentMethodDAO extends DataAccessObject {
	var $modelName = 'CustomerPaymentMethodStruct';
	var $updateFields = array('bank_account_name', 'bank_account_number', 'bank_account_type', 'bank_name', 'bank_routing_number', 'billing_address_id', 'check_number', 'created', 'created_by', 'credit_card_csc', 'credit_card_expiration', 'credit_card_name', 'credit_card_number', 'credit_card_type', 'customer_discount', 'customer_id', 'license_number', 'license_state', 'license_dob', 'payment_option_id', 'updated', 'updated_by');
	
	function CustomerPaymentMethodDAO() {
		$this->tableName = DatabaseManager::getTable('customer_payment_methods');
	}
	
	function getOverwritableCustomerPaymentMethods($customer_id) {
		$sql_select = "
			SELECT customer_payment_methods.*
			FROM " . $this->tableName . " customer_payment_methods
				LEFT JOIN " . DatabaseManager::getTable('order_payments') . " order_payments ON order_payments.customer_payment_method_id = customer_payment_methods.id
			WHERE 
				customer_payment_methods.customer_id = '" . $this->safeString($customer_id) . "' AND 
				order_payments.id IS NULL";
		return $this->selectQuery($sql_select, $this->modelName);		
	}
	
	function getCustomerPaymentMethodsByCustomerId($customer_id) {
		$sql_select = "
			SELECT customer_payment_methods.*
			FROM " . $this->tableName . " customer_payment_methods
				LEFT JOIN " . DatabaseManager::getTable('order_payments') . " order_payments ON order_payments.customer_payment_method_id = customer_payment_methods.id
			WHERE 
				customer_payment_methods.customer_id = '" . $this->safeString($customer_id) . "'";
		return $this->selectQuery($sql_select, $this->modelName);		
	}
}

?>