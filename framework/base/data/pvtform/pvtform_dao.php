<?php

/**
 * DataAccessObject for PvtForms
 * 
 * @author Robert Jones II 
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (05/05/2009), Athena_v1.0
 */

// Load required data structures
FrameworkManager::loadStruct('pvtform');

class PvtFormDAO extends DataAccessObject {
	var $modelName = 'PvtFormStruct';
	var $updateFields = array('name', 'table');
	function __construct() {
		$this->tableName = DatabaseManager::getTable('pvt_forms');
	}
	
	function getFormsByTable($table) {
		$sql_select = "
			SELECT *
			FROM " . $this->tableName . "
			WHERE `table` = '" . $this->safeString($table) . "'";
		return $this->selectQuery($sql_select, $this->modelName);
	}
}

?>