<?php

FrameworkManager::loadLibrary('db.model');
FrameworkManager::loadLibrary('db.modelfield');
FrameworkManager::loadLibrary('db.modelindex');
FrameworkManager::loadLibrary('db.modelindexfield');
class CWI_DB_DatabaseHelper {
	
	public function createModelFromTable($table_name) {
		$model = new CWI_DB_Model();
		$model->setTableName($table_name);
		if ($table_key = DatabaseManager::getTableKey($table_name)) {
			$model->setName($table_key);
		} else { // Have to default to something, so we'll use the table name
			$model->setName($table_name);
		}
		$dao = new DataAccessObject();
		
		// Columns
		$sql_select = "SHOW COLUMNS FROM `" . $table_name . "`";
		$rows = $dao->selectQuery($sql_select);
		
		if ($rows->getCount() == 0) throw new Exception ('Unknown table');
		
		while ($row = $rows->getNext()) {
			$model_field = new CWI_DB_ModelField();
			$model_field->setName($row->Field);
			
			$type = strtolower($row->Type);
			
			if (preg_match('/(.+)\(([0-9]+) *,([0-9]+)\)/', $type, $matches)) { // Probably decimal
				$model_field->setType($matches[1]);
				$model_field->setSize($matches[2]);
				$model_field->setScale($matches[3]);
			} else if (preg_match('/(.+)\(([0-9]+)\)/', $type, $matches)) { // Probably int or varchar
				$model_field->setType($matches[1]);
				$model_field->setSize($matches[2]);
			} else {
				$model_field->setType($type);
			}
			
			if (isset($row->Null) && strtolower($row->Null) != 'yes') {
				$model_field->setRequired(true);
			}
			
			if (isset($row->Default) && !empty($row->Default)) {
				$model_field->setDefault($row->Default);
			}
			
			if (isset($row->Key) && $row->Key == 'PRI') {
				$model_field->setPrimaryKey(true);
			}
			
			if (isset($row->Extra) && !empty($row->Extra)) {
				$extra_values = explode(' ', strtolower($row->Extra));
				if (in_array('auto_increment', $extra_values)) {
					$model_field->setAutoIncrement(true);
				}
			}
			$model->addField($model_field);
		}
		
		// Indexes
		$sql_select = "SHOW INDEXES FROM `" . $table_name . "`";
		$rows = $dao->selectQuery($sql_select);
		$indexes = array();
		
		while ($row = $rows->getNext()) {
			if (!isset($indexes[$row->Key_name])) $indexes[$row->Key_name] = new CWI_DB_ModelIndex($row->Key_name);
			
			$length = (isset($row->Sub_part) && !empty($row->Sub_part)) ? $row->Sub_part : null;
			
			$index_field = new CWI_DB_ModelIndexField($row->Column_name, $length);
			$indexes[$row->Key_name]->addField($index_field);
		}
		
		foreach($indexes as $index_key=>$index) {
			$model->addIndex($index);
		}
		
		return $model;
	}
	
}

?>