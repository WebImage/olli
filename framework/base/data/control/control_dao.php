<?php
/**
 * DataAccessObject for Controls
 * 
 * @author Robert Jones II <support@corporatewebimage.com>
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (10/01/2007), Athena_v1.0
 */

// Load required data structures
FrameworkManager::loadStruct('control');

class ControlDAO extends DataAccessObject {
	var $modelName = 'ControlStruct';
	var $primaryKey = 'id';
	var $updateFields = array('class_name', 'created', 'created_by', 'file_src', 'label', 'updated', 'updated_by');
	
	function __construct() {
		$this->tableName = DatabaseManager::getTable('controls');
	}
	function getAllControls() {
		$select_sql = "
			SELECT *
			FROM " . $this->tableName . "
			WHERE enable = 1";

		return $this->selectQuery($select_sql, $this->modelName);
	}
	
}

?>