<?php

FrameworkManager::loadDAO('page');
class PageLogic {
	function getPageById($id) {
		$page_dao = new PageDAO();
		return $page_dao->getPageById($id);
	}
	function getPageByUrl($url) {
		$page_dao = new PageDAO();
		return $page_dao->getPageByUrl($url);
	}
	
	function getPageSectionsByParentId($parent_id) {
		$page_dao = new PageDAO();
		return $page_dao->getPageSectionsByParentId($parent_id);
	}
	
	function getPagesByParentId($parent_id) {
		$page_dao = new PageDAO();
		return $page_dao->getPagesByParentId($parent_id);
	}
	
	function getFlatSectionHierarchy($parent_id=0, $level=1) {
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
	
	function getFlatPageHierarchy($parent_id=0, $level=1) {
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
	
	function getSections() {
		$page_dao = new PageDAO();
		return $page_dao->getSections();
	}
	
	function getAllPages() {
		$page_dao = new PageDAO();
		return $page_dao->loadAll();
	}
	

	function save($page_struct) {
		$page_dao = new PageDAO();
		return $page_dao->save($page_struct);
	}
	
}

?>