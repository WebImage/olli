<?php
/**
 * DataAccessObject for Skus
 * 
 * @author Robert Jones II <support@corporatewebimage.com>
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (10/01/2007), Athena_v1.0
 */

// Load required data structures
FrameworkManager::loadStruct('sku');

class SkuDAO extends DataAccessObject {
	var $modelName = 'SkuStruct';
	var $primaryKey = 'id';
	var $updateFields = array('code', 'created', 'created_by', 'cycle_length', 'cycle_mode', 'currency_id', 'description', 'enable', 'extendable_id', 'license_agreement_id', 'max_cycles_count', 'meta_class_id', 'name', 'out_of_stock_visible', 'package_id', 'price', 'product_id', 'reorder_min_qty', 'reserve_qty', 'ship_enabled', 'sku_template_id', 'sku_type', 'sn_package_id', 'sortorder', 'stock_qty', 'tax_category_id', 'updated', 'updated_by', 'visible', 'warehouse_id', 'weight');
	
	function __construct() {
		$this->tableName = DatabaseManager::getTable('skus');
	}
	
	function getSkusByProductId($product_id, $include_invisible=false) {
		$sql_select = " 
			SELECT *
			FROM " . $this->tableName . "
			WHERE enable=1 AND product_id = '" . $this->safeString($product_id) . "'";
		if (!$include_invisible) $sql_select .= " AND visible=1";
		return $this->selectQuery($sql_select, $this->modelName);
	}
	
	function getSkuByCode($code) {
		$sql_select = " 
			SELECT *
			FROM " . $this->tableName . "
			WHERE code =  '" . $this->safeString($code) . "'";
		return $this->selectQuery($sql_select, $this->modelName)->getAt(0);
	}
	
	function getSkuBySku($sku) {
		$sql_select = " 
			SELECT *
			FROM " . $this->tableName . "
			WHERE code = '" . $this->safeString($sku) . "'";
		$query = $this->selectQuery($sql_select, $this->modelName);
		return $query->getAt(0);
	}
}

?>