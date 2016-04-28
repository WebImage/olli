<?php

class TableBuilder {
}

class DBColumnDef {
	// Supported Data Types: TINYINT, INT, DECIMAL, VARCHAR, TEXT, DATE, DATETIME, TIME, YEAR
	private $dataType; 
	private $length; // For VARCHAR
	private $decimals; // For DECIMAL
	private $default;
	private $notNull;
	private $autoIncrement;
	// private $unsigned; // Not yet supported
	public function __construct($data_type) {
		$this->setDataType($data_type);
	}
	public function getDataType() { return strtoupper($this->dataType); }
	public function getDefault() { return $this->default; }
	public function getLength() { 
		$length = $this->length;
		if (strlen($length) == 0) $length = 0;
		return $length;
	}
	public function getDecimals() { 
		$decimals = $this->decimals;
		if (strlen($decimals) == 0) $decimals = 0;
		return $decimals;
	}
	
	public function setDataType($data_type) { $this->dataType = $data_type; }
	public function setLength($length) { $this->length = $length; }
	public function setDecimals($decimals) { $this->decimals = $decimals; }
	public function setDefault($default) { $this->default = $default; }
	
	public function isNotNull($is_not_null = null) {
		if (is_null($is_not_null)) { // Getter
			return $this->notNull;
		} else { // Setter
			if (is_bool($is_not_null)) {
				$this->notNull = $is_not_null;
			} else {
				$this->notNull = false;
			}
		}
	}
	
	public function isAutoIncrement($is_auto_increment=null) {
		if (is_null($is_auto_increment)) { // Getter
			return $this->autoIncrement;
		} else { // Setter
			if (is_bool($is_auto_increment)) {
				$this->autoIncrement = $is_auto_increment;
			} else {
				$this->autoIncrement = false;
			}
		}
	}
	
	public function getDataDefinition() {
		$data_type = $this->getDataType();
		$col_def = array($data_type);
		
		switch ($data_type) {
			case 'DECIMAL':
				$length = $this->getLength();
				$decimals = $this->getDecimals();
				
				$precision = $length + $decimals;
				$scale = $decimals;
				
				array_push($col_def, '(' . $length . ',' . $scale . ')');
				break;
			case 'VARCHAR':
				array_push($col_def, '(' . $this->getLength() . ')');
				break;
		}
		
		if ($this->isNotNull()) array_push($col_def, 'NOT NULL');
		if ($this->isAutoIncrement()) array_push($col_def, 'AUTO_INCREMENT');
		
		$default = $this->getDefault();
		if (!is_null($default)) array_push($col_def, 'DEFAULT ' . $default);
		
		return implode(' ', $col_def);
		
	}
}

class DBColumnVarcharDef extends DBColumnDef {
	function __construct($length) {
		parent::__construct('VARCHAR');
		$this->setLength($length);
	}
}


/*
	InputElement //  Low Level Input Fields
	DataField // Database
*/

#FrameworkManager::loadLibrary('tablebuilder');
class DataField {
	private $columnName;
	private $columnValues = array(); // Dynamic column values
	public function __construct($field_name=null) {
		$this->setColumnName($field_name);
	}
	public function getColumnName() { return $this->columnName; }
	public function getColumnDefs() {
		$data_column = $this->getDataColumns();
		if (is_array($data_column)) {
			$columns = array();
			foreach($data_column as $column=>$definition) {
				$columns[$this->getColumnName() . '_' . $column] = $definition;
			}
			return $columns;
		} else {
			return array($this->getColumnName() => $data_column);
		}
	}
	
	public function getConfigOptions() { return false; }
	
	public function setColumnName($name) { $this->columnName = $name; }
	
	protected function getDataColumns() { return false; }
	
	/**
	 * Determines whether this data field has option to enter multiple choices
	 * @return boolean
	 */
	public function hasOptionChoices() { return false; }
	/**
	 * Determines whether this data field has the option to require a value
	 * @return boolean
	 */
	public function hasOptionRequired() { return false; }
	/**
	 * Determines whether this data field has the option to specify a default value
	 */
	public function hasOptionDefault() { return false; }
	/**
	 * Render the input control associated with standard data entry (typically from an admin interface)
	 */
	public function renderInputControl() {
		$size = $this->getOption('size');
		$max_length = $this->getOption('maxLength');
		$init_array = array();
		if (!empty($size)) $init_array['size'] = $size;
		if (!empty($max_length)) $init_array['maxlength'] = $max_length;
		
		if ($this->getOption('readOnly') == 'y' || $this->getOption('readOnly') === true || $this->getOption('readOnly') == 1 || $this->getOption('readOnly') == 'yes') {
			$control = new LiteralControl();
			$control->setText($this->getValue());
			$control->setId($this->getName());
			return $control->render();
		} else {
			$control = new InputControl($init_array);
			$control->setType('text');
			$control->setId($this->getName());
			$control->setName($this->getFieldName());
			$control->setValue($this->getPostedValue());
			return $control->render();
		}
	}
}

class TextDataField extends DataField {
	protected function getDataColumns() {
		return new DbColumnVarcharDef(255);
	}
}
class EmailDataField extends DataField {
	protected function getDataColumns() {
		return new DBColumnVarcharDef(100);
	}	
}

class NumericDataField extends DataField {
	protected function getDataColumns() {
		return new DbColumnVarcharDef(255);
	}
	public function hasOptionChoices() { return true; }
}

class PhoneDataField extends DataField {
	protected function getDataColumns() {
		return new DbColumnVarcharDef(25);
	}
}

class WebsiteDataField extends DataField {
	protected function getDataColumns() {
		return new DbColumnVarcharDef(255);
	}
}

class FileUploadDataField extends DataField {
	protected function getDataColumns() {
		return new DbColumnDef('INT');
	}
}

class DateDataField extends DataField {
	protected function getDataColumns() {
		return new DbColumnDef('DATE');
	}
}

class TimeDataField extends DataField {
	protected function getDataColumns() {
		return new DbColumnDef('TIME');
	}
}

class DateTimeDataField extends DataField {
	protected function getDataColumns() {
		return new DbColumnDef('DATETIME');
	}
}

class TextAreaDataField extends DataField {
	protected function getDataColumns() {
		return new DbColumnDef('TEXT');
	}
}

class MultipleChoiceDataField extends DataField {
	protected function getDataColumns() {
		return new DbColumnDef('TEXT');
	}
}

class TrueFalseDataField extends DataField {
	protected function getDataColumns() {
		$def = new DbColumnDef('TINYINT');
		$def->isNotNull(true);
		$def->setDefault(0);
		return $def;
	}
}

class FullNameDataField extends DataField {
	protected function getDataColumns() {
		return array(
			'first_name' => new DBColumnVarcharDef(30),
			'last_name' => new DBColumnVarcharDef(30),
			'salutation' => new DBColumnVarcharDef(4),
			'middle_name' => new DBColumnVarcharDef(30)
		);
	}
}

class DatabaseManipulator {
	#function modifyColumnDefinition($field, $) {
	// check data types and set warnings
}
?>