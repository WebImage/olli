<?php
/**
 * DataAccessObject for FeedCategories
 * 
 * @author Robert Jones II <support@corporatewebimage.com>
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (10/01/2007), Athena_v1.0
 */

// Load required data structures
FrameworkManager::loadStruct('feedcategory');

class FeedCategoryDAO extends DataAccessObject {
	var $primaryKey = 'id';
	var $modelName = 'FeedCategoryStruct';
	var $updateFields = array('created', 'created_by', 'description', 'name', 'feed', 'updated', 'updated_by');
	function FeedCategoryDAO() {
		$this->tableName = DatabaseManager::getTable('feed_categories');
	}
	
	function getCategories($feed_id=null) {
		$select_sql = "
			SELECT description, id, name, feed_id
			FROM " . $this->tableName;
		if (!is_null($feed_id)) {
			$select_sql .= "
			WHERE feed_id = '" . $feed_id . "' OR feed_id IS NULL";
		}
		$select_sql .= "
			ORDER BY name";
		return $this->selectQuery($select_sql, $this->modelName);
	}
}

?>