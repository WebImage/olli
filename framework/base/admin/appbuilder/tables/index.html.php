<?php

$app_id = Page::get('aid');

FrameworkManager::loadLogic('pvttable');

$app = PvtTableLogic::getAppById($app_id);

$lbl_breadcrumb = &Page::getControlById('lbl_breadcrumb');
$lbl_breadcrumb->setText( '<p><a href="' . ConfigurationManager::get('DIR_WS_ADMIN') . 'appbuilder/">Apps</a> &raquo; ' . $app->name . '</p>');

$rs_tables = PvtTableLogic::getTablesByAppId($app_id);
$dl_tables = &Page::getControlById('dl_tables');
$dl_tables->setData($rs_tables);

$breadcrumb = &Page::getControlById('breadcrumb');
$breadcrumb->addCrumb('test');

?>