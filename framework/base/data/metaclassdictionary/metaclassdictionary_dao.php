<?php
/**
 * DataAccessObject for MetaClassDictionaries
 * 
 * @author Robert Jones II <support@corporatewebimage.com>
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (10/01/2007), Athena_v1.0
 */

// Load required data structures
FrameworkManager::loadStruct('metaclassdictionary');

class MetaClassDictionaryDAO extends DataAccessObject {
	var $modelName = 'MetaClassDictionaryStruct';
	var $updateFields = array();
	
	function getValuesByMetaFieldId($meta_field_id) {
		$sql_select = "
			SELECT id, meta_field_id, value, sortorder
			FROM " . DatabaseManager::getTable('meta_class_dictionaries') . "
			WHERE meta_field_id = '" . $meta_field_id . "'
			ORDER BY sortorder";
		return $this->selectQuery($sql_select, $this->modelName);
	}
}

?>