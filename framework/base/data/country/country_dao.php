<?php
/**
 * DataAccessObject for Countries
 * 
 * @author Robert Jones II <support@corporatewebimage.com>
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (10/01/2007), Athena_v1.0
 */

// Load required data structures
FrameworkManager::loadStruct('country');

class CountryDAO extends DataAccessObject {
	var $modelName = 'CountryStruct';
	var $primaryKey = 'id';
	var $updateFields = array('created', 'created_by', 'enable', 'iso_code_2', 'iso_code_3', 'name', 'sortorder', 'updated', 'updated_by');
	function __construct() {
		$this->tableName = DatabaseManager::getTable('countries');
	}
	function getCountries() {
		$sql_select = "
			SELECT *
			FROM " . $this->tableName . "
			WHERE enable = 1
			ORDER BY sortorder, name";
		return $this->selectQuery($sql_select);
	}
	function getAllCountries() {
		$sql_select = "
			SELECT *
			FROM " . $this->tableName . "
			ORDER BY sortorder, name";
		return $this->selectQuery($sql_select);
	}
}

?>