<?php

FrameworkManager::loadDAO('package');

class PackageLogic {
	
	public static function getPackageById($package_id) {
		$package_dao = new PackageDAO();
		return $package_dao->load($package_id);
	}
	
	public static function getAllPackages() {
		$package_dao = new PackageDAO();
		return $package_dao->getAllPackages();
	}
	
	public static function save($package_struct) {
		$package_dao = new PackageDAO();
		return $package_dao->save($package_struct);
	}

}

?>