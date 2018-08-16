<?php
/**
 * DataAccessObject for Offices
 * 
 * @author Robert Jones II <support@corporatewebimage.com>
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (10/01/2007), Athena_v1.0
 */

// Load required data structures
FrameworkManager::loadStruct('office');

class OfficeDAO extends DataAccessObject {
	var $modelName = 'OfficeStruct';
	var $primaryKey = 'id';
	var $updateFields = array('address1', 'addres2', 'city', 'company', 'contact', 'country_id', 'created', 'created_by', 'email', 'fax', 'is_active', 'is_public', 'is_warehouse', 'name', 'phone1', 'state_province_id', 'updated', 'updated_by', 'zip');
	function __construct() {
		$this->tableName = DatabaseManager::getTable('offices');
	}
	function getOfficeById($id) {
		$sql_select = "
			SELECT 
				office.*,
				states.name AS state, states.name AS state_province_name, states.abbrev AS state_province_abbrev,
				country.name AS country_name, country.iso_code_2 AS country_iso_code_2, country.iso_code_3 AS country_iso_code_3
			FROM `" . $this->tableName . "` office
				LEFT JOIN " . DatabaseManager::getTable('state_provinces') . " states ON states.id = office.state_province_id
				LEFT JOIN `" . DatabaseManager::getTable('countries') . "` country ON country.id = office.country_id
			WHERE office.id = '" . $this->safeString($id) . "'";
		$office = $this->selectQuery($sql_select, $this->modelName);
		return $office->getAt(0);
	}
	function getAllWarehouses() {
		$sql_select = "
			SELECT 
				warehouses.*,
				states.name AS state, states.name AS state_province_name, states.abbrev AS state_province_abbrev,
				country.name AS country_name, country.iso_code_2 AS country_iso_code_2, country.iso_code_3 AS country_iso_code_3
			FROM `" . $this->tableName . "` warehouses
				LEFT JOIN `" . DatabaseManager::getTable('state_provinces') . "` states ON states.id = warehouses.state_province_id
				LEFT JOIN `" . DatabaseManager::getTable('countries') . "` country ON country.id = warehouses.country_id
			WHERE warehouses.is_warehouse = 1
			ORDER BY warehouses.name";
		return $this->selectQuery($sql_select, $this->modelName);
	}
}

?>