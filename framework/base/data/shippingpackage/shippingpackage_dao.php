<?php
/**
 * DataAccessObject for ShippingPackages
 * 
 * @author Robert Jones II <support@corporatewebimage.com>
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (10/01/2007), Athena_v1.0
 */

// Load required data structures
FrameworkManager::loadStruct('store');

class ShippingPackageDAO extends DataAccessObject {
	var $modelName = 'ShippingPackageStruct';
	var $updateFields = array('created', 'created_by', 'package_id', 'package_name', 'shipping_option_id', 'updated', 'updated_by');
	
	function ShippingPackageDAO() {
		$this->tableName = DatabaseManager::getTable('shipping_packages');
	}
	
	function getAllPackagesByShippingOptionId($shipping_option_id) {
		$sql_select = "
			SELECT 
				packages.height AS package_height, packages.id AS package_id, packages.length AS package_length, packages.name AS system_name, packages.width AS package_width, 
				shipping_packages.id, shipping_packages.package_name, shipping_packages.shipping_option_id
			FROM " . DatabaseManager::getTable('packages') . " as packages
				LEFT JOIN " . DatabaseManager::getTable('shipping_packages') . " shipping_packages ON (shipping_packages.package_id = packages.id AND shipping_packages.shipping_option_id = '" . $shipping_option_id . "')";
		return $this->selectQuery($sql_select);
	}
}

?>