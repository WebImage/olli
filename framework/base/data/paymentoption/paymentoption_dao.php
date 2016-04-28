<?php
/**
 * DataAccessObject for PaymentOptions
 * 
 * @author Robert Jones II <support@corporatewebimage.com>
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (10/01/2007), Athena_v1.0
 */

// Load required data structures
FrameworkManager::loadStruct('store');

class PaymentOptionDAO extends DataAccessObject {
	var $modelName = 'PaymentOptionStruct';
	var $updateFields = array('created', 'created_by', 'enable', 'file_key', 'name', 'use_payment_plan', 'sortorder', 'system_key', 'updated', 'updated_by');
	
	function PaymentOptionDAO() {
		$this->tableName = DatabaseManager::getTable('payment_options');
	}
	
	function getPaymentOptions() {
		$sql_select = "
			SELECT *
			FROM " . $this->tableName . "
			WHERE enable = 1";
		return $this->selectQuery($sql_select, $this->modelName);
	}
	
	function getPaymentOptionByFileKey($file_key) {
		$sql_select = "
			SELECT * 
			FROM " . $this->tableName . "
			WHERE 
				enable = 1 AND
				file_key = '" . $file_key . "'";
		$query = $this->selectQuery($sql_select, $this->modelName);
		return $query->getAt(0);
	}
	
}

?>