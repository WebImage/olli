<?php

/**
 * DataAccessObject for SysPackages
 * 
 * @author Robert Jones II 
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (06/06/2009), Athena_v1.0
 */

// Load required data structures
FrameworkManager::loadStruct('syspackage');

class SysPackageDAO extends DataAccessObject {
	var $modelName = 'SysPackageStruct';
	var $updateFields = array('description', 'enable', 'files', 'name', 'version');
	function SysPackageDAO() {
		$this->tableName = DatabaseManager::getTable('sys_packages');
	}
	
	function getAllPackages() {
		$sql_select = "
			SELECT *
			FROM " . $this->tableName . "
			ORDER BY name";
		return $this->selectQuery($sql_select, $this->modelName);
	}
	
	function getPackages() {
		$sql_select = "
			SELECT *
			FROM " . $this->tableName . "
			WHERE enable = 1
			ORDER BY name";
		return $this->selectQuery($sql_select, $this->modelName);
	}
	
	function getPackageByName($name) {
		$sql_select = "
			SELECT *
			FROM " . $this->tableName . "
			WHERE name = '" . $this->safeString($name) . "'";
		$query = $this->selectQuery($sql_select, $this->modelName);
		return $query->getAt(0);
	}
}

?>