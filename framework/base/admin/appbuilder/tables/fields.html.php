<?php

FrameworkManager::loadLogic('pvttable');

$app_id = Page::get('aid');
$table = Page::get('table');

if (empty($app_id) || empty($table)) Page::redirect(ConfigurationManager::get('DIR_WS_ADMIN') . 'appbuilder/');

$app_struct = PvtTableLogic::getAppById($app_id);
$table_struct = PvtTableLogic::getTableByName($table);

$lbl_breadcrumb = &Page::getControlById('lbl_breadcrumb');
$lbl_breadcrumb->setText('<p><a href="' . ConfigurationManager::get('DIR_WS_ADMIN') . 'appbuilder/">Apps</a> &raquo; ' . $app_struct->name . ' &raquo; <a href="' . ConfigurationManager::get('DIR_WS_ADMIN') . 'appbuilder/tables/?aid=' . $app_struct->id . '">Tables</a> &raquo; ' . $table_struct->friendly_name . '</p>');

$fields = PvtTableLogic::getTableFieldsByTable($table);
$dl_fields = &Page::getControlById('dg_fields');
$dl_fields->setData($fields);

?>