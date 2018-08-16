<?php
/**
 * DataAccessObject for FeedItems
 * 
 * @author Robert Jones II <support@corporatewebimage.com>
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (10/01/2007), Athena_v1.0
 */

// Load required data structures
FrameworkManager::loadStruct('feeditem');

class FeedItemDAO extends DataAccessObject {
	var $primaryKey = 'id';
	var $modelName = 'FeedItemStruct';
	var $updateFields = array('abstract', 'approved', 'approved_by', 'author_id', 'body', 'created', 'created_by', 'enable_comments', 'is_draft', 'feed_category_id', 'feed_id', 'publish_end', 'publish_start', 'short_title', 'title', 'updated', 'updated_by');
	function __construct() {
		$this->tableName = DatabaseManager::getTable('feed_items');
	}
	
	function getFeedItemsByFeedId($feed_id) {
		$sql_select = "
			SELECT approved, approved_by, author_id, body, created, created_by, enable_comments, is_draft, feed_category_id, feed_id, id, publish_end, publish_start, short_title, title, updated, updated_by
			FROM " . $this->tableName . " fi
			WHERE fi.feed_id = '" . $feed_id . "'";
		return $this->selectQuery($sql_select, $this->modelName);
	}
	
	function getFeedItemById($feed_item_id) {
		return $this->load($feed_item_id);
	}
}

?>