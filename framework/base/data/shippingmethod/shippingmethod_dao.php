<?php
/**
 * DataAccessObject for ShippingMethods
 * 
 * @author Robert Jones II <support@corporatewebimage.com>
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (10/01/2007), Athena_v1.0
 */

// Load required data structures
FrameworkManager::loadStruct('store');

class ShippingMethodDAO extends DataAccessObject {
	var $modelName = 'ShippingMethodStruct';
	var $updateFields = array('base_price', 'created', 'created_by', 'friendly_name', 'name', 'shipping_option_id', 'updated', 'updated_by');
	
	function ShippingMethodDAO() {
		$this->tableName = DatabaseManager::getTable('shipping_methods');
	}
	
	function getShippingMethodByName($name) {
		$sql_select = "
			SELECT *
			FROM " . $this->tableName . "
			WHERE name = '" . $name . "'";
		$query = $this->selectQuery($sql_select, $this->modelName);
		return $query->getAt(0);
	}
}

?>