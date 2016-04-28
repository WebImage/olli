<?php
/**
 * DataAccessObject for Manufacturers
 * 
 * @author Robert Jones II <support@corporatewebimage.com>
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (10/01/2007), Athena_v1.0
 */

// Load required data structures
FrameworkManager::loadStruct('manufacturer');

class ManufacturerDAO extends DataAccessObject {
	var $modelName = 'ManufacturerStruct';
	var $updateFields = array('created', 'created_by', 'image', 'name', 'updated', 'updated_by', 'website');
	
	function ManufacturerDAO() {
		$this->tableName = DatabaseManager::getTable('manufacturers');
	}
	
	function getAllManufacturers() {
		$select_sql = "
			SELECT *
			FROM " . $this->tableName . "
			ORDER BY name";
		return $this->selectQuery($select_sql, $this->modelName);
	}
}

?>