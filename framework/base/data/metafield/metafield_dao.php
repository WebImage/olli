<?php
/**
 * DataAccessObject for MetaFields
 * 
 * @author Robert Jones II <support@corporatewebimage.com>
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (10/01/2007), Athena_v1.0
 */

// Load required data structures
FrameworkManager::loadStruct('metafield');

class MetaFieldDAO extends DataAccessObject {
	var $primaryKey = 'id';
	var $modelName = 'MetaFieldStruct';
	var $updateFields = array('allow_nulls', 'allow_search', 'created', 'created_by', 'data_type_id', 'description', 'friendly_name', 'length', 'name', 'save_history', 'store_id', 'system_meta_class_id', 'updated', 'updated_by');
	function MetaFieldDAO() {
		$this->tableName = DatabaseManager::getTable('meta_fields');
	}
	
	function getAllNonSystemMetaFields() {
		$sql_select = "
			SELECT  *
			FROM " . $this->tableName . " 
			WHERE system_meta_class_id = 0";
		return $this->selectQuery($sql_select, $this->modelName);
	}
	
	function getFieldsByMetaClassId($meta_class_id) {
		$sql = "
			SELECT mf.* , mdt.name as data_type
			FROM `" . DatabaseManager::getTable('meta_classes_meta_fields') . "` mcmf
				INNER JOIN `" . DatabaseManager::getTable('meta_fields') . "` mf ON mf.id = mcmf.meta_field_id
				INNER JOIN `" . DatabaseManager::getTable('meta_data_types') . "` mdt ON mdt.id = mf.data_type_id
			WHERE mcmf.meta_class_id = '" . $meta_class_id . "'";
		return $this->selectQuery($sql, $this->modelName);
	}
}