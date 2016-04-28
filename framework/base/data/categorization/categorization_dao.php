<?php
/**
 * DataAccessObject for Categorization
 * 
 * @author Robert Jones II <support@corporatewebimage.com>
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (10/01/2007), Athena_v1.0
 */

// Load required data structures
FrameworkManager::loadStruct('store');

class CategorizationDAO extends DataAccessObject {
	var $modelName = 'Categorization';
	var $primaryKey = 'id';
	var $updateFields = array('category_id', 'created', 'created_by', 'object_id', 'object_type_id', 'updated', 'updated_by');
	function CategorizationDAO() {
		$this->tableName = DatabaseManager::getTable('categorization');
	}
}

?>