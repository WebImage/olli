<?php

FrameworkManager::loadLogic('pvttable');
FrameworkManager::loadLogic('pvtform');

$app_id = Page::get('aid');
$table = Page::get('table');

if (empty($app_id) || empty($table)) Page::redirect(ConfigurationManager::get('DIR_WS_ADMIN') . 'appbuilder/');

$app_struct = PvtTableLogic::getAppById($app_id);
$table_struct = PvtTableLogic::getTableByName($table);

$pvt_form = Page::getStruct('pvtform');

$lbl_breadcrumb = &Page::getControlById('lbl_breadcrumb');
$lbl_breadcrumb->setText('<p><a href="' . ConfigurationManager::get('DIR_WS_ADMIN') . 'appbuilder/">Apps</a> &raquo; ' . $app_struct->name . ' &raquo; <a href="' . ConfigurationManager::get('DIR_WS_ADMIN') . 'appbuilder/tables/?aid=' . $app_struct->id . '">Tables</a> &raquo; ' . $table_struct->friendly_name . '</p>');

if (Page::isPostBack()) {
	PvtFormLogic::saveForm($pvt_form);
	$pvt_form->table = $table;
	PvtFormLogic::saveForm($pvt_form);
	Page::redirect('forms.html?aid=' . $app_id . '&table=' . $table);
} else {
	if ($form_id = Page::get('formid')) $pvt_form = PvtFormLogic::getFormById($form_id);
}

Page::setStruct('pvtform', $pvt_form);

#$fields = PvtTableLogic::getTableFieldsByTable($table);
#$form = &Page::getControlById('form');
#$text = new SelectInputElement('Photo');
#$text->setOption('labelPosition', LABEL_POS_LEFT);
#$text->setChoices(array('test'=>'test', 'test2'=>'test2'));
#$form->addElement($text);

?>