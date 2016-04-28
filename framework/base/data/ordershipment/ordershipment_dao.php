<?php
/**
 * DataAccessObject for OrderShipment
 * 
 * @author Robert Jones II <support@corporatewebimage.com>
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (10/01/2007), Athena_v1.0
 */

// Load required data structures
FrameworkManager::loadStruct('store');

class OrderShipmentDAO extends DataAccessObject {
	var $modelName = 'OrderShipmentStruct';
	var $updateFields = array('charge', 'created', 'created_by', 'customer_address_id', 'id', 'order_id', 'shipping_cost', 'shipment_date', 'shipment_details', 'shipping_method_id', 'shipment_status_id', 'tax', 'tracking_number', 'updated', 'updated_by');

	function OrderShipmentDAO() {
		$this->tableName = DatabaseManager::getTable('order_shipments');
	}
	function getOrderShipmentsByOrderId($order_id) {
		$sql_select = "
			SELECT
				order_shipments.*,
				shipping_methods.friendly_name AS shipping_method_friendly_name,
				customer_addresses.address1 AS customer_address_address1, customer_addresses.address2 AS customer_address_address2, customer_addresses.city AS customer_address_city, customer_addresses.company AS customer_address_company, customer_addresses.country_id AS customer_address_country_id, customer_addresses.customer_id AS customer_address_customer_id, customer_addresses.fax AS customer_address_fax, customer_addresses.name AS customer_address_name, customer_addresses.phone1 AS customer_address_phone1, customer_addresses.state_province_id AS customer_address_state_province_id, customer_addresses.zip AS customer_address_zip, 
				state_provinces.name AS state_province_name, state_provinces.abbrev AS state_province_abbrev, 
				countries.name AS country_name, countries.iso_code_2 AS country_iso_code_2, countries.iso_code_3 AS country_iso_code_3
			FROM " . $this->tableName . " order_shipments
				LEFT JOIN " . DatabaseManager::getTable('shipping_methods') . " AS shipping_methods ON shipping_methods.id = order_shipments.shipping_method_id
				LEFT JOIN " . DatabaseManager::getTable('customer_addresses') . " AS customer_addresses ON customer_addresses.id = order_shipments.customer_address_id
				LEFT JOIN " . DatabaseManager::getTable('state_provinces') . " AS state_provinces ON state_provinces.id = customer_addresses.state_province_id
				LEFT JOIN " . DatabaseManager::getTable('countries') . " AS countries ON countries.id = customer_addresses.country_id
			WHERE order_shipments.order_id = '" . $this->safeString($order_id) . "'";
		return $this->selectQuery($sql_select, $this->modelName);
	}
	
}

?>