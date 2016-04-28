<?php
/**
 * DataAccessObject for RestrictionSkus
 * 
 * @author Robert Jones II <support@corporatewebimage.com>
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (10/01/2007), Athena_v1.0
 */

// Load required data structures
FrameworkManager::loadStruct('store');

class RestrictionSkuDAO extends DataAccessobject {
	var $modelName = 'RestrictionSkuStruct';
	var $updateFields = array('created', 'created_by', 'discount_restriction_id', 'sku_id', 'updated', 'updated_by');
	
	function RestrictionSkuDAO() {
		$this->tableName = DatabaseManager::getTable('restrictions_skus');
	}
	
	function getRestrictionSkusByRestrictionId($restriction_id) {
		$sql_select = "
			SELECT * 
			FROM " . $this->tableName . "
			WHERE discount_restriction_id = '" . $restriction_id . "'";
		return $this->selectQuery($sql_select, $this->modelName);
	}

}

?>