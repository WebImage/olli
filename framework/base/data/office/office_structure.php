<?php
/**
 * Data structure for Offices 
 * 
 * @author Robert Jones II <support@corporatewebimage.com>
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (10/01/2007), Athena_v1.0
 */
class OfficeStruct {
	var $address1, $address2, $city, $company, $contact, $country_id, $created, $created_by, $email, $fax, $id, $is_active, $is_public, $is_warehouse, $name, $phone1, $site_id, $state_province_id, $updated, $updated_by, $zip;
	var $state;
	var $state_province_name, $state_province_abbrev;
	var $country_iso_code_2, $country_iso_code_3, $country_name;
}

?>