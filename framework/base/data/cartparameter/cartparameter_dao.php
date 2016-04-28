<?php
/**
 * DataAccessObject for CartParameters
 * 
 * @author Robert Jones II <support@corporatewebimage.com>
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (10/01/2007), Athena_v1.0
 */

// Load required data structures
FrameworkManager::loadStruct('cartparameter');

class CartParameterDAO extends DataAccessObject {
	var $modelName = 'CartParameterStruct';
	var $updateFields = array('cart_id', 'created', 'created_by', 'parameter', 'updated', 'updated_by', 'value');
	
	function CartParameterDAO() {
		$this->tableName = DatabaseManager::getTable('cart_parameters');
	}
	
	
	function getCartParametersByCartId($cart_id) {
		$sql_select = "
			SELECT *
			FROM " . $this->tableName . " 
			WHERE 
				cart_id = '" . $cart_id . "'";
		return $this->selectQuery($sql_select, $this->modelName);
	}
	
	function getByCartIdAndParam($cart_id, $param_name) {
		$sql_select = "
			SELECT *
			FROM " . $this->tableName . " 
			WHERE 
				cart_id = '" . $cart_id . "' AND
				parameter = '" . $param_name . "'";
		$query = $this->selectQuery($sql_select, $this->modelName);
		return $query->getAt(0);
	}
	
	function deleteParametersByCartId($cart_id) { // Can be passed as a single value or array of cart_id's
		if (!is_array($cart_id)) $cart_id = array($cart_id);
		$sql_command = "DELETE FROM " . $this->tableName . " WHERE cart_id IN ('" . implode("', ", $cart_id) . "')";
	}
}

?>