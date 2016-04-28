<?php
/**
 * Data structure for CustomerCartPayments 
 * 
 * @author Robert Jones II <support@corporatewebimage.com>
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (10/01/2007), Athena_v1.0
 */
class CustomerCartPaymentStruct {
	// Core
	var $charge, $created, $created_by, $customer_id, $customer_payment_method_id, $id, $order_payment_id, $processed, $updated, $updated_by;

	// Optional
	var $order_payment_charge, $order_payment_status; // OrderPayment
	var $bank_account_name, $bank_account_number, $bank_account_type, $bank_name, $bank_routing_number, $billing_address_id, $check_number, $credit_card_csc, $credit_card_expiration, $credit_card_name, $credit_card_number, $credit_card_type, $customer_discount, $license_number, $license_state, $license_dob, $payment_option_id; // PaymentMethod
	var $billing_address1, $billing_address2, $billing_city, $billing_company, $billing_country_id, $billing_fax, $billing_phone1, $billing_state_province_id, $billing_zip, $billing_name; // CustomerAddress
	var $billing_country_iso_code_2, $billing_country_iso_code_3, $billing_country_name; // Countries
	var $billing_state_abbrev, $billing_state_name; // StateProvinces
}

?>