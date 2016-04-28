<?php

FrameworkManager::loadLibrary('formbuilder');
FrameworkManager::loadLogic('pvttable');
FrameworkManager::loadLogic('pvtform');
FrameworkManager::loadStruct('pvtformfield');

$app_id = Page::get('aid');
$table = Page::get('table');
$form_id = Page::get('formid');

$num_field_increment = 10;
$num_fields = Page::get('numfields', $num_field_increment); // Total number of fields to display
if (!is_numeric($num_fields)) $num_field_increment;

// Make sure proper variables are set
if (empty($app_id) || empty($table)) Page::redirect(ConfigurationManager::get('DIR_WS_ADMIN') . 'appbuilder/');

$app_struct = PvtTableLogic::getAppById($app_id);
$table_struct = PvtTableLogic::getTableByName($table);
$form_struct = PvtFormLogic::getFormById($form_id);

// Breadcrumb
$lbl_breadcrumb = &Page::getControlById('lbl_breadcrumb');
$lbl_breadcrumb->setText('<p><a href="' . ConfigurationManager::get('DIR_WS_ADMIN') . 'appbuilder/">Apps</a> &raquo; ' . $app_struct->name . ' &raquo; <a href="' . ConfigurationManager::get('DIR_WS_ADMIN') . 'appbuilder/tables/?aid=' . $app_struct->id . '">Tables</a> &raquo; ' . $table_struct->friendly_name . ' &raquo; <a href="' . ConfigurationManager::get('DIR_WS_ADMIN') . 'appbuilder/tables/forms.html?aid=' . $app_struct->id . '&table=' . $table . '">Forms</a> &raquo; <a href="' . ConfigurationManager::get('DIR_WS_ADMIN') . 'appbuilder/tables/editform.html?aid=' . $app_struct->id . '&table=' . $table . '&formid=' . $form_id . '">' . $form_struct->name . '</a></p>');

if (Page::isPostBack()) {
	$sort_order = 0;
	
	PvtFormLogic::deleteFormFieldsByFormId($form_id);
	
	for($i=1; $i <= $num_fields; $i++) {
		if ($form_field = Page::get('formfield'.$i)) {			
			if (!empty($form_field)) {
				$sort_order++;
				
				$form_field_struct= new PvtFormFieldStruct();
				$form_field_struct->field_name = $form_field;
				$form_field_struct->form_id = $form_id;
				$form_field_struct->sortorder = $sort_order;
				
				PvtFormLogic::saveFormField($form_field_struct);
				
				if ($i == ($num_fields-1)) {
					$num_fields += $num_field_increment;
				}
			}
		}
	}
	NotificationManager::addMessage('Form fields saved.');
	#$num_fields = 20;
} else {
	$form_fields = PvtFormLogic::getFormFieldsByFormId($form_id);
	$max_sortorder = 0;
	while ($form_field = $form_fields->getNext()) {
		Page::set('formfield'.$form_field->sortorder, $form_field->field_name);
		if ($form_field->sortorder > $max_sortorder) $max_sortorder = $form_field->sortorder;
	}
	if ($max_sortorder > $num_fields) $num_fields = $max_sortorder + $num_field_increment;
}

$fields = PvtTableLogic::getTableFieldsByTable($table);

/** 
 * Separate built-in fields from custom table fields 
 * so that they can be grouped in the outputted select/combo box
 */
$builtin_fields = array();
$table_fields = array();

while ($field = $fields->getNext()) {

	if ($field->is_builtin == 1) {
		//$builtin_fields[$field->table . '|' . $field->name] = $field->label;
		$builtin_fields[$field->name] = $field->label;
	} else {
		//$table_fields[$field->table . '|' . $field->name] = $field->label;
		$table_fields[$field->name] = $field->label;
	}
}

/**
 * Create form field options
 */
$cbo_results = new MultipleChoiceOptionCollection();
$cbo_results->addChoice('', '-- Select Field --');
$cbo_results->addChoice('TX', 'Text');
$cbo_results->addChoice('SH', 'Section Heading');
$cbo_results->addChoice('', '--------------');
foreach($table_fields as $table_field=>$label) {
	$cbo_results->addChoice($table_field, $label);
}
$cbo_results->addChoice('', '--------------');
foreach($builtin_fields as $table_field=>$label) {
	$cbo_results->addChoice($table_field, $label);
}

/**
 * Build Form
 */

#$frm_fields = &Page::getControlById('frm_fields');
#$frm_fields = new FormElementContainer();

#$frm_fields->addElement( new HiddenElement('formid', $form_id) );
#$frm_fields->addElement( new HiddenElement('numfields', $num_fields) );

$field_formid = new HiddenElement('formid', $form_id);
$field_numfields = new HiddenElement('numfields', $num_fields);

$hidden_fields = &Page::getControlById('hidden_fields');
$hidden_fields->setText( $field_formid->render() . $field_numfields->render() );

$dl_fields = &Page::getControlById('dl_fields');
$rs_fields = new ResultSet();

/**
 * Add elements to field
 */
for ($i = 1; $i <= $num_fields; $i++) {
	$cbo_fields = new SelectInputElement( null , 'formfield'.$i);
	$cbo_fields->setChoices($cbo_results);
	
	$temp = new stdClass();
	$temp->field = $cbo_fields->render();
	$rs_fields->add($temp);
	#$frm_fields->addElement($cbo_fields);
}

$dl_fields->setData($rs_fields);
#$frm_fields->addElement( new SubmitActionElement('Submit') );

?>