<?php
/**
 * DataAccessObject for MetaDataTypes
 * 
 * @author Robert Jones II <support@corporatewebimage.com>
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (10/01/2007), Athena_v1.0
 */

// Load required data structures
FrameworkManager::loadStruct('store');

class MetaDataTypeDAO extends DataAccessObject {
	var $primaryKey = 'id';
	var $updateFields = array();
	var $modelName = 'MetaDataTypeStruct';
	
	function MetaDataTypeDAO() {
		$this->tableName = DatabaseManager::getTable('meta_data_types');
	}
	
	function getAll() {
		$sql_select = "
			SELECT allow_nulls, default_value, id, is_custom, length, name, sql_type
			FROM " . $this->tableName . "
			ORDER BY is_custom, name";
		return $this->selectQuery($sql_select, $this->modelName);
	}
}

?>