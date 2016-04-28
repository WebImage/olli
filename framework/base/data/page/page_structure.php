<?php
/**
 * Data structure for Pages 
 * 
 * @author Robert Jones II <support@corporatewebimage.com>
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (10/01/2007), Athena_v1.0
 */
class PageStruct {
	var $created, $created_by, $id, $is_section, $is_secure, $meta_key, $meta_desc, $page_key, $page_left, $page_right, $page_url, $parent_id, $template_id, $title, $updated, $updated_by;
	var $template_contents, $template_src, $template_name; // Template
}

?>