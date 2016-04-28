<?php

FrameworkManager::loadLogic('pvttable');
FrameworkManager::loadStruct('pvttable');

$app_id = Page::get('aid');

if (Page::isPostBack()) {
	$friendly_name = Page::get('friendly_name');
	$instance_name = Page::get('instance_name');
	
	if (empty($friendly_name)) ErrorManager::addError('Please enter a friendly name.');
	if (empty($instance_name)) ErrorManager::addError('Please enter an instance name.');
	
	$table_struct = new PvtTableStruct();
	$table_struct->app_id = $app_id;
	$table_struct->friendly_name = $friendly_name;
	$table_struct->instance_name = $instance_name;
	$table_struct->is_managed = 1;
	
	if (PvtTableLogic::saveTable($table_struct)) {
		Page::redirect('fields.html?aid=' . $app_id . '&table=' . $table_struct->name);
	} else {
		ErrorManager::addError('An unknown error occurred.');
	}
	
}

?>