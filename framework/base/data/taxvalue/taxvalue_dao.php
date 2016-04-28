<?php
/**
 * DataAccessObject for TaxValues
 * 
 * @author Robert Jones II <support@corporatewebimage.com>
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (10/01/2007), Athena_v1.0
 */

// Load required data structures
FrameworkManager::loadStruct('store');

class TaxValueDAO extends DataAccessObject {
	var $modelName = 'TaxValueStruct';
	var $updateFields = array('basis', 'created', 'created_by', 'percentage', 'tax_id', 'tax_category_id', 'tax_region_id', 'updated', 'updated_by');
	function TaxValueDAO() {
		$this->tableName = DatabaseManager::getTable('tax_values');
	}
	
	function getTaxesByCategoryId($tax_category_id) {
		$sql_select = "
			SELECT 
				tax_values.*,
				taxes.name AS tax_name,
				tax_categories.name AS tax_category_name,
				tax_regions.zip,
				countries.id AS country_id, countries.name AS country_name,
				state_provinces.id AS state_province_id, state_provinces.name AS state_province_name
			FROM " . $this->tableName . " tax_values
				LEFT JOIN " . DatabaseManager::getTable('taxes') . " taxes ON taxes.id = tax_values.tax_id
				LEFT JOIN " . DatabaseManager::getTable('tax_categories') . " tax_categories ON tax_categories.id = tax_values.tax_category_id
				LEFT JOIN " . DatabaseManager::getTable('tax_regions') . " tax_regions ON tax_regions.id = tax_values.tax_region_id
				LEFT JOIN " . DatabaseManager::getTable('countries') . " countries ON countries.id = tax_regions.country_id
				LEFT JOIN " . DatabaseManager::getTable('state_provinces') . " state_provinces ON state_provinces.id = tax_regions.state_province_id
			WHERE tax_values.tax_category_id = '" . $tax_category_id . "'";
		return $this->selectQuery($sql_select, $this->modelName);
	}
	
	function getValuesByRegionId($tax_region_id) {
		$sql_select = "
			SELECT 
				tax_values.*,
				taxes.name AS tax_name,
				tax_categories.name AS tax_category_name,
				tax_regions.zip,
				countries.name AS country_name,
				state_provinces.name AS state_province_name
			FROM " . $this->tableName . " tax_values
				LEFT JOIN " . DatabaseManager::getTable('taxes') . " taxes ON taxes.id = tax_values.tax_id
				LEFT JOIN " . DatabaseManager::getTable('tax_categories') . " tax_categories ON tax_categories.id = tax_values.tax_category_id
				LEFT JOIN " . DatabaseManager::getTable('tax_regions') . " tax_regions ON tax_regions.id = tax_values.tax_region_id
				LEFT JOIN " . DatabaseManager::getTable('countries') . " countries ON countries.id = tax_regions.country_id
				LEFT JOIN " . DatabaseManager::getTable('state_provinces') . " state_provinces ON state_provinces.id = tax_regions.state_province_id
			WHERE tax_values.tax_region_id = '" . $tax_region_id . "'";
		return $this->selectQuery($sql_select, $this->modelName);
	}
	
	function getValueCombinationsByRegionIdAndCategoryId($tax_region_id, $tax_category_id) {
		$sql_select = "
			SELECT 
				taxes.id AS tax_id,
				taxes.name as tax_name,
				tax_values.id, tax_values.basis, COALESCE(tax_values.percentage, 0) AS percentage
			FROM `" . DatabaseManager::getTable('taxes') . "` taxes
				LEFT JOIN `" . $this->tableName . "` tax_values ON 
					tax_values.tax_id = taxes.id AND 
					tax_values.tax_region_id = '" . $this->safeString($tax_region_id) . "' AND
					tax_values.tax_category_id = '" . $this->safeString($tax_category_id) . "'";
		return $this->selectQuery($sql_select, $this->modelName);
	}
	
	function getValuesByRegionIdAndCategoryId($tax_region_id, $tax_category_id) {
		$sql_select = "
			SELECT 
				tax_values.*,
				taxes.name AS tax_name,
				tax_categories.name AS tax_category_name
			FROM " . $this->tableName . " tax_values
				LEFT JOIN " . DatabaseManager::getTable('taxes') . " taxes ON taxes.id = tax_values.tax_id
				LEFT JOIN " . DatabaseManager::getTable('tax_categories') . " tax_categories ON tax_categories.id = tax_values.tax_category_id
			WHERE
				tax_values.tax_category_id = '" . $tax_category_id . "' AND
				(tax_values.tax_region_id = '" . $tax_region_id . "' OR tax_values.tax_region_id = 0)";
		return $this->selectQuery($sql_select, $this->modelName);
	}
	
	function deleteValuesByRegionId($region_id) {
		$sql_delete = "
			DELETE FROM `" . $this->tableName . "`
			WHERE tax_region_id = '" . $this->safeString($region_id) . "'";
		return $this->commandQuery($sql_delete);
	}
	
	function deleteValueByTaxIdAndTaxCategoryId($tax_id, $tax_category_id) {
		$sql_delete = "
			DELETE 
			FROM " . $this->tableName . " 
			WHERE 
				tax_id = '" . $tax_id . "' AND 
				tax_category_id = '" . $tax_category_id . "'";
		$this->commandQuery($sql_delete);
	}
	
	function getValuesByCategoryIdAndRegionParams($category_id, $country_id, $state_id=null, $zip=null) {
		$sql_select = "
			SELECT tv.id, tv.percentage, tv.tax_id, tv.tax_category_id, tv.tax_region_id,
				countries.name AS country_name,
				state_provinces.name AS state_province_name
			FROM tax_values tv
				INNER JOIN tax_regions tr ON tr.id = tv.tax_region_id
				LEFT JOIN " . DatabaseManager::getTable('tax_regions') . " tax_regions ON tax_regions.id = tv.tax_region_id
				LEFT JOIN " . DatabaseManager::getTable('countries') . " countries ON countries.id = tax_regions.country_id
				LEFT JOIN " . DatabaseManager::getTable('state_provinces') . " state_provinces ON state_provinces.id = tax_regions.state_province_id
			WHERE
				tv.tax_category_id = '" . $category_id . "' AND
				(tr.country_id = '" . $country_id . "' OR tr.country_id = 0)";
		if (!empty($state_id)) $sql_select .= " AND (tr.state_province_id = '" . $state_id . "' OR tr.state_province_id = 0)";
		if (!empty($zip)) $sql_select .= " AND tr.zip = '" . $zip . "'";
		return $this->selectQuery($sql_select, $this->modelName);
	}
}

?>