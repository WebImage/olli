<?php

/**
 * Data structure for PvtTableFields 
 * 
 * @author Robert Jones II <support@corporatewebimage.com>
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (10/01/2007), Athena_v1.0
 */
 
class PvtTableFieldStruct {
	var $choice_type, $choices, $config, $default_value, $field_type, $is_builtin, $label, $name, $required, $sortorder, $table;
	// Optional
	var $data_field_class, $element_class, $field_type_label; // PvtFieldType
}

?>