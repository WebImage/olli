<?php

FrameworkManager::loadDAO('package');

class PackageLogic {
	
	function getPackageById($package_id) {
		$package_dao = new PackageDAO();
		return $package_dao->load($package_id);
	}
	
	function getAllPackages() {
		$package_dao = new PackageDAO();
		return $package_dao->getAllPackages();
	}
	
	function save($package_struct) {
		$package_dao = new PackageDAO();
		return $package_dao->save($package_struct);
	}

}

?>