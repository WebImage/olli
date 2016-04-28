<?php

FrameworkManager::loadDAO('pageparameter');

class PageParameterLogic {

	function getPageParameterById($id) {
		$parameter_dao = new PageParameterDAO();
		return $parameter_dao->load($id);
	}
	
	function getPageParametersByPageId($page_id) {
		$parameter_dao = new PageParameterDAO();
		return $parameter_dao->getPageParametersByPageId($page_id);
		
	}
	
	function getAllPageParameters() {
		$parameter_dao = new PageParameterDAO();
		return $parameter_dao->loadAll();
	}
	
	function save($parameter_struct) {
		$parameter_dao = new PageParameterDAO();
		return $parameter_dao->save($parameter_struct);
	}
	
	function delete($param_id) {
		$parameter_dao = new PageParameterDAO();
		return $parameter_dao->delete($param_id);
	}
}

?>