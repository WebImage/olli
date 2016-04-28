<?php
/**
 * DataAccessObject for MetaClasses
 * 
 * @author Robert Jones II <support@corporatewebimage.com>
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (10/01/2007), Athena_v1.0
 */

// Load required data structures
FrameworkManager::loadStruct('metaclass');

class MetaClassDAO extends DataAccessObject {
	var $modelName = 'MetaClassStruct';
	var $primaryKey = 'id';
	var $updateFields = array('created', 'created_by', 'description', 'friendly_name', 'name', 'parent_id', 'primary_key', 'table_name', 'updated', 'updated_by');
	
	function MetaClassDAO() {
		$this->tableName = DatabaseManager::getTable('meta_classes');
	}
	
	function getMetaClassByName($class_name) {
		$sql_select = "SELECT * 
		FROM `" . $this->tableName . "` meta_classes 
		WHERE name = '" . $this->safeString($class_name) . "'";
		$query = $this->selectQuery($sql_select, $this->modelName);
		return $query->getAt(0);
	}
	
	function getAllSystemMetaClasses() {	
		$sql_select = "
			SELECT * 
			FROM " . $this->tableName . " 
			WHERE is_system = 1";

		return $this->selectQuery($sql_select, $this->modelName);
	}
	
	function getAllNonSystemMetaClasses($parent_id=null) {
		$sql_select = "
			SELECT * 
			FROM " . $this->tableName . "  
			WHERE is_system != 1";
		if (!is_null($parent_id)) $sql_select .= " AND parent_id = '" . $parent_id . "'";
		return $this->selectQuery($sql_select, $this->modelName);
	}
	
}

?>