<?php

FrameworkManager::loadDAO('role');

class RoleLogic{

	public static function getRoleById($role_id) {
		$role_dao = new RoleDAO();
		return $role_dao->load($role_id);
	}
	
	public static function getRoles() {
		$role_dao = new RoleDAO();
		return $role_dao->getRoles();
	}
	
	public static function getPermissionsByRoleId($role_id) {
		$role_dao = new RoleDAO();
		return $role_dao->getPermissionsByRoleId($role_id);
	}
	
	public static function getAllPermissionsForUser($user_id) {
		$role_dao = new RoleDAO();
		return $role_dao->getAllPermissionsForUser($user_id);
	}
	
	public static function getAllRolesForUser($user_id) {
		$role_dao = new RoleDAO();
		return $role_dao->getAllRolesForUser($user_id);
	}
	
	public static function getRoleByName($role_name) {
		$role_dao = new RoleDAO();
		return $role_dao->getRoleByName($role_name);
	}
	
	public static function getRoleIdByName($role_name) {
		if ($role_struct = RoleLogic::getRoleByName($role_name)) {
			return $role_struct->id;
		} else return false;
	}
	
	public static function save($role_struct) {
		$role_dao = new RoleDAO();
		return $role_dao->save($role_struct);
	}
	
	public static function addUserToRole($user_id, $role_id, $is_primary=false) {
		if (empty($user_id) || empty($role_id)) return false;
		if (!is_numeric($role_id) && is_string($role_id)) {
			$role_struct = RoleLogic::getRoleByName($role_id);
			$role_id = $role_struct->id;
		}
		$role_dao = new RoleDAO();
		return $role_dao->addUserToRole($user_id, $role_id, $is_primary);
	}
	
	public static function removeUserFromRole($user_id, $role_id) {
		if (empty($user_id) || empty($role_id)) return false;
		$role_dao = new RoleDAO();
		return $role_dao->removeUserFromRole($user_id, $role_id);
	}
	
	public static function getPrimaryRoleForUser($user_id) {
		$role_dao = new RoleDAO();
		$role = $role_dao->getPrimaryRoleForUser($user_id);
		return $role;
	}
	
	// Role Permissions
	public static function deleteRolePermissions($role_id) {
		FrameworkManager::loadDAO('rolepermission');
		$role_permission_dao = new RolePermissionDAO();
		$role_permission_dao->deleteRolePermissions($role_id);
	}
	
	public static function saveRolePermission($role_permission) {
		FrameworkManager::loadDAO('rolepermission');
		$role_permission_dao = new RolePermissionDAO();

		if (!$role_permission_dao->loadByRolePermission($role_permission->role_id, $role_permission->permission)) { // New record
			$role_permission_dao->setForceInsert(true);
		}
		
		$role_permission_dao->save($role_permission);
	}
	
	public static function addRolePermission($role_permission) {
		FrameworkManager::loadDAO('rolepermission');
		$role_permission_dao = new RolePermissionDAO();
		
		$role_permission_dao->setForceInsert(true);
		$role_permission_dao->save($role_permission);
	}
	
}

?>