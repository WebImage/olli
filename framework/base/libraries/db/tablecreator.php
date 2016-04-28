<?php

interface CWI_DB_ITableCreator {
	function __construct($model);
	public function getModel();
	public function tableExists($table_name);
	public function createTable($table_name);
	public function updateTable($table_name);
}
class CWI_DB_MySqlTableCreator implements CWI_DB_ITableCreator {
	var $model;
	function __construct($model) {
		$this->model = $model;
	}
	public function getModel() {
		if (empty($this->model)) throw new Exception('Model not defined.');
		return $this->model;
	}
	
	public function updateTable($table_name) {
	}
	/**
	 * @return boolean whether or not the table exists
	 */
	public function tableExists($table_name) {
		$model = $this->getModel();
		
		// Data Access Object
		$dao = new DataAccessObject();
		$dao->setCacheResults(false);
		return $dao->tableExists($table_name);
	}
	public function createTable($table_name) {
		$model = $this->model;

		$fields = $model->getFields();
		$primary_keys = array();
		$sql_fields = array();
		$sql = 'CREATE TABLE `' . $table_name . '`';

		foreach($fields as $field) {
			$field_size = $field->getSize();
			$field_scale = $field->getScale();
			$field_default = $field->getDefault();
			
			$field_sql = '`' . $field->getName() . '` ' . strtoupper($field->getType());
			
			if (!empty($field_size)) {
				if (!is_numeric($field_size)) throw new Exception('Unable to create table: ' . $table_name . ' because `' . $field->getName() . '`\'s size was not numeric: ' . $field_size);
				$field_sql .= '(';
				$field_sql .= $field_size;
				if (!empty($field_scale)) {
					if (!is_numeric($field_scale)) throw new Exception('Unable to create table: ' . $table_name . ' because `' . $field->getName() . '`\ scale was not numeric: ' . $field_scale);
					if ($field_scale > $field_size) throw new Exception('Unable to create table: ' . $table_name . ' because `' . $field->getName() . '\ scale ('.$field_scale.') was larger than its size('.$field_size.').');
					$field_sql .= ', ' . $field_scale;
				}
				$field_sql .= ')';
			}
			
			if ($field->isRequired()) $field_sql .= ' NOT NULL';
			if ($field->isAutoIncrement()) $field_sql .= ' AUTO_INCREMENT';
			if (!empty($field_default)) {
				if (!is_numeric($field_default)) $field_default = "'" . $field_default . "'";
				$field_sql .= ' DEFAULT ' . $field_default;
			}
			if ($field->isPrimaryKey()) array_push($primary_keys, '`' . $field->getName() . '`');
			array_push($sql_fields, $field_sql);
		}
		$sql .= ' (' . implode(',', $sql_fields);
		if (count($primary_keys) > 0) $sql .= ', PRIMARY KEY (' . implode(',', $primary_keys) . ')';
		$sql .= ')';
		
		// Data Access Object
		$dao = new DataAccessObject();
		
		if (!$dao->commandQuery($sql)) {
			if ($dao->anyErrors()) {
				$errors = $dao->getErrors();
				$reason = implode('  ', $errors);
				throw new Exception('Unable to create table: ' . $table_name . '.  Reason: ' . $reason);
			} else {
				throw new Exception('Unable to create table: ' . $table_name . '.  Reason: Unknown.');
			}
		}
		
		
		return true;
		#die('getCreateTableSQL()');
	}
}

class CWI_DB_TableCreatorFactory {
	/**
	 * Create the appropriate SQL 
	 * @access static
	 */
	public function createWithModel($model) {
		if (!is_a($model, 'CWI_DB_Model')) throw new Exception('Invalid model passed to CWI_DB_TableCreatorFactory::createWithModel().');
		return new CWI_DB_MySqlTableCreator($model);
	 }
}

?>