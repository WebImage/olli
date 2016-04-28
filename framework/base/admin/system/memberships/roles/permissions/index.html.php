<?php

FrameworkManager::loadLogic('permission');

if ($delete_permission = Page::get('delete')) {
	PermissionLogic::delete($delete_permission);
	NotificationManager::addMessage('Permission was successfully deleted.');
}

$permissions = PermissionLogic::getPermissions();

$dg_permissions = &Page::getControlById('dg_permissions');
$dg_permissions->setData($permissions);

?>