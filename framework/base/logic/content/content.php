<?php
FrameworkManager::loadDAO('content');
class ContentLogic {
	function getContentById($id) {
		$contentDAO = new ContentDAO();
		return $contentDAO->load($id);
	}
	function getAllContent() {
		$contentDAO = new ContentDAO();
		return $contentDAO->loadAll();
	}
	
	function save($content_structure) {
		$contentDAO = new ContentDAO();
		return $contentDAO->save($content_structure);
	}
}

?>