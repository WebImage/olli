<?php

FrameworkManager::loadDAO('manufacturer');

class ManufacturerLogic {
	
	public static function getManufacturerById($manufacturer_id) {
		$manufacturer_dao = new ManufacturerDAO();
		return $manufacturer_dao->load($manufacturer_id);
	}
	
	public static function getAllManufacturers() {
		$manufacturer_dao = new ManufacturerDAO();
		return $manufacturer_dao->getAllManufacturers();
	}
	
	public static function save($manufacturer_struct) {
		$manufacturer_dao = new ManufacturerDAO();
		return $manufacturer_dao->save($manufacturer_struct);
	}

}

?>