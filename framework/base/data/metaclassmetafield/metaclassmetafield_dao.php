<?php
/**
 * DataAccessObject for MetaClassMetaFields
 * 
 * @author Robert Jones II <support@corporatewebimage.com>
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (10/01/2007), Athena_v1.0
 */

// Load required data structures
FrameworkManager::loadStruct('metaclassmetafield');

class MetaClassMetaFieldDAO extends DataAccessObject {
	var $modelName = 'MetaClassMetaFieldStruct';
	function MetaClassMetaFieldDAO() {
		$this->tableName = DatabaseManager::getTable('meta_classes_meta_fields');
	}
	function getMetaFieldsByMetaClassId($meta_class_id, $include_system_fields=true) {
		$sql_select = "
			SELECT 
				mcmf.meta_class_id, mcmf.meta_field_id, mcmf.sortorder, 
				mf.allow_nulls, allow_search, mf.data_type_id, mf.description, mf.friendly_name, mf.length, mf.name, mf.save_history, mf.store_id, mf.system_meta_class_id
			FROM " . $this->tableName . " mcmf
				INNER JOIN " . DatabaseManager::getTable('meta_fields') . " mf ON mf.id = mcmf.meta_field_id
			WHERE mcmf.meta_class_id = '" . $meta_class_id . "'";
		if (!$include_system_fields) {
			$sql_select .= " AND mf.system_meta_class_id = 0";
		}
		$sql_select .= "
			ORDER BY mcmf.sortorder";
		return $this->selectQuery($sql_select);
	}
	
	function resetMetaClassFields($meta_class_id) {
		// Only delete non-system meta fields
		$sql_delete = "DELETE FROM " . $this->tableName . " WHERE meta_class_id = '" . $meta_class_id . "' AND
				(
					(SELECT system_meta_class_id FROM " . DatabaseManager::getTable('meta_fields') . " WHERE id = " . $this->tableName . ".meta_field_id) = 0
				)";
		$this->commandQuery($sql_delete);
	}
	
	function saveMetaClassMetaField($meta_class_meta_field_struct) {
		$sortorder = is_numeric($meta_class_meta_field_struct->sortorder) ? $meta_class_meta_field_struct->sortorder : 0;
		$sql_insert = "INSERT INTO  " . $this->tableName . " (meta_class_id, meta_field_id, sortorder) 
		VALUES ('" . $meta_class_meta_field_struct->meta_class_id . "', '" . $meta_class_meta_field_struct->meta_field_id . "', " . $sortorder  . ")";

		$this->commandQuery($sql_insert);
	}
}