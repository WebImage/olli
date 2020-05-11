<?php
FrameworkManager::loadControl('editable');
class EditableFeedControl extends EditableControl {
	/**
	 * Config Options
	 * 	feedId	INT feed table id
	 */
	var $m_feedId;
	var $m_feedItemId;
	var $m_filterType;
	var $m_filterCategory;
	var $m_paginate;
	var $m_resultsPerPage;
	var $m_displayTitle = true;
		
	function __construct($init_array=array()) {
		parent::__construct($init_array);
	}
	
	function getFeedId() { if (!empty($this->m_feedId)) return $this->m_feedId; else return false; }
	function getFeedItemId() { if (!empty($this->m_feedItemId)) return $this->m_feedId; else return false; }
	function getFilterType() { return $this->m_filterType; }
	function getFilterCategory() { return $this->m_filterCategory; }
	function getPaginate() { return $this->m_paginate; }
	function getResultsPerPage() { return $this->m_resultsPerPage; }
	function displayTitle() { return $this->m_displayTitle; }
	
	function setFeedId($feed_id) { $this->m_feedId = $feed_id; }
	function setFeedItemId($feed_item_id) { $this->m_feedItemId = $feed_item_id; }
	function setFilterType($filter_type) { $this->m_filterType = $filter_type; }
	function setFilterCategory($filter_category) { $this->m_filterCategory = $filter_category; }
	function setPaginate($paginate) { $this->m_paginate = $paginate; }
	function setResultsPerPage($results_per_page) { $this->m_resultsPerPage = $results_per_page; }
	function setDisplayTitle($display_title) { $this->m_displayTitle = $display_title; }
	
	function screenDefault() {
		if ($feed_id = $this->getFeedId()) {
			FrameworkManager::loadLogic('feed');
			$feed = FeedLogic::getFeedById($feed_id);

			$feed_items = FeedLogic::getFeedItemsByFeedId($this->getFeedId()); 

			if ($feed_items->getCount() > 0 || Page::isAdminRequest()) {
				$editablefeed_items = $this->controlManager->getControls()->get('feed_items');
				$editablefeed_items->setData($feed_items);
				if ($this->displayTitle()) {
					$editablefeed_name = $this->controlManager->getControls()->get('feed_name');
					$editablefeed_name->setText($feed->short_name);
					$editablefeed_name->setWrapOutput('<h1%s>%s</h1>');
				}
			}
		}
	}
	
	function screenAdmin() {	
		FrameworkManager::loadLogic('feed');
		$feed = Page::getStruct('feed');

		if (Page::isPostBack()) {
			if ($existing_feed_id = Page::get('existingfeedid')) {
				// Allows existing lead to be added to a new page location
				$this->setFeedId($existing_feed_id);
			}
			
			/*
			FrameworkManager::loadLogic('feed');
			if (empty($feed->name)) ErrorManager::addError('NO EditableFeed admin ERROR');

			if (!ErrorManager::anyDisplayErrors()) {
				$feed = FeedLogic::save($feed);
				$this->setFeedId($feed->id);
			}
			*/
		} else {
			if ($feed_id = $this->getFeedId()) {
				Page::redirect('edit.html?pagecontrolid='.Page::get('pagecontrolid').'&editmode=FeedItems');
				//$feed = FeedLogic::getFeedById($feed_id);
			} else {
				$new_feed_link = 'edit.html?editmode=EditFeed&controltype='.Page::get('controltype').'&pageid='.Page::get('pageid').'&placeholder='.Page::get('placeholder');
			}
		}
		
		Page::setStruct('feed', $feed);
	}
	
	function screenCategories() {
		if (Page::isPostBack()) {
			ErrorManager::addError('Screen categories');
			
			if ($new_category_name = Page::get('new_category_name')) {
				FrameworkManager::loadLogic('feed');
				FrameworkManager::loadStruct('feedcategory');
				$feed_category = new FeedCategoryStruct();
				$feed_category->name = $new_category_name;
				FeedLogic::saveCategory($feed_category);
			}
		}
	}
	
	function screenEditCategory() {
		if (Page::isPostBack()) {
		
		} else {
		}
	}
	
	function screenFeedItems() {
	
		$text = $this->controlManager->getControls()->get('whatever');
		
		FrameworkManager::loadLogic('feed');
		FrameworkManager::loadLogic('content');
		$feed_items = FeedLogic::getFeedItemsByFeedId($this->getFeedId()); 

		$feed_item_obj = Page::getControlById('feeditems');
		
		$feed_item_obj->setData($feed_items);
	}
	
	function screenAssignFeed() {
		$control_type	= Page::get('controltype');
		$page_id	= Page::get('pageid');
		$placeholder	= Page::get('placeholder');
		$feed_id	= Page::get('feedid');
		//controltype=3&pageid=1212&placeholder=ph_main
	}
	function screenEditFeed() {
		FrameworkManager::loadLogic('feed');
		$feed = Page::getStruct('feed');

		if (Page::isPostBack()) {
			FrameworkManager::loadLogic('feed');
			if (empty($feed->name)) ErrorManager::addError('NO EditableFeed admin ERROR');

			if (!ErrorManager::anyDisplayErrors()) {
				$feed = FeedLogic::save($feed);
				$this->setFeedId($feed->id);
			}
		} else {
			if ($feed_id = $this->getFeedId()) {
				$feed = FeedLogic::getFeedById($feed_id);
			}
		}
		Page::setStruct('feed', $feed);
	}
	
	function screenEditFeedItem() {
		FrameworkManager::loadLogic('feed');

		$feed_item = Page::getStruct('feeditem');

		if (Page::isPostBack()) {
			$feed_item->feed_id = $this->getFeedId();
			$feed_item = FeedLogic::saveItem($feed_item);
		} else {
			if ($feed_item_id = Page::get('itemid')) {
				$feed_item = FeedLogic::getFeedItemById($feed_item_id);
			}
		}

		Page::setStruct('feeditem', $feed_item);
	}

}

?>