<?php

FrameworkManager::loadLibrary('tablebuilder');
FrameworkManager::loadLogic('pvttable');
FrameworkManager::loadStruct('pvttablefield');

$total_fields = 20;

$app_id = Page::get('aid');
$table = Page::get('table');

if (empty($app_id)) die('aid is missing');
if (empty($table)) die('table is missing');

if (Page::isPostBack()) {
	$save_fields = array();
	/**
	 * Iterate through each of the fields
	 */
	for ($i=1; $i <= $total_fields; $i++) {
		$newfield = Page::get('newfield' . $i);
		$newfieldtype = Page::get('newfieldtype' . $i);
		/**
		 * Make sure field is valid
		 */
		if (!empty($newfield)) {
			// Make sure field has a type
			if (empty($newfieldtype)) {
				ErrorManager::addError('Please select a field type for all fields.');
				break;
			} else {
				$save_field = new PvtTableFieldStruct('');
				$save_field->field_type = $newfieldtype;
				$save_field->label = $newfield;
				$save_field->required = Page::get('newfieldrequired' . $i, 0);
				$save_field->table = $table;
				array_push($save_fields, $save_field);
			}
		}
	}

	if (!ErrorManager::anyDisplayErrors() && count($save_fields) > 0) {
		foreach($save_fields as $save_field) {
			PvtTableLogic::saveTableField($save_field);
		}
		Page::redirect('fields.html?aid=' . $app_id . '&table=' . $table);
	}
}

$rs_field_types = PvtTableLogic::getFieldTypes();

for ($i=1; $i <= $total_fields; $i++) {
	$cbo_field_types = &Page::getControlById('newfieldtype' . $i);
	$cbo_field_types->setData($rs_field_types);
}

?>