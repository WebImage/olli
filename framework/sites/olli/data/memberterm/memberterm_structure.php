<?php

/**
 * Data structure for MemberTerm
 * 
 * @author Robert Jones II 
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (06/12/2009), Athena_v1.0
 */

class MemberTermStruct {
	var $created, $created_by, $membership_id, $note, $order_sku_id, $term_id, $updated, $updated_by;
	// Optional:
	var $sku_id; // OrderSku
	var $sku_name; // Sku
	var $term_name, $academic_year; // Term
	var $product_name; // Product
}

?>