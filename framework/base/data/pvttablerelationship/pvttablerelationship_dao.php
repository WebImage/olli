<?php

/**
 * DataAccessObject for PvtTableRelationships
 * 
 * @author Robert Jones II 
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (05/06/2009), Athena_v1.0
 */

// Load required data structures
FrameworkManager::loadStruct('pvttablerelationship');

class PvtTableRelationshipDAO extends DataAccessObject {
	var $modelName = 'PvtTableRelationshipStruct';
	var $updateFields = array('table1','table1_key','table2','table2_key','type');
	var $primaryKey = '';
	function PvtTableRelationshipDAO() {
		$this->tableName = DatabaseManager::getTable('pvt_table_relationships');
		$this->setForceInsert(true);
	}
	
	function getTableRelationshipsByTable($table, $table2=null) {
		$safe_table = $this->safeString($table);
		$sql_query = "
			SELECT 
				relationship.*,
				table_1.friendly_name AS table1_friendly_name, table_1.instance_name AS table1_instance_name,
				table_2.friendly_name AS table2_friendly_name, table_2.instance_name AS table2_instance_name
			FROM " . $this->tableName . " relationship
				LEFT JOIN " . DatabaseManager::getTable('pvt_tables') . " AS table_1 ON table_1.name = relationship.table1
				LEFT JOIN " . DatabaseManager::getTable('pvt_tables') . " AS table_2 ON table_2.name = relationship.table2";
		if (is_null($table2)) {
			$sql_query .= "
			WHERE 
				relationship.table1 = '" . $safe_table . "' OR 
				relationship.table2 = '" . $safe_table . "'";
		} else {
			// Check only for relationships between two existing tables
			$safe_table2 = $this->safeString($table2);
			$sql_query .= "
			WHERE
				(relationship.table1 = '" . $safe_table . "' AND relationship.table2 = '" . $safe_table2 . "') OR
				(relationship.table1 = '" . $safe_table2 . "' AND relationship.table2 = '" . $safe_table . "')";
		}

		return $this->selectQuery($sql_query);
	}
}

?>