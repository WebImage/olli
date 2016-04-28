<?php
/**
 * DataAccessObject for PaymentOptionParameters
 * 
 * @author Robert Jones II <support@corporatewebimage.com>
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (10/01/2007), Athena_v1.0
 */

// Load required data structures
FrameworkManager::loadStruct('store');

class PaymentOptionParameterDAO extends DataAccessObject {
	var $modelName = 'PaymentOptionParameterStruct';
	var $updateFields = array('created', 'created_by', 'payment_option_id', 'parameter', 'updated', 'updated_by', 'value');

	function PaymentOptionParameterDAO() {
		$this->tableName = DatabaseManager::getTable('payment_option_parameters');
	}
	
	function getParametersByPaymentOptionId($payment_option_id) {
		$sql_parameters = "
			SELECT *
			FROM " . $this->tableName . "
			WHERE payment_option_id = '" . $this->safeString($payment_option_id) . "'";
		return $this->selectQuery($sql_parameters, $this->modelName);
	}
}

?>