<?php
/**
 * DataAccessObject for Discounts
 * 
 * @author Robert Jones II <support@corporatewebimage.com>
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (10/01/2007), Athena_v1.0
 */

// Load required data structures
FrameworkManager::loadStruct('store');

class DiscountDAO extends DataAccessObject {
	var $modelName = 'DiscountStruct';
	var $updateFields = array('created', 'created_by', 'description', 'discount_type_id', 'enable', 'end_date', 'fixed_price', 'name', 'percentage', 'quantity', 'shipping_method_id', 'start_date', 'updated', 'updated_by');

	function __construct() {
		$this->tableName = DatabaseManager::getTable('discounts');
	}
	
	function getDiscounts() {
		$sql_select = "
			SELECT *
			FROM " . $this->tableName . "
			WHERE enable = 1";
		return $this->selectQuery($sql_select);
	}
	
}

?>