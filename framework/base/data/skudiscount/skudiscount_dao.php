<?php
/**
 * DataAccessObject for SkuDiscounts
 * 
 * @author Robert Jones II <support@corporatewebimage.com>
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (10/01/2007), Athena_v1.0
 */

// Load required data structures
FrameworkManager::loadStruct('store');

class SkuDiscountDAO extends DataAccessObject {
	var $modelName = 'SkuDiscountStruct';
	var $updateFields = array('created', 'created_by', 'discount_id', 'sku_id', 'updated', 'updated_by');
	
	function SkuDiscountDAO() {
		$this->tableName = DatabaseManager::getTable('skus_discounts');
	}
	
	function getSkuDiscountsBySkuId($sku_id) {
		$sql_select = "
			SELECT *
			FROM " . $this->tableName . "
			WHERE sku_id = '" . $sku_id . "'";
		return $this->selectQuery($sql_select, $this->modelName);
	}
	
	function getSkuDiscountsByDiscountId($discount_id) {
		$sql_select = "
			SELECT *
			FROM " . $this->tableName . "
			WHERE discount_id = '" . $discount_id . "'";
		return $this->selectQuery($sql_select, $this->modelName);
	}
	
}

?>