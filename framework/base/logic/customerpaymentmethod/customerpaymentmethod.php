<?php

FrameworkManager::loadDAO('customerpaymentmethod');
class CustomerPaymentMethodLogic {
	/**
	 * Returns a CustomerPaymentMethodStruct with the first customer payment method that has not been used in an order
	 */
	public static function getOverwritableCustomerPaymentMethod($customer_id) {
		$customer_payment_method_dao = new CustomerPaymentMethodDAO();
		$customer_payment_methods = $customer_payment_method_dao->getOverwritableCustomerPaymentMethods($customer_id);
		#FrameworkManager::debug('There are ' . $customer_payment_methods->getCount() . ' overwritable payment methods for ' . $customer_id);
		return $customer_payment_methods->getAt(0);
	}
	
	/**
	 * Returns all payment methods associated with a customer
	 */
	public static function getCustomerPaymentMethodsByCustomerId($customer_id) {
		$customer_payment_method_dao = new CustomerPaymentMethodDAO();
		return $customer_payment_method_dao->getCustomerPaymentMethodsByCustomerId($customer_id);
	}
	
	/**
	 * Create a new payment method
	 */	
	public static function createPaymentMethod($customer_id, $payment_struct) {
		/**
		 * Setup payment method structure
		 */
		#FrameworkManager::debug('CustomerPaymentMethodLogic::CustomerPaymentMethodLogic::createPaymentMethod(' . $customer_id . ', {payment_struct})');
		// If an unused, existing customer payment method is
		if (!$cart_payment_method_struct = CustomerPaymentMethodLogic::getOverwritableCustomerPaymentMethod($customer_id)) {
			#FrameworkManager::debug('CustomerPaymentMethodLogic::createPaymentMethod('. $customer_id . ', {payment_struct}) cannot find an overwritable customer payment method.');
			$cart_payment_method_struct = new CustomerPaymentMethodStruct();
		} else {
			#FrameworkManager::debug('CustomerPaymentMethodLogic::createPaymentMethod('. $customer_id . ', {payment_struct}) found an overwritable customer payment method.');
		}

		$cart_payment_method_struct->bank_account_name		= $payment_struct->bank_account_name;
		$cart_payment_method_struct->bank_account_number	= $payment_struct->bank_account_number;
		$cart_payment_method_struct->bank_account_type		= $payment_struct->bank_account_type;
		$cart_payment_method_struct->bank_name			= $payment_struct->bank_name;
		$cart_payment_method_struct->bank_routing_number	= $payment_struct->bank_routing_number;
		$cart_payment_method_struct->billing_address_id		= $payment_struct->billing_address_id;
		$cart_payment_method_struct->check_number		= $payment_struct->check_number;
		$cart_payment_method_struct->credit_card_csc		= $payment_struct->credit_card_csc;
		$cart_payment_method_struct->credit_card_expiration	= $payment_struct->credit_card_expiration;
		$cart_payment_method_struct->credit_card_name		= $payment_struct->credit_card_name;
		$cart_payment_method_struct->credit_card_number		= $payment_struct->credit_card_number;
		$cart_payment_method_struct->credit_card_type		= $payment_struct->credit_card_type;
		$cart_payment_method_struct->customer_id		= $customer_id;
		$cart_payment_method_struct->license_number		= $payment_struct->license_number;
		$cart_payment_method_struct->license_state		= $payment_struct->license_state;
		$cart_payment_method_struct->license_dob		= $payment_struct->license_dob;
		$cart_payment_method_struct->payment_option_id		= $payment_struct->payment_option_id;

		if (empty($cart_payment_method_struct->customer_id)) return false; // Make sure customer_id exists
		if (empty($cart_payment_method_struct->billing_address_id)) return false; // Make sure billing_addrss_id exists
		
		// Lock payment method data
		$cart_payment_method_struct = CustomerPaymentMethodLogic::lockPaymentStruct($cart_payment_method_struct);

		// Data access object
		$method_dao = new CustomerPaymentMethodDAO();
		return $method_dao->save($cart_payment_method_struct);
	}
	
	public static function lockPaymentStruct($payment_struct) {
		// Retrieve encryption key
		$default_enc_key = ConfigurationManager::get('ENCKEY');
		
		// Load logic
		FrameworkManager::loadLogic('encryption');
		/**
		 * Only save secure data if (a) it is not empty, and (b) the 
		 * first two characters are not "xx" - which would indicate that this is 
		 * only a display value being passed back (i.e. xxxxxx1234), as opposed 
		 * to an actual value.   The exception is the credit card CSC value, 
		 * whose value we do not X out.
		 */
		$save_bank_account_number = (!empty($payment_struct->bank_account_number) && substr($payment_struct->bank_account_number, 0, 2) != 'xx');
		$save_bank_account_type = (!empty($payment_struct->bank_account_type) && substr($payment_struct->bank_account_type, 0, 2) != 'xx');
		$save_bank_routing_number = (!empty($payment_struct->bank_routing_number) && substr($payment_struct->bank_routing_number, 0, 2) != 'xx');
		$save_credit_card_csc = (!empty($payment_struct->credit_card_csc));
		$save_credit_card_number = (!empty($payment_struct->credit_card_number) && substr($payment_struct->credit_card_number, 0, 2) != 'xx');
		$save_license_number = (!empty($payment_struct->license_number) && substr($payment_struct->license_number, 0, 2) != 'xx');

		// Save appropriate values encrypted
		if ($save_bank_account_number) {
			$payment_struct->bank_account_number = EncryptionLogic::encryptWithKey('ban' . $payment_struct->customer_id . $default_enc_key, $payment_struct->bank_account_number );
		} else {
			$payment_struct->bank_account_number = null; // NULL ensures that field will not overwrite existing data
		}
		
		if ($save_bank_account_type) {
			$payment_struct->bank_account_type = EncryptionLogic::encryptWithKey('bat' . $payment_struct->customer_id . $default_enc_key, $payment_struct->bank_account_type );
		} else {
			$payment_struct->bank_account_type = null; // NULL ensures that field will not overwrite existing data
		}
		
		if ($save_bank_routing_number) {
			$payment_struct->bank_routing_number = EncryptionLogic::encryptWithKey('brn' . $payment_struct->customer_id . $default_enc_key, $payment_struct->bank_routing_number );
		} else { 
			$payment_struct->bank_routing_number = null; // NULL ensures that field will not overwrite existing data
		}
			
		if ($save_credit_card_csc) {
			$payment_struct->credit_card_csc = EncryptionLogic::encryptWithKey('ccc' . $payment_struct->customer_id . $default_enc_key, $payment_struct->credit_card_csc );
		} else { 
			$payment_struct->credit_card_csc = null; // NULL ensures that field will not overwrite existing data
		}
		
		if ($save_credit_card_number) {
			$payment_struct->credit_card_number = EncryptionLogic::encryptWithKey('ccn' . $payment_struct->customer_id . $default_enc_key, $payment_struct->credit_card_number );
		} else { 
			$payment_struct->credit_card_number = null; // NULL ensures that field will not overwrite existing data
		}
		
		if ($save_license_number) {
			$payment_struct->license_number = EncryptionLogic::encryptWithKey('ln' . $payment_struct->customer_id . $default_enc_key, $payment_struct->license_number );
		} else { 
			$payment_struct->license_number = null; // NULL ensures that field will not overwrite existing data
		}
		return $payment_struct;
	}
	
	public static function unlockPaymentStruct($payment_struct) {
		$default_enc_key = ConfigurationManager::get('ENCKEY');
		$append_enc_key = $payment_struct->customer_id . $default_enc_key;
		if (strlen($payment_struct->bank_account_number) > 0) { $payment_struct->bank_account_number = trim(EncryptionLogic::decryptWithKey('ban' . $append_enc_key, $payment_struct->bank_account_number)); }
		if (strlen($payment_struct->bank_account_type) > 0) { $payment_struct->bank_account_type = trim(EncryptionLogic::decryptWithKey('bat' . $append_enc_key, $payment_struct->bank_account_type)); }
		if (strlen($payment_struct->bank_routing_number) > 0) { $payment_struct->bank_routing_number = trim(EncryptionLogic::decryptWithKey('brn' . $append_enc_key, $payment_struct->bank_routing_number)); }
		if (strlen($payment_struct->credit_card_csc) > 0) { $payment_struct->credit_card_csc = trim(EncryptionLogic::decryptWithKey('ccc' . $append_enc_key, $payment_struct->credit_card_csc)); }
		if (strlen($payment_struct->credit_card_number) > 0) { $payment_struct->credit_card_number = trim(EncryptionLogic::decryptWithKey('ccn' . $append_enc_key, $payment_struct->credit_card_number)); }
		if (strlen($payment_struct->license_number) > 0) { $payment_struct->license_number = trim(EncryptionLogic::decryptWithKey('lnn' . $append_enc_key, $payment_struct->license_number)); }
		return $payment_struct;
	}
	
	public static function unlockAndSummarizePaymentStruct($payment_struct) { return CustomerPaymentMethodLogic::summarizePaymentStruct( CustomerPaymentMethodLogic::unlockPaymentStruct($payment_struct) ); }
	
	public static function summarizePaymentStruct($payment_struct) {
		if (strlen($payment_struct->bank_account_number) > 4) $payment_struct->bank_account_number = str_repeat('x', strlen($payment_struct->bank_account_number) - 4) . substr($payment_struct->bank_account_number, -4);
		if (strlen($payment_struct->bank_account_type) > 0) $payment_struct->bank_account_type = str_repeat('x', strlen($payment_struct->bank_account_type) - 4) . substr($payment_struct->bank_account_type, -4);
		if (strlen($payment_struct->bank_routing_number) > 0) $payment_struct->bank_routing_number = str_repeat('x', strlen($payment_struct->bank_routing_number) - 4) . substr($payment_struct->bank_routing_number, -4);
		if (strlen($payment_struct->credit_card_number) > 0) $payment_struct->credit_card_number = str_repeat('x', strlen($payment_struct->credit_card_number) - 4) . substr($payment_struct->credit_card_number, -4);
		if (strlen($payment_struct->license_number) > 0) $payment_struct->license_number = str_repeat('x', strlen($payment_struct->license_number) - 4) . substr($payment_struct->license_number, -4);
		return $payment_struct;
	}
}

?>