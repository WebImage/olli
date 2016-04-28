<?php
/**
 * DataAccessObject for TaxRegions
 * 
 * @author Robert Jones II <support@corporatewebimage.com>
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (10/01/2007), Athena_v1.0
 */

// Load required data structures
FrameworkManager::loadStruct('store');

class TaxRegionDAO extends DataAccessObject {
	var $modelName = 'TaxRegionStruct';
	var $updateFields = array('country_id', 'created', 'created_by', 'site_id', 'state_province_id', 'updated', 'updated_by', 'zip');
	function TaxRegionDAO() {
		$this->tableName = DatabaseManager::getTable('tax_regions');
	}
	
	function getRegionById($region_id) {
		$sql_select = "
			SELECT 
				tax_regions.country_id, tax_regions.id, tax_regions.state_province_id, tax_regions.zip,
				countries.name AS country_name,
				states.name AS state_province_name
			FROM " . $this->tableName . " tax_regions
				LEFT JOIN " . DatabaseManager::getTable('countries') . " countries ON countries.id = tax_regions.country_id
				LEFT JOIN " . DatabaseManager::getTable('state_provinces') . " states ON states.id = tax_regions.state_province_id
			WHERE tax_regions.id = '" . $this->safeString($region_id) . "'";
		$query = $this->selectQuery($sql_select, $this->modelName);
		return $query->getAt(0);
	}
	
	function getAllRegions() {
		$sql_select = "
			SELECT 
				tax_regions.country_id, tax_regions.id, tax_regions.state_province_id, tax_regions.zip,
				countries.name AS country_name,
				states.name AS state_province_name
			FROM " . $this->tableName . " tax_regions
				LEFT JOIN " . DatabaseManager::getTable('countries') . " countries ON countries.id = tax_regions.country_id
				LEFT JOIN " . DatabaseManager::getTable('state_provinces') . " states ON states.id = tax_regions.state_province_id
			ORDER BY countries.name, states.name";
		return $this->selectQuery($sql_select, $this->modelName);
	}
}

?>