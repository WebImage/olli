<?php

FrameworkManager::loadDAO('permission');
class PermissionLogic {
	public static function getPermissions() {
		$permission_dao = new PermissionDAO();
		return $permission_dao->getPermissions();
	}
	public static function getPermission($permission) {
		$permission_dao = new PermissionDAO();
		return $permission_dao->load($permission);
	}
	public static function save($permission_struct) {
		$permission_dao = new PermissionDAO();
		return $permission_dao->save($permission_struct);
	}
	public static function delete($permission) {
		$permission_dao = new PermissionDAO();
		return $permission_dao->delete($permission);
	}
}

?>