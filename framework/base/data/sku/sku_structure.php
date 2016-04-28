<?php
/**
 * Data structure for Skus 
 * 
 * @author Robert Jones II <support@corporatewebimage.com>
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (10/01/2007), Athena_v1.0
 */
class SkuStruct {
	var $code, $created, $created_by, $cycle_length, $cycle_mode, $currency_id, $description, $enable, $extendable_id, $id, $license_agreement_id, $max_cycles_count, $meta_class_id, $name, $out_of_stock_visible, $package_id, $price, $product_id, $reorder_min_qty, $reserve_qty, $ship_enabled, $sku_template_id, $sku_type, $sn_package_id, $sortorder, $stock_qty, $tax_category_id, $updated, $updated_by, $visible, $warehouse_id, $weight;
	var $package_qty; // Not yet implemented, db defaults to 1 - the number of THIS sku that can fit into the package defined by $this->package_id;
}


?>