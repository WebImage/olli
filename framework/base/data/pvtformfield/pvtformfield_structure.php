<?php

/**
 * Data structure for PvtFormFields
 * 
 * @author Robert Jones II 
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (05/05/2009), Athena_v1.0
 */

class PvtFormFieldStruct {
	var $field_name, $form_id, $label, $sortorder;
	var $table_field_choice_type, $table_field_choices, $table_field_label; // table_fields
	var $field_type_element_class; // field_types
}

?>