<?php

FrameworkManager::loadDAO('manufacturer');

class ManufacturerLogic {
	
	function getManufacturerById($manufacturer_id) {
		$manufacturer_dao = new ManufacturerDAO();
		return $manufacturer_dao->load($manufacturer_id);
	}
	
	function getAllManufacturers() {
		$manufacturer_dao = new ManufacturerDAO();
		return $manufacturer_dao->getAllManufacturers();
	}
	
	function save($manufacturer_struct) {
		$manufacturer_dao = new ManufacturerDAO();
		return $manufacturer_dao->save($manufacturer_struct);
	}

}

?>