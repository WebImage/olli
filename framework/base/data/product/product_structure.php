<?php
/**
 * Data structure for Products 
 * 
 * @author Robert Jones II <support@corporatewebimage.com>
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (10/01/2007), Athena_v1.0
 */
class ProductStruct {
	var $code, $created, $created_by, $description, $enable, $id, $is_inherited, $manufacturer_id, $meta_class_id, $extendable_id, $name, $template_id, $updated, $updated_by;
	var $table_name; // MetaClass
	var $price; // Sku
}

?>