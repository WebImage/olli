<?php

FrameworkManager::loadDAO('stateprovince');

class StateProvinceLogic {

	function getStateProvinceById($id) {
		$state_dao = new StateProvinceDAO();
		return $state_dao->load($id);
	}
	
	function getStateProvinces() {
		$state_dao = new StateProvinceDAO();
		return $state_dao->getStateProvinces();
	}
	function getAllStateProvinces() {
		$state_dao = new StateProvinceDAO();
		return $state_dao->getAllStateProvinces();
	}
}

?>