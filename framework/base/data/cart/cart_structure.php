<?php
/**
 * Data structure for Cart 
 * 
 * @author Robert Jones II <support@corporatewebimage.com>
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (10/01/2007), Athena_v1.0
 */
class CartStruct {
	var $created, $created_by, $customer_id, $id, $quantity, $session_key, $sku_id, $updated, $updated_by;
	var $sku_name, $sku_price, $sku_tax_category_id, $sku_ship_enabled, $sku_weight, $sku_warehouse_id; // Skus
	var $product_name; // Products
	var $package_height, $package_length, $package_width; // Packages
}

?>