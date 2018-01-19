<?php

FrameworkManager::loadDAO('syspackage');
class SysPackageLogic {
	public static function getPackages() {
		$sys_package_dao = new SysPackageDAO();
		return $sys_package_dao->getPackages();
	}
	public static function getPackageByName($name) {
		$sys_package_dao = new SysPackageDAO();
		return $sys_package_dao->getPackageByName($name);
	}
	public static function save($sys_package_struct) {
		$sys_package_dao = new SysPackageDAO();
		return $sys_package_dao->save($sys_package_struct);
	}
}

?>