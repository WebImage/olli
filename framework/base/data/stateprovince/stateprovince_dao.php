<?php
/**
 * DataAccessObject for StateProvinces
 * 
 * @author Robert Jones II <support@corporatewebimage.com>
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (10/01/2007), Athena_v1.0
 */

// Load required data structures
FrameworkManager::loadStruct('stateprovince');

class StateProvinceDAO extends DataAccessObject {
	var $modelName = 'StateProvinceStruct';
	var $updateFields = array('abbrev', 'country_id', 'created', 'created_by', 'enable', 'name', 'updated', 'updated_by');
	
	function StateProvinceDAO() {
		$this->tableName = DatabaseManager::getTable('state_provinces');
	}
	
	function getStateProvinces() {
		$sql_select = "
			SELECT *
			FROM " . $this->tableName . "
			WHERE enable = 1
			ORDER BY name";
		return $this->selectQuery($sql_select, $this->modelName);
	}
	
	function getAllStateProvinces() {
		$sql_select = "
			SELECT *
			FROM " . $this->tableName . "
			ORDER BY name";
		return $this->selectQuery($sql_select, $this->modelName);
	}
}

?>