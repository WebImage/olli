<?php

FrameworkManager::loadDAO('permission');
class PermissionLogic {
	function getPermissions() {
		$permission_dao = new PermissionDAO();
		return $permission_dao->getPermissions();
	}
	function getPermission($permission) {
		$permission_dao = new PermissionDAO();
		return $permission_dao->load($permission);
	}
	function save($permission_struct) {
		$permission_dao = new PermissionDAO();
		return $permission_dao->save($permission_struct);
	}
	function delete($permission) {
		$permission_dao = new PermissionDAO();
		return $permission_dao->delete($permission);
	}
}

?>