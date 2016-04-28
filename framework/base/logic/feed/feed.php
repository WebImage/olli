<?php

class FeedLogic {
	
	function getAllFeeds() {
		FrameworkManager::loadDAO('feed');
		$feed_dao = new FeedDAO();
		return $feed_dao->loadAll();
	}
	
	function getFeedById($feed_id) {
		FrameworkManager::loadDAO('feed');
		$feed_dao = new FeedDAO();
		return $feed_dao->load($feed_id);
	}
	
	function getCategories($feed_id=null) {
		FrameworkManager::loadDAO('feedcategory');
		$feed_category_dao = new FeedCategoryDAO();
		return $feed_category_dao->getCategories($feed_id);
	}
	
	function getTypes() {
		FrameworkManager::loadDAO('feedtype');
		$feed_type_dao = new FeedTypeDAO();
		return $feed_type_dao->getTypes();
	}
	
	function getFeedItemsByFeedId($feed_id) {
		FrameworkManager::loadDAO('feeditem');
		$feed_item_dao = new FeedItemDAO();
		return $feed_item_dao->getFeedItemsByFeedId($feed_id);
	}
	function getFeedItemById($feed_item_id) {
		FrameworkManager::loadDAO('feeditem');
		$feed_item_dao = new FeedItemDAO();
		return $feed_item_dao->getFeedItemById($feed_item_id);
	}
	
	function save($feed_structure) {
		FrameworkManager::loadDAO('feed');
		$feed_dao = new FeedDAO();
		return $feed_dao->save($feed_structure);
	}
	
	function saveCategory($feed_category_structure) {
		FrameworkManager::loadDAO('feedcategory');
		$feed_category_dao = new FeedCategoryDAO();
		return $feed_category_dao->save($feed_category_structure);
	}
	
	function saveItem($feed_item_structure) {
		FrameworkManager::loadDAO('feeditem');
		$feed_item_dao = new FeedItemDAO();
		return $feed_item_dao->save($feed_item_structure);
	}
}

?>