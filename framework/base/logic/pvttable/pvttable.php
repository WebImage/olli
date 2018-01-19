<?php

FrameworkManager::loadDAO('pvtapp');
FrameworkManager::loadDAO('pvttable');
FrameworkManager::loadDAO('pvttablefield');
FrameworkManager::loadDAO('pvttablerelationship');
FrameworkManager::loadDAO('pvtfieldtype');

class PvtTableLogic {
	// Pivot Apps
	public static function getAllApps() {
		$app_dao = new PvtAppDAO();
		return $app_dao->loadAll();
	}
	public static function getAppById($id) {
		$app_dao = new PvtAppDAO();
		return $app_dao->load($id);
	}
	public static function saveApp($pvt_app_struct) {
		$app_dao = new PvtAppDAO();
		return $app_dao->save($pvt_app_struct);
	}
	
	// Pivot Tables
	public static function _generateNameFromLabel($friendly_name) {
		$name = preg_replace('/[^0-9a-z ]+/', '', strtolower($friendly_name));
		$name = preg_replace('/ {2,}/', ' ', $name);
		$name = str_replace(' ', '_', $name);
		return $name;
	}
	
	public static function getAllTables() {
		$table_dao = new PvtTableDAO();
		return $table_dao->loadAll();
	}
	public static function getTablesByAppId($app_id) {
		$table_dao = new PvtTableDAO();
		return $table_dao->getTablesByAppId($app_id);
	}
	public static function getTableByName($table_name) {
		$table_dao = new PvtTableDAO();
		return $table_dao->load($table_name);
	}
	
	// Create a real database table
	public static function _createPhysicalTable($table_name) {
		$dao = new DataAccessObject();
		$sql_command = "
			CREATE TABLE `" . $table_name . "` (
				created DATETIME,
				created_by INT,
				id INT NOT NULL AUTO_INCREMENT,
				updated DATETIME,
				updated_by INT,
				PRIMARY KEY (id)
			);";

		PvtTableLogic::_createBuiltInTableField($table_name, 'created',		'Date Created',		'DT');
		PvtTableLogic::_createBuiltInTableField($table_name, 'created_by',	'Created By',		'NM');
		PvtTableLogic::_createBuiltInTableField($table_name, 'id',		'Record ID#',		'PK');
		PvtTableLogic::_createBuiltInTableField($table_name, 'updated',		'Date Modified',	'DT');
		PvtTableLogic::_createBuiltInTableField($table_name, 'updated_by',	'Last Modified By',	'NM');

		return $dao->commandQuery($sql_command);
	}
	
	public static function _createBuiltInTableField($table, $column_name, $column_label, $field_type) {
		$table_field_struct = new PvtTableFieldStruct();
		$table_field_struct->table	= $table;
		$table_field_struct->name	= $column_name;
		$table_field_struct->field_type	= $field_type;
		$table_field_struct->label	= $column_label;
		$table_field_struct->is_builtin	= 1;
		$table_field_struct->sortorder = PvtTableLogic::getNextTableFieldSortOrder($table);
		
		$table_field_dao = new PvtTableFieldDAO();
		$table_field_dao->setForceInsert(true);
		$table_field_dao->save($table_field_struct);
	}
	
	public static function saveTable($pvt_table_struct) {
		$table_dao = new PvtTableDAO();
		$is_new_table = $table_dao->isNewRecord($pvt_table_struct);
		
		if ($is_new_table) {
			$pvt_table_struct->name = PvtTableLogic::_generateNameFromLabel($pvt_table_struct->friendly_name);
			if ($pvt_table_struct->is_managed==1) $pvt_table_struct->name = 'pvt_x_' . $pvt_table_struct->name;
			if (!$table_dao->tableExists($pvt_table_struct->name)) {
				PvtTableLogic::_createPhysicalTable($pvt_table_struct->name);
			}
			$table_dao->setForceInsert(true);
		}
		return $table_dao->save($pvt_table_struct);
	}
	
	// Pivot Table Fields
	public static function getAllTableFields() {
		$field_dao = new PvtTableFieldDAO();
		return $field_dao->loadAll();
	}
	public static function getTableFieldsByTable($table) {
		$field_dao = new PvtTableFieldDAO();
		$field_dao->setCacheResults(false);
		return $field_dao->getTableFieldsByTable($table);
	}
	public static function getTableFieldByTableField($table, $field) {
		$field_dao = new PvtTableFieldDAO();
		return $field_dao->getTableFieldByTableField($table, $field);
	}
	
	public static function resortTableFields($table) {
		$fields = PvtTableLogic::getTableFieldsByTable($table);
		$sortorder = 0;
		while ($field = $fields->getNext()) {
			$sortorder ++;
			$field->sortorder = $sortorder;
			PvtTableLogic::saveTableField($field);
		}
	}
	
	public static function getNextTableFieldSortOrder($table) {
		$field_dao = new PvtTableFieldDAO();
		$sortorder = $field_dao->getNextTableFieldSortOrder($table);
		return $sortorder;
	}
	
	public static function _createPhysicalTableColumn($table, $column_name, $column_definition) {
		$field_dao = new DataAccessObject();
		$add_after = '';
		
		// Find the alphabetical location this 
		$rs_current_fields = PvtTableLogic::getTableFieldsByTable($table);
		$current_fields = array();
		while ($struct = $rs_current_fields->getNext()) {
			array_push($current_fields, $struct->name);
		}

		array_push($current_fields, $column_name);
		sort($current_fields);
		$flipped_current_fields = array_flip($current_fields);
		$sort_location = $flipped_current_fields[$column_name];
		if ($sort_location == 0) $add_after = ' FIRST';
		else $add_after = ' AFTER `' . $current_fields[$sort_location-1] . '`';
		
		$field_dao->commandQuery('ALTER TABLE ' . $table . ' ADD COLUMN `' . $column_name . '` ' . $column_definition . $add_after);
	}

	public static function saveTableField($pvt_table_field_struct) {
		$field_dao = new PvtTableFieldDAO();
		
		$new_field = $field_dao->isNewRecord($pvt_table_field_struct);
		
		if (empty($pvt_table_field_struct->sortorder)) {
			$pvt_table_field_struct->sortorder = PvtTableLogic::getNextTableFieldSortOrder($pvt_table_field_struct->table);
		}
		if (empty($pvt_table_field_struct->name)) {
			$pvt_table_field_struct->name = PvtTableLogic::_generateNameFromLabel($pvt_table_field_struct->label);
		}

		if ($new_field) {
			$field_dao->setForceInsert(true);
			$field_type = PvtTableLogic::getFieldTypeByKey($pvt_table_field_struct->field_type);
			$table = $pvt_table_field_struct->table;
			#NOT NEEDED $sql_type = $field_type->sql_type;
			$data_field_class = $field_type->data_field_class;
			$data_field = new $data_field_class($pvt_table_field_struct->name);
			
			$database_fields = $data_field->getColumnDefs();
			
			foreach($database_fields as $database_field=>$database_definition) {
				PvtTableLogic::_createPhysicalTableColumn($table, $database_field, $database_definition->getDataDefinition());
			}
		}
		
		return $field_dao->save($pvt_table_field_struct);
	}
	
	// Pivot Field Types
	public static function getFieldTypes() {
		$pvt_field_type_dao = new PvtFieldTypeDAO();
		return $pvt_field_type_dao->getFieldTypes();
	}
	public static function getFieldTypeByKey($key) {
		$pvt_field_type_dao = new PvtFieldTypeDAO();
		return $pvt_field_type_dao->load($key);
	}
	public static function saveFieldType($pvt_field_type_struct) {
		$pvt_field_type_dao = new PvtFieldTypeDAO();
		return $pvt_field_type_dao->save($pvt_field_type_struct);
	}
	
	// Table Relationship
	public static function getAllTableRelationships() {
		$pvt_table_relationship_dao = new PvtTableRelationshipDAO();
		return $pvt_table_relationship_dao->loadAll();
	}

	public static function getTableRelationshipsByTable($table, $table2=null) {
		$pvt_table_relationship_dao = new PvtTableRelationshipDAO();
		return $pvt_table_relationship_dao->getTableRelationshipsByTable($table, $table2);
	}
	
	public static function isExistingTableRelationship($table1, $table2) {
		$pvt_table_relationship_dao = new PvtTableRelationshipDAO();
		$current_relationships = $pvt_table_relationship_dao->getTableRelationshipsByTable($table1, $table2);
		return ( $current_relationships->getCount() > 0);
	}
	
	public static function saveTableRelationship($pvt_table_relationship_struct) {
		$pvt_table_relationship_dao = new PvtTableRelationshipDAO();
		if (PvtTableLogic::isExistingTableRelationship($pvt_table_relationship_struct->table1, $pvt_table_relationship_struct->table2)) {
			return false;
		} else {
			return $pvt_table_relationship_dao->save($pvt_table_relationship_struct);
		}
	}

	public static function createRelationship($table1, $table2, $relationship_type) {
		if (empty($table1) || empty($table2) || empty($relationship_type)) return false;
		
		$pvt_table_relationship_dao = new PvtTableRelationshipDAO();
		switch ($relationship_type) {
			case '1:1':
				break;
			case '1:n': /* One-to-many */
			case 'n:1': /* Many-to-one */
				if ($relationship_type == 'n:1') { // Swap keys, because what we really want to create is a 1:n
					$temp_table = $table2;
					$table2 = $table1;
					$table1 = $temp_table;
					$relationship_type = '1:n';
				}
				
				$table1_struct = PvtTableLogic::getTableByName($table1);
				
				$foreign_key_name = $table1 . '_id';
				$foreign_key_label = $table1_struct->instance_name;
				
				FrameworkManager::loadStruct('pvttablerelationship');
				$relationship = new PvtTableRelationshipStruct();
				$relationship->table1 = $table1;
				$relationship->table1_key = 'id';
				$relationship->table2 = $table2;
				$relationship->table2_key = $foreign_key_name;
				$relationship->type = $relationship_type;
				
				PvtTableLogic::saveTableRelationship($relationship);

				// Create Physical Column
				PvtTableLogic::_createPhysicalTableColumn($relationship->table2, $foreign_key_name, 'INT');
				// Create Virtual Column
				PvtTableLogic::_createBuiltInTableField($relationship->table2, $foreign_key_name, $foreign_key_label, 'FK');
				break;
			case 'n:n':
				//INSERT INTO pvt_table_relationship VALUES('pvt_x_contacts', 'pvt_x_profiles', '1:n');
				$join_table = $table1 . '__' . $table_2;
				createTable($join_table);
				break;
		}
		return false;
	}
	public static function removeRelationship($table1, $table2) {
	}

}

?>