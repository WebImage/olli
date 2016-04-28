<?php
/**
 * DataAccessObject for OrderSkuShipment
 * 
 * @author Robert Jones II <support@corporatewebimage.com>
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (10/01/2007), Athena_v1.0
 */

// Load required data structures
FrameworkManager::loadStruct('store');

class OrderSkuShipmentDAO extends DataAccessObject {
	var $modelName = 'OrderSkuShipmentStruct';
	var $updateFields = array('created', 'created_by', 'order_shipment_id', 'order_sku_id', 'quantity', 'shipped', 'updated', 'updated_by');
	
	function OrderSkuShipmentDAO() {
		$this->tableName = DatabaseManager::getTable('order_sku_shipments');
	}
	
	function getOrderSkuShipmentsByOrderShipmentId($order_shipment_id) {
		$sql_select = "
			SELECT 	order_sku_shipments.*,
				order_skus.discount AS order_sku_discount, order_skus.name AS order_sku_name, order_skus.order_id AS order_sku_order_id, order_skus.price AS order_sku_price, order_skus.quantity AS order_sku_quantity, order_skus.total_price AS order_sku_total_price, 
				skus.code AS sku_code, skus.currency_id AS sku_currency_id, skus.cycle_length AS sku_cycle_length, skus.cycle_mode AS sku_cycle_mode, skus.description AS sku_description, skus.enable AS sku_enable, skus.id AS sku_id, skus.license_agreement_id AS sku_license_agreement_id, skus.max_cycles_count AS sku_max_cycles_count, skus.meta_class_id AS sku_meta_class_id, skus.name AS sku_name, skus.out_of_stock_visible AS sku_out_of_stock_visible, skus.package_id AS sku_package_id, skus.package_qty AS sku_package_qty, skus.price AS sku_price, skus.product_id AS sku_product_id, skus.reorder_min_qty AS sku_reorder_min_qty, skus.reserve_qty AS sku_reserve_qty, skus.ship_enabled AS sku_ship_enabled, skus.sku_template_id AS sku_sku_template_id, skus.sku_type AS sku_sku_type, skus.sn_package_id AS sku_sn_package_id, skus.sortorder AS sku_sortorder, skus.stock_qty AS sku_stock_qty, skus.tax_category_id AS sku_tax_category_id, skus.visible AS sku_visible, skus.warehouse_id AS sku_warehouse_id, skus.weight AS sku_weight,
				products.name AS product_name
			FROM " . $this->tableName . " order_sku_shipments
				LEFT JOIN " . DatabaseManager::getTable('order_skus') . " order_skus ON order_skus.id = order_sku_shipments.order_sku_id
				LEFT JOIN " . DatabaseManager::getTable('skus') . " skus ON skus.id = order_skus.sku_id
				LEFT JOIN " . DatabaseManager::getTable('products') . " products ON products.id = skus.product_id
			WHERE order_sku_shipments.order_shipment_id = '" . $this->safeString($order_shipment_id) . "'";
		return $this->selectQuery($sql_select, $this->modelName);
	}
	
}

?>