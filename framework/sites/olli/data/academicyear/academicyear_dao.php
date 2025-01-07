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

	function __construct() {
		$this->tableName = DatabaseManager::getTable('academic_years');
	}

	function getAllAcademicYears() {
		$sql_select = "
			SELECT enable, name
			FROM `" . $this->tableName . "`
			ORDER BY name DESC";
		return $this->selectQuery($sql_select, $this->modelName);
	}

	function getAcademicYears() {
		$sql_select = "
			SELECT enable, name
			FROM `" . $this->tableName . "`
			WHERE enable = 1
			ORDER BY name DESC";
		return $this->selectQuery($sql_select, $this->modelName);
	}

	public function setActiveStatus(AcademicYearStruct $year, int $status)
	{
		$sql_update = "
			UPDATE `" . $this->tableName . "`
			SET enable = " . $status . "
			WHERE name = '" . $this->safeString($year->name) . "'";
//echo $sql_update . '<br/>' . PHP_EOL;die(__FILE__ . ':' . __LINE__ . '<br />' . PHP_EOL);
		return $this->commandQuery($sql_update);
	}
}