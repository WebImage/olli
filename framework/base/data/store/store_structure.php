<?php
/**
 * Data structure for Categorization 
 * 
 * @author Robert Jones II <support@corporatewebimage.com>
 * @copyright Copyright (c) 2007 Corporate Web Image, Inc.
 * @package DataAccessObject
 * @version 1.0 (10/01/2007), Athena_v1.0
 */
/**
 * Data structure for Categorizations
 */
class CategorizationStruct {
	var $category_id, $created, $created_by, $id, $object_id, $object_type_id, $updated, $updated_by;
};

/**
 * Data structure for CategoryDiscounts
 */
class CategoryDiscountStruct {
	var $category_id, $created, $created_by, $discount_id, $id, $updated, $updated_by;
};

/**
 * Data structure for CategoryTemplates
 */
class CategoryTemplateStruct {
	var $created, $created_by, $id, $name, $template_url, $updated, $updated_by;
};

/**
 * Data structure for Companys
 */
class CompanyStruct {
	var $company, $created, $created_by, $id, $updated, $updated_by;
};

/**
 * Data structure for CreditCardTypes
 */
class CreditCardTypeStruct {
	var $created, $created_by, $display_name, $id, $name, $updated, $updated_by;
};

/**
 * Data structure for CrossSellings
 */
class CrossSellingStruct {
	var $created, $created_by, $id, $product_id, $related_product_id, $sortorder, $updated, $updated_by;
};

/**
 * Data structure for Currencys
 */
class CurrencyStruct {
	var $created, $created_by, $id, $name, $updated, $updated_by;
};

/**
 * Data structure for CurrencyRates
 */
class CurrencyRateStruct {
	var $average_rate, $created, $created_by, $currency_rate_date, $end_of_day_rate, $from_currency_id, $id, $to_currency_id, $updated, $updated_by;
};

/**
 * Data structure for CustomerAddresss
 */
class CustomerAddressStruct {
	var $address1, $address2, $city, $company, $country_id, $created, $created_by, $customer_id, $fax, $id, $name, $phone1, $state_province_id, $updated, $updated_by, $zip;
	
	var $country_iso_code_2, $country_iso_code_3, $country_name; // Country
	var $state_province_name, $state_province_abbrev; // State
};

/**
 * Data structure for CustomerAttributes
 */
class CustomerAttributeStruct {
	var $created, $created_by, $customer_id, $id, $key, $updated, $updated_by, $value;
};

/**
 * Data structure for CustomerDiscounts
 */
class CustomerDiscountStruct {
	var $created, $created_by, $customer_id, $discount_id, $id, $updated, $updated_by;
};

/**
 * Data structure for CustomerSessions
 */
class CustomerSessionStruct {
	var $created, $created_by, $id, $session_id, $customer_id, $last_accessed, $is_expired, $updated, $updated_by;
};

/**
 * Data structure for DiscountHistorys
 */
class DiscountHistoryStruct {
	var $amount, $created, $created_by, $customer_id, $discount_id, $id, $order_sku_id, $updated, $updated_by;
};

/**
 * Data structure for DiscountRestrictions
 */
class DiscountRestrictionStruct {
	var $coupon_code, $created, $created_by, $discount_id, $id, $limit_number, $limit_type_id, $min_items, $min_order_total, $purchase_date, $restriction_type_id, $updated, $updated_by, $within_days;
};

/**
 * Data structure for Discounts
 */
class DiscountStruct {
	var $created, $created_by, $description, $discount_type_id, $enable, $end_date, $fixed_price, $id, $name, $percentage, $quantity, $shipping_method_id, $start_date, $updated, $updated_by;
};

/**
 * Data structure for Inventorys
 */
class InventoryStruct {
	var $created, $created_by, $id, $office_id, $sku_id, $total, $updated, $updated_by;
};

/**
 * Data structure for LicenseAgreements
 */
class LicenseAgreementStruct {
	var $created, $created_by, $id, $license_text, $name, $updated, $updated_by;
};

/*
class MetaClassMetaFieldStruct {
	var $extendable_id, $extendable_field_id, $id;
}

class MetaClassDictionaryStruct {
	var $id, $meta_field_id, $value;
}
*/

/**
 * Data structure for MetaDataTypes
 */
class MetaDataTypeStruct {
	var $allow_nulls, $created, $created_by, $default_value, $id, $is_custom, $length, $name, $sql_type, $updated, $updated_by;
}

/**
 * Data structure for OrderShipments
 */
class OrderShipmentStruct {
	var $charge, $created, $created_by, $customer_address_id, $id, $order_id, $shipping_cost, $shipment_date, $shipment_details, $shipping_method_id, $shipment_status_id, $tax, $tracking_number, $updated, $updated_by;
	// Optional
	var $shipping_method_friendly_name;
	var $customer_address_address1, $customer_address_address2, $customer_address_city, $customer_address_company, $customer_address_country_id, $customer_address_customer_id, $customer_address_fax, $customer_address_name, $customer_address_phone1, $customer_address_state_province_id, $customer_address_zip; // CustomerAddress
	var $state_province_name, $state_province_abbrev; // StateProvinces
	var $country_name, $country_iso_code_2, $country_iso_code_3; // Countries
}

/**
 * Data structure for OrderSkuParameters
 */
class OrderSkuParameterStruct {
	var $created, $created_by, $id, $order_sku_id, $parameter, $updated, $updated_by, $value;
};

/**
 * Data structure for OrderSkuShipments
 */
class OrderSkuShipmentStruct {
	var $created, $created_by, $id, $order_shipment_id, $order_sku_id, $quantity, $shipped, $updated, $updated_by;
	
	/* Optional */
	var $order_shipment_charge, $order_shipment_customer_address_id, $order_shipment_order_id, $order_shipment_shipping_cost, $order_shipment_shipment_date, $order_shipment_shipment_details, $order_shipment_shipping_method_id, $order_shipment_shipment_status_id, $order_shipment_tax, $order_shipment_tracking_number; // OrderShipment
	var $customer_address_address1, $customer_address_address2, $customer_address_city, $customer_address_company, $customer_address_country_id, $customer_address_customer_id, $customer_address_fax, $customer_address_name, $customer_address_phone1, $customer_address_state_province_id, $customer_address_zip; // Customer Address
	var $state_province_name, $state_province_abbrev; // StateProvince
	var $country_name, $country_iso_code_2, $country_iso_code_3; // Country

	var $order_sku_discount, $order_sku_name, $order_sku_order_id, $order_sku_price, $order_sku_quantity, $order_sku_total_price; // OrderSku
	/**
	 * $order_sku_quantity is NOT the same thing as $quantity
	 * $order_sku_quantity is the total number of this SKU in the entire order, where as $quantity is the number of SKUs in this shipment
	 */
	var $sku_code, $sku_currency_id, $sku_cycle_length, $sku_cycle_mode, $sku_description, $sku_enable, $sku_id, $sku_license_agreement_id, $sku_max_cycles_count, $sku_meta_class_id, $sku_name, $sku_out_of_stock_visible, $sku_package_id, $sku_package_qty, $sku_price, $sku_product_id, $sku_reorder_min_qty, $sku_reserve_qty, $sku_ship_enabled, $sku_template_id, $sku_sku_type, $sku_sn_package_id, $sku_sortorder, $sku_stock_qty, $sku_tax_category_id, $sku_visible, $sku_warehouse_id, $sku_weight; // Sku
	var $product_name; // Product
};

/**
 * Data structure for OrderSkuSNs
 */
class OrderSkuSNStruct {
	var $created, $created_by, $id, $order_sku_id, $sn, $updated, $updated_by;
};

/**
 * Data structure for OrderSkus
 */
class OrderSkuStruct {
	var $created, $created_by, $discount, $id, $name, $order_id, $price, $quantity, $sku_id, $total_price, $updated, $updated_by;
	
	var $product_code, $product_name; // Product
	var $sku_code, $sku_name; // Sku 
};

/**
 * Data structure for OrderStatuss
 */
class OrderStatusStruct {
	var $created, $created_by, $enable, $friendly_name, $id, $key, $sortorder, $updated, $updated_by;
};

/**
 * Data structure for Orders
 */
class OrderStruct {
	//var $affiliate_id, $affiliate_percent, $check_number, $completed, $confirmation_code, $created, $created_by, $customer_discount, $customer_id, $email, $id, $order_status_id, $shipping_cost, $tax, $total, $updated, $updated_by;
	var $affiliate_id, $affiliate_percent, $completed, $created, $created_by, $customer_discount, $customer_id, $email, $id, $order_authorization_code, $order_status_id, $shipping_cost, $shipping_method_id, $shipping_type, $site_id, $tax, $total, $updated, $updated_by;
	
	// OrderStatus
	var $order_status;
};

/**
 * Data structure for Packages
 */
class PackageStruct {
	var $created, $created_by, $height, $id, $length, $name, $updated, $updated_by, $width;
};

/**
 * Data structure for PaymentOptions
 */
class PaymentOptionStruct {
	var $created, $created_by, $enable, $file_key, $id, $name, $use_payment_plan, $sortorder, $system_key, $updated, $updated_by;
};

/**
 * Data structure for PaymentOptionParameters
 */
class PaymentOptionParameterStruct {
	var $created, $created_by, $id, $payment_option_id, $parameter, $updated, $updated_by, $value;
};

/**
 * Base for OrderPaymentStruct; used for moving payment structures arround
 */
class PaymentStruct {
	// Core
	var $authorization_code, $charge, $created, $created_by, $customer_payment_method_id, $id, $order_id, $status, $updated, $updated_by;
	
	// Optional:
	var $bank_account_name, $bank_account_number, $bank_account_type, $bank_name, $bank_routing_number, $billing_address_id, $check_number, $credit_card_csc, $credit_card_expiration, $credit_card_name, $credit_card_number, $credit_card_type, $customer_discount, $customer_id, $license_number, $license_state, $license_dob, $payment_option_id; // CustomerPaymentMethod
	var $billing_address1, $billing_address2, $billing_city, $billing_company, $billing_country_id, $billing_fax, $billing_phone1, $billing_state_province_id, $billing_zip, $billing_name, $billing_country_iso_code_2, $billing_country_iso_code_3, $billing_country_name, $billing_state_abbrev, $billing_state_name; // CustomerAddress (Associated with BillingAddressId)
	var $customer_cart_payment_id; // CustomerCartPayment
}

/**
 * Data structure for PreGenSNs
 */
class PreGenSNStruct {
	var $created, $created_by, $id, $is_used, $sn, $sn_package_id, $updated, $updated_by;
};

/**
 * Data structure for ProductAccessorys
 */
class ProductAccessoryStruct {
	var $created, $created_by, $accessory_id, $id, $product_id, $sortorder, $updated, $updated_by;
};

/**
 * Data structure for ProductEditorialReviews
 */
class ProductEditorialReviewStruct {
	var $created, $created_by, $comments, $email, $id, $is_approved, $location, $name, $product_id, $updated, $updated_by;
};

/**
 * Data structure for ProductReviews
 */
class ProductReviewStruct {
	var $comments, $created, $created_by, $customer_id, $email, $id, $is_approved, $location, $name, $product_id, $review_rating_id, $title, $updated, $updated_by;
};

/**
 * Data structure for ProductTemplates
 *
 * May be removed, as templates have all been rolled into Tempate
 */
class ProductTemplateStruct {
	var $created, $created_by, $id, $name, $template_url, $updated, $updated_by;
};

/**
 * Data structure for RestrictionSkus
 */
class RestrictionSkuStruct {
	var $created, $created_by, $discount_restriction_id, $id, $sku_id, $updated, $updated_by;
};

/**
 * Data structure for ReviewRatings
 */
class ReviewRatingStruct {
	var $created, $created_by, $customer_id, $id, $product_id, $rating, $updated, $updated_by;
};

/**
 * Data structure for ShippingCountrys
 */
class ShippingCountryStruct {
	var $country_id, $created, $created_by, $id, $shipping_method_id, $updated, $updated_by;
};

/**
 * Data structure for ShippingMethodCases
 */
class ShippingMethodCaseStruct {
	var $charge, $created, $created_by, $id, $shipping_method_id, $total, $updated, $updated_by;
};

/**
 * Data structure for ShippingMethodParameters
 */
class ShippingMethodParameterStruct {
	var $created, $created_by, $id, $parameter, $shipping_method_id, $updated, $updated_by, $value;
};

/**
 * Data structure for ShippingMethods
 */
class ShippingMethodStruct {
	var $base_price, $created, $created_by, $deleted, $friendly_name, $id, $name, $shipping_option_id, $updated, $updated_by;
};

/**
 * Data structure for ShippingOptionParameters
 */
class ShippingOptionParameterStruct {
	var $created, $created_by, $id, $parameter, $shipping_option_id, $updated, $updated_by, $value;
};

/**
 * Data structure for ShippingOptions
 */
class ShippingOptionStruct {
	var $created, $created_by, $enable, $file_key, $id, $name, $system_key, $sortorder, $updated, $updated_by;
};

/**
 * Data structure for ShippingOptionsShippingMethods
 *
 * This is strictly for the sake of joining a many-to-many table
 */
class ShippingOptionShippingMethod { // Read-Only - used to store
	var $base_price, $friendly_name, $shipping_method_id, $shipping_method_name; // Shipping Method
	var $shipping_option_id, $shipping_option_file_key, $shipping_option_name, $shipping_option_system_key; // Shipping Option
}

/**
 * Data structure for ShippingPackages
 */
class ShippingPackageStruct {
	var $created, $created_by, $id, $package_id, $package_name, $shipping_option_id, $updated, $updated_by;
};

/**
 * Data structure for ShippingRegions
 */
class ShippingRegionStruct {
	var $created, $created_by, $id, $shipping_method_id, $state_province_id, $updated, $updated_by;
};

/**
 * Data structure for ShoppingCartItems
 */
class ShoppingCartItemStruct {
	var $created, $created_by, $customer_session_id, $id, $quantity, $sku_id, $updated, $updated_by;
};

/**
 * Data structure for SkuDiscounts
 */
class SkuDiscountStruct {
	var $created, $created_by, $discount_id, $id, $sku_id, $updated, $updated_by;
};

/**
 * Data structure for SkuTemplates
 */
class SkuTemplateStruct {
	var $created, $created_by, $id, $name, $template_url, $updated, $updated_by;
};

/**
 * Data structure for SNPackageParameters
 */
class SNPackageParameterStruct {
	var $created, $created_by, $id, $parameter, $sn_package_id, $updated, $updated_by, $value;
};

/**
 * Data structure for SNPackages
 */
class SNPackageStruct {
	var $created, $created_by, $description, $id, $name, $sn_package_type_id, $updated, $updated_by;
};

/**
 * Data structure for TaxCategorys
 */
class TaxCategoryStruct {
	var $created, $created_by, $id, $name, $updated, $updated_by;
};

/**
 * Data structure for TaxRegions
 */
class TaxRegionStruct {
	var $country_id, $created, $created_by, $id, $state_province_id, $updated, $updated_by, $zip;
};

/**
 * Data structure for TaxValues
 */
class TaxValueStruct {
	var $basis, $created, $created_by, $id, $percentage, $tax_id, $tax_category_id, $tax_region_id, $updated, $updated_by;
	var $tax_name; // Tax
	var $state_province_id, $state_province_name; // StateProvince
	var $country_id, $country_name; // Country
	var $zip; // TaxRegion
};

/**
 * Data structure for Taxs
 */
class TaxStruct {
	var $created, $created_by, $id, $name, $updated, $updated_by;
};

?>