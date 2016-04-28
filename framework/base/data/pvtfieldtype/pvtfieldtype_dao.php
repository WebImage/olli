<?php

/**
 * DataAccessObject for PvtFieldTypes
 * 
 * @author Robert Jones II 
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (04/10/2009), Athena_v1.0
 */

// Load required data structures
FrameworkManager::loadStruct('pvtfieldtype');

class PvtFieldTypeDAO extends DataAccessObject {
	var $modelName = 'PvtFieldTypeStruct';
	var $updateFields = array('created','created_by', 'data_field_class', 'element_class', 'name','sortorder','updated','updated_by','visible');
	var $primaryKey = 'key';
	function PvtFieldTypeDAO() {
		$this->tableName = DatabaseManager::getTable('pvt_field_types');
	}
	function getFieldTypes() {
		$sql_select = "SELECT * 
			FROM " . $this->tableName . "
			WHERE visible = 1
			ORDER BY sortorder";
		return $this->selectQuery($sql_select, $this->modelName);
	}
}

?>