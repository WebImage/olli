<?php
/**
 * DataAccessObject for ShippingMethodParameters
 * 
 * @author Robert Jones II <support@corporatewebimage.com>
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (10/01/2007), Athena_v1.0
 */

// Load required data structures
FrameworkManager::loadStruct('store');

class ShippingMethodParameterDAO extends DataAccessObject {
	var $modelName = 'ShippingMethodParameterStruct';
	var $updateFields = array('created', 'created_by', 'parameter', 'shipping_method_id', 'updated', 'updated_by', 'value');
	
	function ShippingMethodParameterDAO() {
		$this->tableName = DatabaseManager::getTable('shipping_method_parameters');
	}
	
	function getShippingMethodParametersByShippingMethodId($shipping_method_id) {
		$sql_select = "
			SELECT *
			FROM `" . $this->tableName . "`
			WHERE shipping_method_id = '" . $this->safeString($shipping_method_id) . "'";
		return $this->selectQuery($sql_select, $this->modelName);
	}
}

?>