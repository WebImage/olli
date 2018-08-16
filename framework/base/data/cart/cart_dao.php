<?php
/**
 * DataAccessObject for Cart
 * 
 * @author Robert Jones II <support@corporatewebimage.com>
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (10/01/2007), Athena_v1.0
 */

// Load required data structures
FrameworkManager::loadStruct('cart');

define('CARTKEY_CUSTOMER', 'customer_id');
define('CARTKEY_SESSION', 'session_key');

class CartDAO extends DataAccessObject {
	var $modelName = 'CartStruct';
	var $updateFields = array('created', 'created_by', 'customer_id', 'quantity', 'session_key', 'sku_id', 'updated', 'updated_by');
	
	function __construct() {
		$this->tableName = DatabaseManager::getTable('cart');
	}
	
	##############################################################################################
	
	function _getCart($key, $key_value) {
		$this->setCacheResults(false);
		$sql_select = "
			SELECT 
				cart.*,
				sku.name AS sku_name,
				sku.price AS sku_price,
				sku.tax_category_id AS sku_tax_category_id,
				sku.ship_enabled AS sku_ship_enabled,
				sku.package_id AS sku_package_id,
				sku.ship_enabled AS sku_ship_enabled,
				sku.warehouse_id AS sku_warehouse_id,
				sku.weight AS sku_weight,
				product.name AS product_name,
				package.height AS package_height,
				package.length AS package_length,
				package.width AS package_width
			FROM " . $this->tableName . " cart
				INNER JOIN " . DatabaseManager::getTable('skus') . " sku ON sku.id = cart.sku_id
				INNER JOIN " . DatabaseManager::getTable('products') . " product ON product.id = sku.product_id
				LEFT JOIN " . DatabaseManager::getTable('packages') . " package ON package.id = sku.package_id
			WHERE " . $key . " = '" . $key_value . "'";
		return $this->selectQuery($sql_select, $this->modelName);
	}
	function getCartByCustomerId($customer_id) {
		return $this->_getCart(CARTKEY_CUSTOMER, $customer_id);
	}
	
	function getCartBySessionKey($session_key) {
		return $this->_getCart(CARTKEY_SESSION, $session_key);
	}
	
	##############################################################################################
	
	function _getCartItem($key, $key_value, $sku_id) {
		$sql_select = "
			SELECT
				cart.*,
				sku.name AS sku_name,
				sku.price AS sku_price,
				product.name AS product_name
			FROM " . $this->tableName . " cart
				INNER JOIN " . DatabaseManager::getTable('skus') . " sku ON sku.id = cart.sku_id
				INNER JOIN " . DatabaseManager::getTable('products') . " product ON product.id = sku.product_id
			WHERE
				cart." . $key . " = '" . $key_value . "' AND 
				cart.sku_id = '" . $sku_id . "'";
		$query = $this->selectQuery($sql_select, $this->modelName);
		return $query->getAt(0);
	}
	function getCartItemByCustomerIdAndSkuId($customer_id, $sku_id) {
		return $this->_getCartItem(CARTKEY_CUSTOMER, $customer_id, $sku_id);
	}
	
	function getCartItemBySessionKeyAndSkuId($session_key, $sku_id) {
		return $this->_getCartItem(CARTKEY_SESSION, $session_key, $sku_id);
	}
	
	##############################################################################################
	
	function _getCartQuantity($key, $key_type, $sku_id=null) {
		$sql_select = "
			SELECT COUNT(*) as total 
			FROM " . $this->tableName . "
			WHERE
				" . $key . " = '" . $key_type . "'";
		if (!is_null($sku_id)) $sql_select .= " AND sku_id = '" . $sku_id . "'";

		$query = $this->selectQuery($sql_select);
		$row = $query->getAt(0);
		return $row->total;
	}
	
	function getItemQuantityByCustomerIdAndSkuId($customer_id, $sku_id=null) {
		return $this->_getCartQuantity(CARTKEY_CUSTOMER, $customer_id, $sku_id);
	}
	
	function getItemQuantityBySessionKeyAndSkuId($session_key, $sku_id=null) {
		return $this->_getCartQuantity(CARTKEY_SESSION, $session_key, $sku_id);
	}
	
	##############################################################################################
	
	function getCartTotalItemsByCustomerId($customer_id) {
		return $this->getItemQuantityByCustomerIdAndSkuId($customer_id);
	}
	function getCartTotalItemsBySessionKey($session_key) {
		return $this->getItemQuantityBySessionKeyAndSkuId($session_key);
	}
	
	##############################################################################################
	
	function sessionToCustomer($session_key, $customer_id) {
		$sql_select = "
			UPDATE " . $this->tableName . "
			SET
				" . CARTKEY_CUSTOMER . " = '" . $customer_id . "'
			WHERE
				" . CARTKEY_SESSION . " = '" . $session_key . "'";
		return $this->commandQuery($sql_select);
	}
	
	##############################################################################################
	
	function _deleteCart($key, $key_type) {
		$sql_select = "
			DELETE
			FROM " . $this->tableName . "
			WHERE
				" . $key . " = '" . $key_type . "'";
		return $this->commandQuery($sql_select);
	}
	
	function deleteCartByCustomerId($customer_id) {
		return $this->_deleteCart(CARTKEY_CUSTOMER, $customer_id);
	}
	
	function deleteCartBySessionKey($session_key) {
		return $this->_deleteCart(CARTKEY_SESSION, $session_key);
	}
	
	##############################################################################################
}

?>