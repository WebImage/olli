<?php
/**
 * Data structure for CustomerCartShipments 
 * 
 * @author Robert Jones II <support@corporatewebimage.com>
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (10/01/2007), Athena_v1.0
 */
class CustomerCartShipmentStruct {
	var $created, $created_by, $customer_id, $id, $shipping_address_id, $shipping_method_id, $updated, $updated_by;
	
	var $shipping_method_name; // ShippingMethods
	var $shipment_address1, $shipment_address2, $shipment_city, $shipment_company, $shipment_country_id, $shipment_fax, $shipment_name, $shipment_phone1, $shipment_state_province_id, $shipment_zip;// CustomerAddresses
	var $shipment_country_iso_code_2, $shipment_country_iso_code_3, $shipment_country_name; // Countries
	var $shipment_state_province_abbrev, $shipment_state_province_name; // StateProvinces

}

?>