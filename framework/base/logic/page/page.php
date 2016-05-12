<?php

FrameworkManager::loadDAO('page');
class PageLogic {
	public static function getPageById($id) {
		$page_dao = new PageDAO();
		return $page_dao->getPageById($id);
	}
	public static function getPageByUrl($url) {
		$page_dao = new PageDAO();
		return $page_dao->getPageByUrl($url);
	}
	
	public static function getPageSectionsByParentId($parent_id) {
		$page_dao = new PageDAO();
		return $page_dao->getPageSectionsByParentId($parent_id);
	}
	
	public static function getPagesByParentId($parent_id) {
		$page_dao = new PageDAO();
		return $page_dao->getPagesByParentId($parent_id);
	}
	
	public static function getFlatSectionHierarchy($parent_id=0, $level=1) {
		$pages = PageLogic::getPageSectionsByParentId($parent_id);
		
		$results = new ResultSet();
		
		while ($page = $pages->getNext()) {

			$page->level = $level;
			
			if ($page->page_url == '/index.html') {
				$results->insert($page);
			} else {
				$results->add($page);
			}
			
			if ($page->is_section == 1) {
				$children = PageLogic::getFlatSectionHierarchy($page->id, $level+1);
				while ($child = $children->getNext()) {
					#$child->level = $level+1;
					$results->add($child);
				}
			}
		}
		
		return $results;
	}
	
	public static function getFlatPageHierarchy($parent_id=0, $level=1) {
		$pages = PageLogic::getPagesByParentId($parent_id);

		$results = new ResultSet();
		while ($page = $pages->getNext()) {
			$page->level = $level;
			
			if ($page->page_url == '/index.html') {
				$results->insert($page);
			} else {
				$results->add($page);
			}
			
			if ($page->is_section == 1) {
				$children = PageLogic::getFlatPageHierarchy($page->id, $level+1);
				while ($child = $children->getNext()) {
					#$child->level = $level+1;
					$results->add($child);
				}
			}
		}
		
		return $results;
	}
	
	public static function getSections() {
		$page_dao = new PageDAO();
		return $page_dao->getSections();
	}
	
	public static function getAllPages() {
		$page_dao = new PageDAO();
		return $page_dao->loadAll();
	}
	

	public static function save($page_struct) {
		$page_dao = new PageDAO();
		return $page_dao->save($page_struct);
	}
	
}

?>
