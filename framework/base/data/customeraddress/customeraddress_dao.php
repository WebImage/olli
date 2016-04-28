<?php
/**
 * DataAccessObject for CustomerAddress
 * 
 * @author Robert Jones II <support@corporatewebimage.com>
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (10/01/2007), Athena_v1.0
 */

// Load required data structures
FrameworkManager::loadStruct('store');

class CustomerAddressDAO extends DataAccessObject {
	var $modelName = 'CustomerAddressStruct';
	var $updateFields = array('address1', 'address2', 'city', 'company', 'country_id', 'created', 'created_by', 'customer_id', 'fax', 'name', 'phone1', 'state_province_id', 'zip', 'updated', 'updated_by');

	function CustomerAddressDAO() {
		$this->tableName = DatabaseManager::getTable('customer_addresses');
	}
	
	function getById($customer_address_id) {
		$sql_select = "
			SELECT 
				customer_addresses.*,
				states.abbrev AS state_province_abbrev, states.name AS state_province_name,
				countries.iso_code_2 AS country_iso_code_2, countries.iso_code_3 AS country_iso_code_3, countries.name AS country_name
			FROM " . $this->tableName . " customer_addresses
				LEFT JOIN " . DatabaseManager::getTable('state_provinces') . " states ON states.id = customer_addresses.state_province_id
				LEFT JOIN " . DatabaseManager::getTable('countries') . " countries ON countries.id = customer_addresses.country_id
			WHERE customer_addresses.id = '" . $customer_address_id . "'";
		$query = $this->selectQuery($sql_select);
		return $query->getAt(0);
	}
	
	function getCustomerAddressesByCustomerId($customer_id) {
		$sql_select = "
			SELECT 
				customer_addresses.*,
				states.abbrev AS state_province_abbrev, states.name AS state_province_name,
				countries.iso_code_2 AS country_iso_code_2, countries.iso_code_3 AS country_iso_code_3, countries.name AS country_name
			FROM " . $this->tableName . " customer_addresses
				LEFT JOIN " . DatabaseManager::getTable('state_provinces') . " states ON states.id = customer_addresses.state_province_id
				LEFT JOIN " . DatabaseManager::getTable('countries') . " countries ON countries.id = customer_addresses.country_id
			WHERE customer_addresses.customer_id = '" . $customer_id . "'";
		return $this->selectQuery($sql_select, $this->modelName);
	}
	
}

?>