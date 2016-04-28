<?php
/**
 * DataAccessObject for OrderSkuParameters
 * 
 * @author Robert Jones II <support@corporatewebimage.com>
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (10/01/2007), Athena_v1.0
 */

// Load required data structures
FrameworkManager::loadStruct('store');

class OrderSkuParameterDAO extends DataAccessObject {
	var $modelName = 'OrderSkuParameterStruct';
	var $updateFields = array('created', 'created_by', 'order_sku_id', 'parameter', 'updated', 'updated_by', 'value');
	
	function OrderSkuParameterDAO() {
		$this->tableName = DatabaseManager::getTable('order_sku_parameters');
	}
	
	function getOrderSkuParametersByOrderSkuId($order_sku_id) {
		$sql_select = "
			SELECT *
			FROM " . $this->tableName . " 
			WHERE 
				order_sku_id = '" . $order_sku_id . "'";
		return $this->selectQuery($sql_select, $this->modelName);
	}
	
	function getByOrderSkuIdAndParam($order_sku_id, $param_name) {
		$sql_select = "
			SELECT *
			FROM " . $this->tableName . " 
			WHERE 
				order_sku_id = '" . $cart_id . "' AND
				parameter = '" . $param_name . "'";
		$query = $this->selectQuery($sql_select);
		return $query->getAt(0);		
	}
	
}

?>