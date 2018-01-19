<?php

FrameworkManager::loadDAO('stateprovince');

class StateProvinceLogic {

	public static function getStateProvinceById($id) {
		$state_dao = new StateProvinceDAO();
		return $state_dao->load($id);
	}
	
	public static function getStateProvinces() {
		$state_dao = new StateProvinceDAO();
		return $state_dao->getStateProvinces();
	}
	public static function getAllStateProvinces() {
		$state_dao = new StateProvinceDAO();
		return $state_dao->getAllStateProvinces();
	}
}

?>