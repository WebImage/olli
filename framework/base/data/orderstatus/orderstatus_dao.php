<?php
/**
 * DataAccessObject for OrderStatus
 * 
 * @author Robert Jones II <support@corporatewebimage.com>
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (10/01/2007), Athena_v1.0
 */

// Load required data structures
FrameworkManager::loadStruct('store');

class OrderStatusDAO extends DataAccessObject {
	var $modelName = 'OrderStatusStruct';
	var $updateFields = array('created', 'created_by', 'enable', 'friendly_name', 'key', 'sortorder', 'updated', 'updated_by');
	
	function OrderStatusDAO() {
		$this->tableName = DatabaseManager::getTable('order_status');
	}
	
	function getOrderStatus() {
		$sql_select = "
			SELECT * 
			FROM " . $this->tableName . "
			ORDER BY sortorder";
		return $this->selectQuery($sql_select, $this->modelName);
	}
	
	function getOrderStatusByKey($key) {
		$sql_select = "
			SELECT * 
			FROM " . $this->tableName . "
			WHERE `key` = '" . $key . "'";
		$query = $this->selectQuery($sql_select, $this->modelName);
		return $query->getAt(0);
	}
	
}

?>