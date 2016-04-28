<?php
/**
 * DataAccessObject for PvtTableFields
 * 
 * @author Robert Jones II <support@corporatewebimage.com>
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (10/01/2007), Athena_v1.0
 */

// Load required data structures
FrameworkManager::loadStruct('pvttablefield');

class PvtTableFieldDAO extends DataAccessObject {
	var $modelName = 'PvtTableFieldStruct';
	var $updateFields = array('choice_type', 'choices', 'config', 'default_value', 'field_type', 'is_builtin', 'label', 'required', 'sortorder');
	var $primaryKey = array('name', 'table');
	
	function PvtTableFieldDAO() { $this->tableName = DatabaseManager::getTable('pvt_table_fields'); }
	
	function getTableFieldByTableField($table, $field_name) {
		$sql_select = "
			SELECT 
				pvt_table_fields.*,
				pvt_field_types.data_field_class, pvt_field_types.element_class, pvt_field_types.name AS field_type_label
			FROM " . $this->tableName . " pvt_table_fields
				LEFT JOIN " . DatabaseManager::getTable('pvt_field_types') . " AS pvt_field_types ON pvt_field_types.key = pvt_table_fields.field_type
			WHERE `table` = '" . $this->safeString($table) . "' AND pvt_table_fields.`name` = '" . $this->safeString($field_name) . "'";
		$results = $this->selectQuery($sql_select, $this->modelName);
		return $results->getAt(0);
	}
	
	function getTableFieldsByTable($table) {
		$sql_select = "
			SELECT 
				pvt_table_fields.*,
				pvt_field_types.data_field_class, pvt_field_types.element_class, pvt_field_types.name AS field_type_label
			FROM " . $this->tableName . " pvt_table_fields
				LEFT JOIN " . DatabaseManager::getTable('pvt_field_types') . " AS pvt_field_types ON pvt_field_types.key = pvt_table_fields.field_type
			WHERE `table` = '" . $this->safeString($table) . "'
			ORDER BY sortorder";
		return $this->selectQuery($sql_select, $this->modelName);
	}
	
	function getNextTableFieldSortOrder($table) {
		// Get current caching status
		$caching_results = $this->isCachingResults();
		// Temporarily turn cachin off
		$this->setCacheResults(false);
		
		$sql_select = "
			SELECT MAX(sortorder) AS max_sort_order
			FROM " . $this->tableName . "
			WHERE `table` = '" . $this->safeString($table) . "'";
		$results = $this->selectQuery($sql_select, $this->modelName);
		$next_sort_order = 0;
		if ($result = $results->getAt(0)) {
			if (!empty($result->max_sort_order)) $next_sort_order = $result->max_sort_order + 1;
		}
		if (empty($next_sort_order)) $next_sort_order = 1;
		
		// Restore previous caching results
		$this->setCacheResults($caching_results);
		return $next_sort_order;
	}
}

?>