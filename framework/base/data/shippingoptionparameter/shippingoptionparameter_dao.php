<?php
/**
 * DataAccessObject for ShippingOptionParameters
 * 
 * @author Robert Jones II <support@corporatewebimage.com>
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (10/01/2007), Athena_v1.0
 */

// Load required data structures
FrameworkManager::loadStruct('store');

class ShippingOptionParameterDAO extends DataAccessObject {
	var $modelName = 'ShippingOptionParameterStruct';
	var $updateFields = array('created', 'created_by', 'parameter', 'shipping_option_id', 'updated', 'updated_by', 'value');
	
	function ShippingOptionParameterDAO() {
		$this->tableName = DatabaseManager::getTable('shipping_option_parameters');
	}
	
	function getShippingOptionParametersByShippingOptionId($shipping_option_id) {
		$sql_select = "
			SELECT *
			FROM `" . $this->tableName . "`
			WHERE shipping_option_id = '" . $this->safeString($shipping_option_id) . "'";
		return $this->selectQuery($sql_select, $this->modelName);
	}
}

?>