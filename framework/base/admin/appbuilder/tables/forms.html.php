<?php

FrameworkManager::loadLogic('pvttable');
FrameworkManager::loadLogic('pvtform');

$app_id = Page::get('aid');
$table = Page::get('table');

if (empty($app_id) || empty($table)) Page::redirect( ConfigurationManager::get('DIR_WS_ADMIN') . 'appbuilder/');

$tables = PvtFormLogic::getFormsByTable($table);


$app_struct = PvtTableLogic::getAppById($app_id);
$table_struct = PvtTableLogic::getTableByName($table);

$lbl_breadcrumb = &Page::getControlById('lbl_breadcrumb');
$lbl_breadcrumb->setText('<p><a href="' . ConfigurationManager::get('DIR_WS_ADMIN') . 'appbuilder/">Apps</a> &raquo; ' . $app_struct->name . ' &raquo; <a href="' . ConfigurationManager::get('DIR_WS_ADMIN') . 'appbuilder/tables/?aid=' . $app_struct->id . '">Tables</a> &raquo; ' . $table_struct->friendly_name . ' &raquo; Forms</p>');

$dg_forms = &Page::getControlById('dg_forms');
$dg_forms->setData($tables);

?>