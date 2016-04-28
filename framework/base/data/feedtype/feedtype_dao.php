<?php
/**
 * DataAccessObject for FeedTypes
 * 
 * @author Robert Jones II <support@corporatewebimage.com>
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (10/01/2007), Athena_v1.0
 */

// Load required data structures
FrameworkManager::loadStruct('feedtype');

class FeedTypeDAO extends DataAccessObject {
	var $primaryKey = 'id';
	var $modelName = 'FeedTypeStruct';
	var $updateFields = array('created', 'created_by', 'name', 'updated', 'updated_by');
	function FeedTypeDAO() {
		$this->tableName = DatabaseManager::getTable('feed_types');
	}
	
	function getTypes() {
		$select_sql = "
			SELECT id, name
			FROM " . $this->tableName . "
			ORDER BY name";
		return $this->selectQuery($select_sql, $this->modelName);
	}
}

?>