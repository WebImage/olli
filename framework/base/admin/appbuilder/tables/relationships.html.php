<?php

FrameworkManager::loadLibrary('formbuilder');
FrameworkManager::loadLogic('pvttable');

$app_id = Page::get('aid');
$table = Page::get('table');

if (empty($app_id) || empty($table)) Page::redirect(ConfigurationManager::get('DIR_WS_ADMIN') . 'appbuilder/');

$app_struct = PvtTableLogic::getAppById($app_id);
$table_struct = PvtTableLogic::getTableByName($table);

$lbl_breadcrumb = &Page::getControlById('lbl_breadcrumb');
$lbl_breadcrumb->setText('<p><a href="' . ConfigurationManager::get('DIR_WS_ADMIN') . 'appbuilder/">Apps</a> &raquo; ' . $app_struct->name . ' &raquo; <a href="' . ConfigurationManager::get('DIR_WS_ADMIN') . 'appbuilder/tables/?aid=' . $app_struct->id . '">Tables</a> &raquo; ' . $table_struct->friendly_name . '</p>');

if (Page::isPostBack()) {
	$relationship_type = Page::get('relationship_type');
	$table2 = Page::get('table2');
	
	if (empty($relationship_type))	ErrorManager::addError('Please select a relationship type.');
	if (empty($table2))		ErrorManager::addError('Please select a table to relate with.');
	if (!ErrorManager::anyDisplayErrors()) {
		PvtTableLogic::createRelationship($table, $table2, $relationship_type);
	}
}

$rs_relationships = PvtTableLogic::getTableRelationshipsByTable($table);

$app_tables = PvtTableLogic::getTablesByAppId($app_id);
$table_choices = new MultipleChoiceOptionCollection();
$relationship_choices = new MultipleChoiceOptionCollection();
$relationship_choices->addChoice('1:n', 'One-to-Many');
$relationship_choices->addChoice('n:1', 'Many-to-One');

$total_tables = 0;
while ($app_table = $app_tables->getNext()) {
	if ($app_table->name != $table) {
		$total_tables ++;
		$table_choices->addChoice($app_table->name, $app_table->friendly_name);
	}
}

if ($total_tables == 0) {
	ErrorManager::addError('There must be at least one other table to create a relationship with.');
}

$frm_relationships = &Page::getControlById('frm_relationships');

$frm_relationships->addElement( new HiddenElement('aid', $app_id) );
$frm_relationships->addElement( new HiddenElement('table', $table) );
$frm_relationships->addElement( new ReadOnlyElement('Base Table', $table_struct->friendly_name) );

$cbo_relationship_types = new SelectInputElement('Relationship Type', 'relationship_type');
$cbo_relationship_types->setChoices($relationship_choices);
$frm_relationships->addElement( $cbo_relationship_types );

$cbo_relationship_types = new SelectInputElement('With Table', 'table2');
$cbo_relationship_types->setChoices($table_choices);
$frm_relationships->addElement( $cbo_relationship_types );

$frm_relationships->addElement( new SubmitActionElement('Add Relationship') );

#$dl_fields = &Page::getControlById('dg_fields');
#$dl_fields->setData($fields);

$dg_relationships = &Page::getControlById('dg_relationships');
if ($rs_relationships->getCount() > 0) {
	$dg_relationships->setData($rs_relationships);
} else {
	$dg_relationships->visible(false);
}


?>