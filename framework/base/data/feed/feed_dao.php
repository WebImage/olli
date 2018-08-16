<?php
/**
 * DataAccessObject for Feeds
 * 
 * @author Robert Jones II <support@corporatewebimage.com>
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (10/01/2007), Athena_v1.0
 */

// Load required data structures
FrameworkManager::loadStruct('feed');

class FeedDAO extends DataAccessObject {
	
	var $primaryKey = 'id';
	var $modelName = 'FeedStruct';
	var $updateFields = array('created', 'created_by', 'default_category', 'description', 'enable_comments', 'enable_public_comments', 'max_comments', 'name', 'notify_email', 'notify_type', 'post_approval', 'short_name', 'type_id', 'updated', 'updated_by');
	
	function __construct() {
		$this->tableName = DatabaseManager::getTable('feeds');
	}
	
}

?>