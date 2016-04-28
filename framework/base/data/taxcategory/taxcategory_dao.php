<?php
/**
 * DataAccessObject for TaxCategories
 * 
 * @author Robert Jones II <support@corporatewebimage.com>
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (10/01/2007), Athena_v1.0
 */

// Load required data structures
FrameworkManager::loadStruct('store');

class TaxCategoryDAO extends DataAccessObject {
	var $modelName = 'TaxCategoryStruct';
	var $updateFields = array('created', 'created_by', 'name', 'updated', 'updated_by');
	function TaxCategoryDAO() {
		$this->tableName = DatabaseManager::getTable('tax_categories');
	}	
}

?>