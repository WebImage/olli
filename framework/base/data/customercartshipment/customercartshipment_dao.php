<?php
/**
 * DataAccessObject for CustomerCartShipments
 * 
 * @author Robert Jones II <support@corporatewebimage.com>
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (10/01/2007), Athena_v1.0
 */

// Load required data structures
FrameworkManager::loadStruct('customercartshipment');

class CustomerCartShipmentDAO extends DataAccessObject {
	var $modelName = 'CustomerCartShipmentStruct';
	var $updateFields = array('created', 'created_by', 'customer_id', 'shipping_address_id', 'shipping_method_id', 'updated', 'updated_by');
	
	function CustomerCartShipmentDAO() {
		$this->tableName = DatabaseManager::getTable('customer_cart_shipments');
	}
	
	function getShipmentsByCustomerId($customer_id) {
		$sql_select = "
			SELECT shipments.*,
				shipping_methods.name as shipping_method_name,
				customer_addresses.address1 AS shipment_address1, customer_addresses.address2 AS shipment_address2, customer_addresses.city AS shipment_city, customer_addresses.company AS shipment_company, customer_addresses.country_id AS shipment_country_id, customer_addresses.customer_id AS shipment_customer_id, customer_addresses.fax AS shipment_fax, customer_addresses.name AS shipment_name, customer_addresses.phone1 AS shipment_phone1, customer_addresses.state_province_id AS shipment_state_province_id, customer_addresses.zip AS shipment_zip,
				countries.iso_code_2 AS shipment_country_iso_code_2, countries.iso_code_3 AS shipment_country_iso_code_3, countries.name AS shipment_country_name,
				states.abbrev AS shipment_state_province_abbrev, states.name AS shipment_state_province_name
			FROM " . $this->tableName . " shipments
				LEFT JOIN " . DatabaseManager::getTable('shipping_methods') . " shipping_methods ON shipping_methods.id = shipments.shipping_method_id
				LEFT JOIN " . DatabaseManager::getTable('customer_addresses') . " customer_addresses ON customer_addresses.id = shipments.shipping_address_id
				LEFT JOIN " . DatabaseManager::getTable('countries') . " countries ON countries.id = customer_addresses.country_id
				LEFT JOIN " . DatabaseManager::getTable('state_provinces') . " states ON states.id = customer_addresses.state_province_id
			WHERE shipments.customer_id = '" . $customer_id . "'";
		return $this->selectQuery($sql_select, $this->modelName);
	}
	
	function deleteAllByCustomerId($customer_id) {
		$sql_select = "DELETE FROM " . $this->tableName . " WHERE customer_id = '" . $customer_id . "'";
		return $this->commandQuery($sql_select);
	}
	
	function getShipmentByCustomerIdAndShippingAddressId($customer_id, $shipping_address_id) {
		$sql_select = "
			SELECT shipments.*,
				customer_addresses.address1 AS shipment_address1, customer_addresses.address2 AS shipment_address2, customer_addresses.city AS shipment_city, customer_addresses.company AS shipment_company, customer_addresses.country_id AS shipment_country_id, customer_addresses.customer_id AS shipment_customer_id, customer_addresses.fax AS shipment_fax, customer_addresses.name AS shipment_name, customer_addresses.phone1 AS shipment_phone1, customer_addresses.state_province_id AS shipment_state_province_id, customer_addresses.zip AS shipment_zip,
				countries.iso_code_2 AS shipment_country_iso_code_2, countries.iso_code_3 AS shipment_country_iso_code_3, countries.name AS shipment_country_name,
				states.abbrev AS shipment_state_province_abbrev, states.name AS shipment_state_province_name
			FROM " . $this->tableName . " shipments
				LEFT JOIN " . DatabaseManager::getTable('customer_addresses') . " customer_addresses ON customer_addresses.id = shipments.shipping_address_id
				LEFT JOIN " . DatabaseManager::getTable('countries') . " countries ON countries.id = customer_addresses.country_id
				LEFT JOIN " . DatabaseManager::getTable('state_provinces') . " states ON states.id = customer_addresses.state_province_id
			WHERE shipments.customer_id = '" . $customer_id . "' AND shipments.shipping_address_id = '" . $shipping_address_id . "'";
		
		$query = $this->selectQuery($sql_select, $this->modelName);
		return $query->getAt(0);
	}
}

?>