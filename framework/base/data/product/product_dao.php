<?php
/**
 * DataAccessObject for Products
 * 
 * @author Robert Jones II <support@corporatewebimage.com>
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (10/01/2007), Athena_v1.0
 */

// Load required data structures
FrameworkManager::loadStruct('product');

class ProductDAO extends DataAccessObject {
	var $modelName = 'ProductStruct';
	var $primaryKey = 'id';
	var $updateFields = array('code', 'created', 'created_by', 'description', 'enable', 'is_inherited', 'manufacturer_id', 'meta_class_id', 'extendable_id', 'name', 'template_id', 'updated', 'updated_by');
	function __construct() {
		$this->tableName = DatabaseManager::getTable('products');
	}
	
	function getProductCategoriesByProductId($product_id) {
		FrameworkManager::loadStruct('category');
		$sql_select = "
			SELECT categories.created, categories.created_by, categories.enable, categories.id, categories.is_inherited, categories.items_per_page, categories.meta_class_id, categories.name, categories.page_url, categories.parent_id, categories.sortorder, categories.type_id, categories.updated, categories.updated_by
			FROM " . DatabaseManager::getTable('categorization') . " categorization
				LEFT JOIN " . DatabaseManager::getTable('categories') . " categories ON categories.id = categorization.category_id
			WHERE
				categorization.object_type_id = '" . OBJECT_TYPE_PRODUCT . "' AND
				categorization.object_id = '" . $product_id . "'";

		return $this->selectQuery($sql_select, 'CategoryStruct');
	}
	
	function removeProductFromCategory($product_id, $category_id) {
		$sql_delete = "
			DELETE FROM " . DatabaseManager::getTable('categorization') . " 
			WHERE 
				" . DatabaseManager::getTable('categorization') . ".object_type_id = '" . OBJECT_TYPE_PRODUCT . "' AND
				" . DatabaseManager::getTable('categorization') . ".object_id = '" . $product_id . "' AND
				" . DatabaseManager::getTable('categorization') . ".category_id = '" . $category_id . "'";
		return $this->commandQuery($sql_delete);
	}
	
	function searchProducts() {
		$products = $this->selectQuery("
			SELECT p.*, mc.table_name
			FROM " . DatabaseManager::getTable('products') . " p
				LEFT JOIN " . DatabaseManager::getTable('meta_classes') . " mc ON mc.id = p.meta_class_id", $this->modelName);
		return $products;
	}
	
	function getProductById($product_id) {
		$products = $this->selectQuery("
			SELECT 
				p.*,
				mc.table_name,
				MIN(s.price) AS sku_price
			FROM " . DatabaseManager::getTable('products') . " p
				LEFT JOIN " . DatabaseManager::getTable('meta_classes') . " mc ON mc.id = p.meta_class_id
				LEFT JOIN " . DatabaseManager::getTable('skus') . " s ON s.product_id = p.id
			WHERE p.id = '" . $product_id . "'
			GROUP BY p.id", $this->modelName);
		return $products->getAt(0);
	}
	
	function getProductByCode($code) {
		$sql_select = "
			SELECT 
				p.*,
				mc.table_name,
				MIN(s.price) AS sku_price
			FROM " . DatabaseManager::getTable('products') . " p
				LEFT JOIN " . DatabaseManager::getTable('meta_classes') . " mc ON mc.id = p.meta_class_id
				LEFT JOIN " . DatabaseManager::getTable('skus') . " s ON s.product_id = p.id
			WHERE p.code = '" . $this->safeString($code) . "'
			GROUP BY p.id";
		$products = $this->selectQuery($sql_select, $this->modelName);
		
		return $products->getAt(0);
	}
}

?>