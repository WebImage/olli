<?php

class FeedLogic {
	
	public static function getAllFeeds() {
		FrameworkManager::loadDAO('feed');
		$feed_dao = new FeedDAO();
		return $feed_dao->loadAll();
	}
	
	public static function getFeedById($feed_id) {
		FrameworkManager::loadDAO('feed');
		$feed_dao = new FeedDAO();
		return $feed_dao->load($feed_id);
	}
	
	public static function getCategories($feed_id=null) {
		FrameworkManager::loadDAO('feedcategory');
		$feed_category_dao = new FeedCategoryDAO();
		return $feed_category_dao->getCategories($feed_id);
	}
	
	public static function getTypes() {
		FrameworkManager::loadDAO('feedtype');
		$feed_type_dao = new FeedTypeDAO();
		return $feed_type_dao->getTypes();
	}
	
	public static function getFeedItemsByFeedId($feed_id) {
		FrameworkManager::loadDAO('feeditem');
		$feed_item_dao = new FeedItemDAO();
		return $feed_item_dao->getFeedItemsByFeedId($feed_id);
	}
	public static function getFeedItemById($feed_item_id) {
		FrameworkManager::loadDAO('feeditem');
		$feed_item_dao = new FeedItemDAO();
		return $feed_item_dao->getFeedItemById($feed_item_id);
	}
	
	public static function save($feed_structure) {
		FrameworkManager::loadDAO('feed');
		$feed_dao = new FeedDAO();
		return $feed_dao->save($feed_structure);
	}
	
	public static function saveCategory($feed_category_structure) {
		FrameworkManager::loadDAO('feedcategory');
		$feed_category_dao = new FeedCategoryDAO();
		return $feed_category_dao->save($feed_category_structure);
	}
	
	public static function saveItem($feed_item_structure) {
		FrameworkManager::loadDAO('feeditem');
		$feed_item_dao = new FeedItemDAO();
		return $feed_item_dao->save($feed_item_structure);
	}
}

?>