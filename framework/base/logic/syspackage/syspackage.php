<?php

FrameworkManager::loadDAO('syspackage');
class SysPackageLogic {
	function getPackages() {
		$sys_package_dao = new SysPackageDAO();
		return $sys_package_dao->getPackages();
	}
	function getPackageByName($name) {
		$sys_package_dao = new SysPackageDAO();
		return $sys_package_dao->getPackageByName($name);
	}
	function save($sys_package_struct) {
		$sys_package_dao = new SysPackageDAO();
		return $sys_package_dao->save($sys_package_struct);
	}
}

?>