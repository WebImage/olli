<?php

/**
 * Tax Logic
 */
 
/**
 * Constants for tax basis - that is, where a taxable item should be calculated
 */
define('TAX_BASIS_SHIPPING', 1);
define('TAX_BASIS_BILLING', 2);
define('TAX_BASIS_STORE', 3);

class TaxLogic {

	// Taxes
	function getTaxById($tax_id) {
		FrameworkManager::loadDAO('tax');
		$tax_dao = new TaxDAO();
		return $tax_dao->load($tax_id);
	}
	
	function saveTax($tax_struct) {
		FrameworkManager::loadDAO('tax');
		$tax_dao = new TaxDAO();
		return $tax_dao->save($tax_struct);
	}
	
	function getAllTaxes() {
		FrameworkManager::loadDAO('tax');
		$tax_dao = new TaxDAO();
		return $tax_dao->loadAll();
	}
	
	// Tax Categories	
	function saveTaxCategory($tax_category_struct) {
		FrameworkManager::loadDAO('taxcategory');
		$tax_category_dao = new TaxCategoryDAO();
		return $tax_category_dao->save($tax_category_struct);
	}
	
	function getAllTaxCategories() {
		FrameworkManager::loadDAO('taxcategory');
		$tax_category_dao = new TaxCategoryDAO();
		return $tax_category_dao->loadAll();
	}
	
	function getTaxCategoryById($tax_category_id) {
		FrameworkManager::loadDAO('taxcategory');
		$tax_category_dao = new TaxCategoryDAO();
		return $tax_category_dao->load($tax_category_id);
	}
	
	// Tax Regions
	function getRegionById($tax_region_id) {
		FrameworkManager::loadDAO('taxregion');
		$tax_region_dao = new TaxRegionDAO();
		return $tax_region_dao->getRegionById($tax_region_id);
	}
	
	function getAllRegions() {
		FrameworkManager::loadDAO('taxregion');
		$tax_region_dao = new TaxRegionDAO();
		return $tax_region_dao->getAllRegions();
	}
	
	function saveRegion($tax_region_struct) {
		FrameworkManager::loadDAO('taxregion');
		$tax_region_dao = new TaxRegionDAO();
		return $tax_region_dao->save($tax_region_struct);
	}
	
	function deleteRegionById($region_id) {
		FrameworkManager::loadDAO('taxregion');
		$tax_region_dao = new TaxRegionDAO();
		return $tax_region_dao->delete($region_id);
	}
	
	// Tax Values
	function getValuesByCategoryId($tax_category_id) {
		FrameworkManager::loadDAO('taxvalue');
		$tax_value_dao = new TaxValueDAO();
		return $tax_value_dao->getTaxesByCategoryId($tax_category_id);
	}
	
	function getValuesByRegionId($tax_region_id) {
		FrameworkManager::loadDAO('taxvalue');
		$tax_value_dao = new TaxValueDAO();
		return $tax_value_dao->getValuesByRegionId($tax_region_id);
	}
	
	function getValueCombinationsByRegionIdAndCategoryId($tax_region_id, $tax_category_id) {
		FrameworkManager::loadDAO('taxvalue');
		$tax_value_dao = new TaxValueDAO();
		return $tax_value_dao->getValueCombinationsByRegionIdAndCategoryId($tax_region_id, $tax_category_id);
	}
	
	function getValuesByRegionIdAndCategoryId($tax_region_id, $tax_category_id) {
		FrameworkManager::loadDAO('taxvalue');
		$tax_value_dao = new TaxValueDAO();
		return $tax_value_dao->getValuesByRegionIdAndCategoryId($tax_region_id, $tax_category_id);
	}
	
	function saveValue($tax_value_struct) {
		FrameworkManager::loadDAO('taxvalue');
		$tax_value_dao = new TaxValueDAO();
		return $tax_value_dao->save($tax_value_struct);
	}
	
	function deleteValueByTaxIdAndTaxCategoryId($tax_id, $tax_category_id) {
		FrameworkManager::loadDAO('taxvalue');
		$tax_value_dao = new TaxValueDAO();
		return $tax_value_dao->deleteValueByTaxIdAndTaxCategoryId($tax_id, $tax_category_id);
	}
	
	function deleteValuesByRegionId($region_id) {
		FrameworkManager::loadDAO('taxvalue');
		$tax_value_dao = new TaxValueDAO();
		return $tax_value_dao->deleteValuesByRegionId($region_id);
	}
	
	function getTaxPercentageByCategoryIdAndRegionParams($category_id, $country_id, $state_id=null, $zip=null) {
		FrameworkManager::loadDAO('taxvalue');
		$tax_value_dao = new TaxValueDAO();
		
		$tax_value = 0;
		$values = $tax_value_dao->getValuesByCategoryIdAndRegionParams($category_id, $country_id, $state_id, $zip);

		while ($value = $values->getNext()) {
			$tax_value += $value->percentage;
		}
		return $tax_value;
	}
}

?>