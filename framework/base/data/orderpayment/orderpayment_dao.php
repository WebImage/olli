<?php
/**
 * DataAccessObject for OrderPayments
 * 
 * @author Robert Jones II <support@corporatewebimage.com>
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (10/01/2007), Athena_v1.0
 */
FrameworkManager::loadStruct('store');
class OrderPaymentDAO extends DataAccessObject {
	var $modelName = 'PaymentStruct';
	var $updateFields = array('authorization_code', 'charge', 'created', 'created_by', 'customer_payment_method_id', 'order_id', 'status', 'updated', 'updated_by');
	
	function OrderPaymentDAO() {
		$this->tableName = DatabaseManager::getTable('order_payments');
	}
	
	function getOrderPaymentsByOrderId($order_id) {
		$sql_command = "
			SELECT 
				payments.authorization_code, payments.charge, payments.customer_payment_method_id, payments.id, payments.status,
				methods.bank_account_name, methods.bank_account_number, methods.bank_account_type, methods.bank_name, methods.bank_routing_number, methods.billing_address_id, methods.check_number, methods.credit_card_csc, methods.credit_card_expiration, methods.credit_card_name, methods.credit_card_number, methods.credit_card_type, methods.customer_discount, methods.license_number, methods.license_state, methods.license_dob, methods.payment_option_id, 
				addresses.address1 as billing_address1, addresses.address2 as billing_address2, addresses.city as billing_city, addresses.company as billing_company, addresses.country_id as billing_country_id, addresses.fax as billing_fax, addresses.phone1 as billing_phone1, addresses.state_province_id as billing_state_province_id, addresses.zip as billing_zip, addresses.name as billing_name,
				countries.iso_code_2 as billing_country_iso_code_2, countries.iso_code_3 AS billing_country_iso_code_3, countries.name as billing_country_name,
				states.abbrev as billing_state_abbrev, states.name AS billing_state_name,
				order_payments.charge AS order_payment_charge, order_payments.status AS order_payment_status
			FROM " . $this->tableName . " payments
				LEFT JOIN " . DatabaseManager::getTable('customer_payment_methods') . " methods ON methods.id = payments.customer_payment_method_id
				LEFT JOIN " . DatabaseManager::getTable('customer_addresses') . " addresses ON addresses.id = methods.billing_address_id
				LEFT JOIN " . DatabaseManager::getTable('countries') . " countries ON countries.id = addresses.country_id
				LEFT JOIN " . DatabaseManager::getTable('state_provinces') . " states ON states.id = addresses.state_province_id
				LEFT JOIN " . DatabaseManager::getTable('order_payments') . " order_payments ON order_payments.id = payments.id
			WHERE
				payments.order_id = '" . $order_id. "'";
		return $this->selectQuery($sql_command, $this->modelName);
	}
}

?>