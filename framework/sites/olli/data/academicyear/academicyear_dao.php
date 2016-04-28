<?php

/**
 * DataAccessObject for AcademicYears
 * 
 * @author Robert Jones II 
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (06/12/2009), Athena_v1.0
 */

// Load required data structures
FrameworkManager::loadStruct('academicyear');

class AcademicYearDAO extends DataAccessObject {
	var $modelName = 'AcademicYearStruct';
	var $updateFields = array('enable');
	var $primaryKey = 'name';
	function AcademicYearDAO() {
		$this->tableName = DatabaseManager::getTable('academic_years');
	}
	
	function getAllAcademicYears() {
		$sql_select = "
			SELECT enable, name
			FROM `" . $this->tableName . "`
			ORDER BY name";
		return $this->selectQuery($sql_select, $this->modelName);
	}
}

?>