<?php
/**
 * DataAccessObject for CartAddresses
 * 
 * @author Robert Jones II <support@corporatewebimage.com>
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (10/01/2007), Athena_v1.0
 */

// Load required data structures
FrameworkManager::loadStruct('cartaddress');

class CartAddressDAO extends DataAccessObject {
	var $modelName = 'CartAddressStruct';
	var $updateFields = array('cart_id', 'created', 'created_by', 'customer_cart_shipment_id', 'quantity', 'updated', 'updated_by');
	
	function __construct() {
		$this->tableName = DatabaseManager::getTable('cart_addresses');
	}
	
	function getCartAddressesByCustomerCartShipmentId($customer_cart_shipment_id) {
		$sql_select = "
			SELECT *
			FROM " . $this->tableName . "
			WHERE customer_cart_shipment_id = '" . $customer_cart_shipment_id . "'";
		return $this->selectQuery($sql_select, $this->modelName);
	}
	
	function getCartShipmentItemsByCustomerCartShipmentId($customer_cart_shipment_id) {
		$sql_select = "
			SELECT
				cart_addresses.*,
				skus.id AS sku_id, skus.name AS sku_name, skus.weight AS sku_weight, skus.package_qty as sku_package_qty,
				products.id AS product_id, products.name AS product_name,
				packages.height AS package_height, packages.id AS package_id, packages.length AS package_length, packages.name AS package_name, packages.width AS package_width,
				warehouses.address1 as warehouse_address1, warehouses.address2 as warehouse_address2, warehouses.city as warehouse_city, warehouses.country_id as warehouse_country_id, warehouses.created as warehouse_created, warehouses.created_by as warehouse_created_by, warehouses.email as warehouse_email, warehouses.fax as warehouse_fax, warehouses.id as warehouse_id, warehouses.name as warehouse_name, warehouses.state_province_id as warehouse_state_province_id, warehouses.zip as warehouse_zip, 
				countries.iso_code_2 as warehouse_country_iso_code_2, countries.iso_code_3 as warehouse_country_iso_code_3, countries.name as warehouse_country_name,
				states.abbrev as warehouse_state_abbrev, states.name as warehouse_state_name
			FROM " . $this->tableName . " cart_addresses
				LEFT JOIN " . DatabaseManager::getTable('cart') . " cart ON cart.id = cart_addresses.cart_id
				LEFT JOIN " . DatabaseManager::getTable('skus') . " skus ON skus.id = cart.sku_id
				LEFT JOIN " . DatabaseManager::getTable('products') . " products ON products.id = skus.product_id
				LEFT JOIN " . DatabaseManager::getTable('packages') . " packages ON packages.id = skus.package_id
				LEFT JOIN " . DatabaseManager::getTable('offices') . " warehouses ON warehouses.id = skus.warehouse_id
				LEFT JOIN " . DatabaseManager::getTable('countries') . " countries ON countries.id = warehouses.country_id
				LEFT JOIN " . DatabaseManager::getTable('state_provinces') . " states ON states.id = warehouses.state_province_id
			WHERE customer_cart_shipment_id = '" . $customer_cart_shipment_id . "'";
		return $this->selectQuery($sql_select, $this->modelName);
	}
	
	function getCartAddressesByCartId($cart_id) {
		$this->setCacheResults(false);
		$sql_select = "
			SELECT 
				cart_addresses.* ";
				/*
				customer_addresses.address1, customer_addresses.address2, customer_addresses.city, customer_addresses.company, customer_addresses.country_id, customer_addresses.customer_id, customer_addresses.fax, customer_addresses.name, customer_addresses.phone1, customer_addresses.state_province_id, customer_addresses.zip,
				countries.iso_code_2 AS country_iso_code_2, countries.iso_code_3 AS country_iso_code_3, countries.name AS country_name,
				states.abbrev AS state_province_abbrev, states.name AS state_province_name */
		$sql_select .= "
			FROM " . $this->tableName . " cart_addresses ";
		/*
				LEFT JOIN " . DatabaseManager::getTable('customer_addresses') . " customer_addresses ON customer_addresses.id = cart_addresses.customer_address_id
				LEFT JOIN " . DatabaseManager::getTable('countries') . " countries ON countries.id = customer_addresses.country_id
				LEFT JOIN " . DatabaseManager::getTable('state_provinces') . " states ON states.id = customer_addresses.state_province_id
		*/
		$sql_select .= "
			WHERE 
				cart_id = '" . $cart_id . "'";
		return $this->selectQuery($sql_select, $this->modelName);
	}
	
	function deleteAddressesByCartId($cart_id) { // Can be passed as a single value or array of cart_id's
		if (!is_array($cart_id)) $cart_id = array($cart_id);
		$sql_command = "DELETE FROM " . $this->tableName . " WHERE cart_id IN ('" . implode("', '", $cart_id) . "')";
		error_log("DELETE: " . $sql_command);
		return $this->commandQuery($sql_command);
	}
	
	function deleteAllByCustomerCartShipmentId($customer_cart_shipment_id) {
		$sql_command = "DELETE FROM " . $this->tableName . " WHERE customer_cart_shipment_id = '" . $customer_cart_shipment_id . "'";
		return $this->commandQuery($sql_command);
	}
	
}


?>
