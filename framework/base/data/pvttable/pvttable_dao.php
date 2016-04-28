<?php
/**
 * DataAccessObject for PvtTables
 * 
 * @author Robert Jones II <support@corporatewebimage.com>
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (10/01/2007), Athena_v1.0
 */

// Load required data structures
FrameworkManager::loadStruct('pvttable');

class PvtTableDAO extends DataAccessObject {
	var $modelName = 'PvtTableStruct';
	var $updateFields = array('app_id', 'friendly_name', 'instance_name', 'is_managed');
	var $primaryKey = 'name';
	function PvtTableDAO() { $this->tableName = DatabaseManager::getTable('pvt_tables'); }
	
	function getTablesByAppId($app_id) {
		$sql_select = "
			SELECT *
			FROM " . $this->tableName . "
			WHERE app_id = '" . $this->safeString($app_id) . "'
			ORDER BY friendly_name";
		return $this->selectQuery($sql_select, $this->modelName);
	}
}


?>