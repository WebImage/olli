<?php

/**
 * 01/12/2010	(Robert Jones) Modified getSkusByProductId($product) to include exclude disabled skus; added $include_invisible as a second parameter to indicate whether skus should be included where visible has been set to "0" (false)
 */
FrameworkManager::loadLibrary('store');
FrameworkManager::loadDAO('product');

class ProductLogic {
	public static function getProductById($product_id) {
		$product_dao = new ProductDAO();
		$product = $product_dao->getProductById($product_id);


/*
function searchProducts() {
		$product_dao = new ProductDAO();
		$products = $product_dao->searchProducts();

		$product_collection = new ProductCollection();
		while ($product = $products->getNext()) {
			$product_base = new ProductBase($product);
						
			// Meta fields
			$owner = MetaHelper::getMetaFields($product->meta_class_id, $product->id);

			$table_name = DatabaseManager::getTable($product->table_name);
			
			$sql = "SELECT * FROM " . $table_name . " WHERE object_id = '" . $product->id . "'";

			$product_extension_dao = DataAccessObject::selectQuery($sql);
			$product_extension = $product_extension_dao->getAt(0);
			
			$table_fields = array();
			while ($field = $owner->getNext()) {
				$field_name = $field->m_field->name;
				
				if (isset($product_extension->$field_name)) $product_base->setMetaField($field_name, $product_extension->$field_name);
				else $product_base->setMetaField($field_name, null);
			}
			
			$product_collection->add($product_base);

		}
		return $product_collection;

	}
*/
		return $product;
	}
	
	public static function getProductByCode($code) {
		$product_dao = new ProductDAO();
		$product = $product_dao->getProductByCode($code);
		return $product;
	}
	
	public static function getProductBaseById($product_id) {
		if ($product = ProductLogic::getProductById($product_id)) {
			$product_base = new ProductBase($product);
			// Meta fields
			MetaHelper::extend($product->meta_class_id, $product->id, $product_base);
			return $product_base;
		} else {
			return false;
		}
	}
	public static function save($product_struct) {
		$product_dao = new ProductDAO();
		return $product_dao->save($product_struct);
	}
	
	public static function getAllProducts() {
		$product_dao = new ProductDAO();
		return $product_dao->loadAll();
	}
	
	public static function addProductToCategory($product_id, $category_id) {
		FrameworkManager::loadDAO('categorization');
		$categorization_struct = new CategorizationStruct();
		$categorization_struct->category_id = $category_id;
		$categorization_struct->object_id = $product_id;
		$categorization_struct->object_type_id = OBJECT_TYPE_PRODUCT;
		
		$categorization_dao = new CategorizationDAO();
		$categorization_dao->save($categorization_struct);
	}
	
	public static function removeProductFromCategory($product_id, $category_id) {
		$product_dao = new ProductDAO();
		$product_dao->removeProductFromCategory($product_id, $category_id);
	}
	
	public static function getProductCategoriesByProductId($product_id) {
		$product_dao = new ProductDAO();
		return $product_dao->getProductCategoriesByProductId($product_id);
	}
	
	//
	// Sku
	//
	public static function getSkusByProductId($product_id, $include_invisible=false) {
		FrameworkManager::loadDAO('sku');
		$sku_dao = new SkuDAO();
		return $sku_dao->getSkusByProductId($product_id, $include_invisible);
	}
	
	public static function saveSku($sku_struct) {
		FrameworkManager::loadDAO('sku');
		$sku_dao = new SkuDAO();
		return $sku_dao->save($sku_struct);
	}
	
	public static function getSkuById($sku_id) {
		FrameworkManager::loadDAO('sku');
		$sku_dao = new SkuDAO();
		return $sku_dao->load($sku_id);
	}
	
	public static function getSkuBySku($sku) {
		FrameworkManager::loadDAO('sku');
		$sku_dao = new SkuDAO();
		return $sku_dao->getSkuBySku($sku);
	}
	
	public static function getSkuBaseById($sku_id) {
		$sku = ProductLogic::getSkuById($sku_id);
		//$sku_base = new ProductBase($sku);
		$sku_base = new SkuBase($sku);

		// Meta fields
		// Moved to SkuBase constructor: MetaHelper::extend($sku->meta_class_id, $sku->id, $sku_base);

		return $sku_base;
	}
	
	public static function searchByStringSimple($search=null, $price_low=0, $price_high=0, $language_id=null, $page=1, $recs_per_page=10, $show_hidden=false, $sort=null, $category_id=null, $include_prod_wo_skus=false) {
		$product_type; // Int
		$price_filter; // 
	
		// Price filter
		if (is_null($price_low) && is_null($price_high)) 
			$price_filter = '';
		
		if ($price_low == 0 && $price_high == 0)
			$price_filter = '';

		if ($price_low > 0 && $price_high > 0) 
			$price_filter = ' AND (s.price BETWEEN ' . $price_low . ' AND ' . $price_high . ') ';
		else if ($price_low > 0) 
			$price_filter = ' AND (s.price >= ' . $price_low . ') ';
		else if ($price_high > 0)
			$price_filter = ' AND (s.price <= ' . $price_high . ') ';
	
		$product_type = 1;
		
		// Find out where we will start our records from
		$rec_count; // Int
		
		// Find out the first and last record we want
		$first_rec = ($page-1) * $recs_per_page; // Int
		$last_rec = ($page * $recs_per_page + 1); // Int
	
		// statement that holds category filter
		$stmt_category; //nvarchar(500)
		if (strlen($category_id) == 0) { // search within all categories
			$stmt_category = '1=1';
		} else {
			$stmt_category = 'c.category_id = ' . $category_id; //
		}
	
		//
		// Create a temp table to store the select results
		//

		$dao = new DataAccessObject();
		$dao->commandQuery("
			CREATE TEMPORARY TABLE t_product_index
			(
			    `index_id` INT NOT NULL AUTO_INCREMENT,
			    `object_id` int,
			    `rank` int,
			    `price` DECIMAL(10,2),
				    PRIMARY KEY (`index_id`)
			)");

		$stmt = '';
		$stmt2 = '';
		$stmt3 = '';
	
		$stmt = "INSERT INTO t_product_index (`object_id`, `rank`, `price`)
			SELECT 
				p.id, '100' AS rank, MIN(s.price) as sku_price
			FROM `" . DatabaseManager::getTable('products') . "` p 
				INNER JOIN `" . DatabaseManager::getTable('meta_classes') . "` mc ON mc.id = p.meta_class_id
				LEFT JOIN `" . DatabaseManager::getTable('skus') . "` s ON s.product_id = p.id 
				LEFT JOIN `" . DatabaseManager::getTable('categorization') . "` c ON c.object_id = p.id
		WHERE p.enable = 1 ";
		
		if (!$include_prod_wo_skus) {
			$stmt .= " AND s.enable = 1 AND s.visible = 1 ";
		}
		
		$stmt .= $price_filter . " AND (" . $stmt_category . ") ";

		if (!empty($search)) {
			$stmt2 = " AND 
				( (p.name LIKE '%" . $search . "%') OR
				(p.code like '%" . $search . "%') OR
				(s.name like '%" . $search . "%') OR 
				(s.code like '%" . $search . "%') OR 
				(s.description LIKE '" . $search . "') ) ";
		}
		
		$stmt3 = ' GROUP BY p.id ';
	
		$sql = $stmt . $stmt2 . $stmt3;

		$dao = new DataAccessObject();
		$query = $dao->commandQuery($sql);
		
		FrameworkManager::loadStruct('product');
		
		$sql_base_query = "
			FROM t_product_index i
				INNER JOIN " . DatabaseManager::getTable('products') . " p ON i.object_id = p.id
			WHERE 1=1";
			
		if (!$show_hidden) $sql_base_query .= " AND p.enable = 1";
		
		$sql_products = "SELECT p.*, i.price " . $sql_base_query;
		
		$data_object = new DataAccessObject();
		$data_object->paginate($page, $recs_per_page);
		$query_products = $data_object->selectQuery($sql_products, 'ProductStruct');

		$dao = new DataAccessObject();
		$dao->commandQuery("DROP TABLE IF EXISTS `t_product_index`");
		
		return $query_products;
	}
	public static function searchProducts() {
		$product_dao = new ProductDAO();
		$products = $product_dao->searchProducts();

		$product_collection = new ProductCollection();
		while ($product = $products->getNext()) {
			$product_base = new ProductBase($product);
						
			// Meta fields
			$owner = MetaHelper::getMetaFields($product->meta_class_id, $product->id);

			$table_name = DatabaseManager::getTable($product->table_name);
			
			$sql = "SELECT * FROM " . $table_name . " WHERE object_id = '" . $product->id . "'";

			$dao = new DataAccessObject();
			$product_extension_dao = $dao->selectQuery($sql);
			$product_extension = $product_extension_dao->getAt(0);
			
			$table_fields = array();
			while ($field = $owner->getNext()) {
				$field_name = $field->m_field->name;
				
				if (isset($product_extension->$field_name)) $product_base->setMetaField($field_name, $product_extension->$field_name);
				else $product_base->setMetaField($field_name, null);
			}
			
			$product_collection->add($product_base);

		}
		return $product_collection;

	}
}

?>