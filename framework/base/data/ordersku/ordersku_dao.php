<?php
/**
 * DataAccessObject for OrderSkus
 * 
 * @author Robert Jones II <support@corporatewebimage.com>
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (10/01/2007), Athena_v1.0
 */

// Load required data structures
FrameworkManager::loadStruct('store');

class OrderSkuDAO extends DataAccessObject {
	var $modelName = 'OrderSkuStruct';
	var $updateFields = array('created', 'created_by', 'discount', 'name', 'order_id', 'price', 'quantity', 'sku_id', 'total_price', 'updated', 'updated_by');
	
	function OrderSkuDAO() {
		$this->tableName = DatabaseManager::getTable('order_skus');
	}

	function getOrderSkusByOrderId($order_id) {
		$sql_select = "
			SELECT 
				order_sku.*,
				products.code AS product_code, products.name AS product_name,
				skus.code AS sku_code, skus.name AS sku_name
			FROM " . $this->tableName . " order_sku
				LEFT JOIN " . DatabaseManager::getTable('skus') . " skus ON skus.id = order_sku.sku_id
				LEFT JOIN " . DatabaseManager::getTable('products') . " products ON products.id = skus.product_id
			WHERE order_id = '" . $order_id . "'";
		return $this->selectQuery($sql_select, $this->modelName);
	}
}

?>