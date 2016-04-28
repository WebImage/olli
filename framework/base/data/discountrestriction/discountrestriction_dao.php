<?php
/**
 * DataAccessObject for DiscountRestrictions
 * 
 * @author Robert Jones II <support@corporatewebimage.com>
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (10/01/2007), Athena_v1.0
 */

// Load required data structures
FrameworkManager::loadStruct('discountrestriction');

class DiscountRestrictionDAO extends DataAccessObject {
	var $modelName = 'DiscountRestrictionStruct';
	var $updateFields = array('coupon_code', 'created', 'created_by', 'discount_id', 'limit_number', 'limit_type_id', 'min_items', 'min_order_total', 'purchase_date', 'restriction_type_id', 'updated', 'updated_by', 'within_days');
	
	function DiscountRestrictionDAO() {
		$this->tableName = DatabaseManager::getTable('discount_restrictions');
	}
	
	function getDiscountRestrictionByDiscountId($discount_id) {
		$sql_select = "
			SELECT * 
			FROM " . $this->tableName . "
			WHERE discount_id = '" . $discount_id . "'";
		$results = $this->selectQuery($sql_select, $this->modelName);
		return $results->getAt(0);
	}
}

?>