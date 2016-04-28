<?php

/**
 * DataAccessObject for PvtFormFields
 * 
 * @author Robert Jones II 
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (05/05/2009), Athena_v1.0
 */

// Load required data structures
FrameworkManager::loadStruct('pvtformfield');

class PvtFormFieldDAO extends DataAccessObject {
	var $modelName = 'PvtFormFieldStruct';
	var $updateFields = array('label','sortorder');
	var $primaryKey = array('form_id', 'field_name');
	
	function PvtFormFieldDAO() {
		$this->tableName = DatabaseManager::getTable('pvt_form_fields');
		$this->setForceInsert(true);
	}
	
	function getFormFieldsByFormId($form_id) {
		$sql_select = "
			SELECT
				form_fields.*,
				table_fields.choice_type AS table_field_choice_type, table_fields.choices AS table_field_choices, table_fields.label AS table_field_label,
				field_types.element_class AS field_type_element_class
			FROM " . $this->tableName . " form_fields
				INNER JOIN " . DatabaseManager::getTable('pvt_forms') . " forms ON form_fields.form_id = forms.id
				INNER JOIN " . DatabaseManager::getTable('pvt_table_fields') . " table_fields ON table_fields.`table` = forms.`table` AND table_fields.name = form_fields.field_name
				INNER JOIN " . DatabaseManager::getTable('pvt_field_types') . " field_types ON field_types.`key` = table_fields.field_type
			WHERE form_fields.form_id = '" . $this->safeString($form_id) . "'
			ORDER BY form_fields.sortorder";
		return $this->selectQuery($sql_select, $this->modelName);
	}
	
	function deleteFormFieldsByFormId($form_id) {
		return $this->commandQuery("DELETE FROM " . $this->tableName . " WHERE `form_id` = '" . $this->safeString($form_id) . "'");
	}
	
}

?>