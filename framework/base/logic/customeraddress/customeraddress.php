<?php

FrameworkManager::loadDAO('customeraddress');

class CustomerAddressLogic {

	public static function getCustomerAddressById($id) {
		$address_dao = new CustomerAddressDAO();
		return $address_dao->getById($id);
	}
	
	public static function getCustomerAddressesByCustomerId($customer_id) {
		$address_dao = new CustomerAddressDAO();
		return $address_dao->getCustomerAddressesByCustomerId($customer_id);
	}

	public static function save($customer_address_struct) {
		$address_dao = new CustomerAddressDAO();
		
		// Prevent users from saving an address record that they do not currently own
		if (!empty($customer_address_struct->id)) {
			if ($check_address = CustomerAddressLogic::getCustomerAddressById($customer_address_struct->id)) {
				if ($customer_address_struct->customer_id != $check_address->customer_id) { // More than likely this would be a hacking attempt, submitted via a form
					return false;
				}
			} else { // Not sure why this would ever happen
				return false;
			}
		}
		
		// Prevent an address from being updated if it has already been used in an order
		
		
		return $address_dao->save($customer_address_struct);
	}
	
}

?>