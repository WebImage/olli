<?php

/**
 * Data structure for CourseMembership
 * 
 * @author Robert Jones II 
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (06/12/2009), Athena_v1.0
 */

class CourseMemberStruct {
	var $course_term_id, $dropped, $id, $member_id, $note, $order_sku_id, $register_date, $term_id;
	var $term_name, $academic_year; // Term
	var $course_name; // Course/Product
	var $email; // Membership
	var $first_name, $last_name, $phone1, $address1, $address2, $city, $state, $zip; // MemberProfile (via Membership)
	var $sku_name, $order_sku_price; // OrderSku
	var $sku_price; // Sku
	var $free_member_tuition, $free_member_fee, $exclude_free; // SkuCourse
	var $is_member; // Made up in query
}

?>