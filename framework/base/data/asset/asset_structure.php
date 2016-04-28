<?php
/**
 * Data structure for Assets
 * 
 * @author Robert Jones II <support@corporatewebimage.com>
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (10/01/2007), Athena_v1.0
 */
class AssetStruct {
	var $asset_type_id, $caption, $category_id, $config, $created, $created_by, $description, $display_date, $file_src, $height, $id, $manageable, $options, $original_file_name, $type_id, $updated, $updated_by, $width;
	var $category_name; // AssetCategory
	var $asset_type_name; // AssetType
}

?>