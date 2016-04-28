<?php
/**
 * DataAccessObject for ShippingOptions
 * 
 * @author Robert Jones II <support@corporatewebimage.com>
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (10/01/2007), Athena_v1.0
 */

// Load required data structures
FrameworkManager::loadStruct('store');

class ShippingOptionDAO extends DataAccessObject {
	var $modelName = 'ShippingOptionStruct';
	var $updateFields = array('created', 'created_by', 'enable', 'file_key', 'name', 'system_key', 'sortorder', 'updated', 'updated_by');
	
	function ShippingOptionDAO() {
		$this->tableName = DatabaseManager::getTable('shipping_options');
	}
	
	function getShippingOptions() {
		$sql_select = "
			SELECT *
			FROM " . $this->tableName . "
			WHERE enable = 1";
		return $this->selectQuery($sql_select, $this->modelName);
	}
	
	function getShippingOptionsByPackageIds($ids_array) {
		if (is_array($ids_array) && count($ids_array) > 0) {
			foreach($ids_array as $id) {
				if (!is_numeric($id)) return false;
			}
			$sql_select = "
				SELECT 
					sm.base_price, sm.friendly_name, sm.id AS shipping_method_id, sm.name AS shipping_method_name,
					so.id AS shipping_option_id, so.file_key AS shipping_option_file_key, so.name AS shipping_option_name, so.system_key AS shipping_option_system_key
				FROM " . DatabaseManager::getTable('shipping_methods') . " sm 
					INNER JOIN " . $this->tableName . " so ON so.id = sm.shipping_option_id 
				WHERE (
					SELECT COUNT(*)
					FROM " . DatabaseManager::getTable('shipping_packages'). " sp
					WHERE 
						sp.shipping_option_id = so.id AND 
						sp.package_id IN (" . implode(', ', $ids_array) . ")
					) = '" . count($ids_array) . "'";

			return $this->selectQuery($sql_select, 'ShippingOptionShippingMethod');
		} else return false;
			
	}
}

?>