CREATE TABLE `[PREFIX]_cart` (
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `customer_id` int(11) default NULL,
  `id` int(11) NOT NULL auto_increment,
  `quantity` int(11) default NULL,
  `session_key` varchar(50) default NULL,
  `sku_id` int(11) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_cart_addresses` (
  `cart_id` int(11) default NULL,
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `customer_cart_shipment_id` int(11) default NULL,
  `id` int(11) NOT NULL auto_increment,
  `quantity` int(11) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_cart_parameters` (
  `cart_id` int(11) default NULL,
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `id` int(11) NOT NULL auto_increment,
  `parameter` varchar(50) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  `value` varchar(255) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_categories` (
  `created` datetime NOT NULL default '0000-00-00 00:00:00',
  `created_by` int(11) NOT NULL default '0',
  `enable` tinyint(4) NOT NULL default '1',
  `id` int(11) NOT NULL auto_increment,
  `is_inherited` tinyint(4) NOT NULL default '0',
  `items_per_page` int(11) default NULL,
  `meta_class_id` varchar(50) NOT NULL default '',
  `name` varchar(20) NOT NULL default '',
  `page_url` varchar(255) default NULL,
  `parent_id` int(11) default NULL,
  `site_id` int(11) default NULL,
  `sortorder` int(11) default NULL,
  `template_id` int(11) default NULL,
  `type_id` int(11) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_categories_standard` (
  `catalog_image` int(11) default NULL,
  `description` text,
  `id` int(11) NOT NULL auto_increment,
  `meta_description` text,
  `meta_keywords` text,
  `object_id` int(11) NOT NULL default '0',
  `page_title` varchar(255) default NULL,
  `primary_image` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_categorization` (
  `category_id` int(11) NOT NULL default '0',
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `id` int(11) NOT NULL auto_increment,
  `object_id` int(11) NOT NULL default '0',
  `object_type_id` int(11) NOT NULL default '0',
  `site_id` int(11) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_category_discounts` (
  `category_id` int(11) NOT NULL default '0',
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `discount_id` int(11) NOT NULL default '0',
  `id` int(11) NOT NULL auto_increment,
  `site_id` int(11) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_category_templates` (
  `id` int(11) NOT NULL auto_increment,
  `name` varchar(20) NOT NULL default '',
  `site_id` int(11) default NULL,
  `template_url` varchar(255) NOT NULL default '',
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_companies` (
  `company` varchar(30) NOT NULL default '',
  `id` int(11) NOT NULL auto_increment,
  `site_id` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_credit_card_types` (
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `display_name` varchar(12) default NULL,
  `id` int(11) NOT NULL auto_increment,
  `name` varchar(12) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_cross_selling` (
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `id` int(11) NOT NULL auto_increment,
  `product_id` int(11) NOT NULL default '0',
  `related_product_id` int(11) NOT NULL default '0',
  `sortorder` int(11) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_currencies` (
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `id` int(11) NOT NULL auto_increment,
  `name` varchar(20) default NULL,
  `site_id` int(11) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_currency_rates` (
  `average_rate` decimal(10,2) default NULL,
  `created` datetime NOT NULL default '0000-00-00 00:00:00',
  `created_by` int(11) NOT NULL default '0',
  `currency_rate_date` datetime default NULL,
  `end_of_day_rate` decimal(10,2) default NULL,
  `from_currency_id` int(11) default NULL,
  `id` int(11) NOT NULL auto_increment,
  `site_id` int(11) default NULL,
  `to_currency_id` int(11) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_customer_addresses` (
  `address1` varchar(30) default NULL,
  `address2` varchar(30) default NULL,
  `city` varchar(30) default NULL,
  `company` varchar(50) default NULL,
  `country_id` int(11) default NULL,
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `customer_id` int(11) NOT NULL default '0',
  `fax` varchar(18) default NULL,
  `id` int(11) NOT NULL auto_increment,
  `name` varchar(50) default NULL,
  `phone1` varchar(18) default NULL,
  `site_id` int(11) default NULL,
  `state_province_id` int(11) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  `zip` varchar(50) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_customer_attributes` (
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `customer_id` int(11) default NULL,
  `id` int(11) NOT NULL auto_increment,
  `key` varchar(20) default NULL,
  `site_id` int(11) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  `value` text,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_customer_cart_payments` (
  `charge` decimal(10,2) default NULL,
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `customer_id` int(11) default NULL,
  `customer_payment_method_id` int(11) default NULL,
  `id` int(11) NOT NULL auto_increment,
  `order_payment_id` int(11) default NULL,
  `processed` tinyint(4) NOT NULL default '0',
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_customer_cart_shipments` (
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `customer_id` int(11) default NULL,
  `id` int(11) NOT NULL auto_increment,
  `shipping_address_id` int(11) default NULL,
  `shipping_method_id` int(11) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_customer_discounts` (
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `customer_id` int(11) NOT NULL default '0',
  `discount_id` int(11) NOT NULL default '0',
  `id` int(11) NOT NULL auto_increment,
  `site_id` int(11) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_customer_payment_methods` (
  `bank_account_name` varchar(50) default NULL,
  `bank_account_number` varchar(255) default NULL,
  `bank_account_type` varchar(255) default NULL,
  `bank_name` varchar(20) default NULL,
  `bank_routing_number` varchar(255) default NULL,
  `billing_address_id` int(11) default NULL,
  `check_number` varchar(7) default NULL,
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `credit_card_csc` varchar(255) default NULL,
  `credit_card_name` varchar(50) default NULL,
  `credit_card_number` varchar(255) default NULL,
  `credit_card_type` varchar(20) default NULL,
  `customer_discount` decimal(10,2) default NULL,
  `customer_id` int(11) default NULL,
  `id` int(11) NOT NULL auto_increment,
  `license_number` varchar(255) default NULL,
  `license_state` varchar(2) default NULL,
  `license_dob` varchar(6) default NULL,
  `payment_option_id` int(11) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  `credit_card_expiration` varchar(6) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_customer_sessions` (
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `customer_id` int(11) default NULL,
  `id` int(11) NOT NULL auto_increment,
  `is_expired` tinyint(4) default NULL,
  `last_accessed` datetime default NULL,
  `session_id` int(11) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_discount_history` (
  `amount` decimal(10,2) NOT NULL default '0.00',
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `customer_id` int(11) NOT NULL default '0',
  `discount_id` int(11) NOT NULL default '0',
  `id` int(11) NOT NULL auto_increment,
  `order_sku_id` int(11) NOT NULL default '0',
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_discount_restrictions` (
  `coupon_code` varchar(50) default NULL,
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `discount_id` int(11) NOT NULL default '0',
  `id` int(11) NOT NULL auto_increment,
  `limit_number` int(11) default NULL,
  `limit_type_id` int(11) default NULL,
  `min_items` int(11) default NULL,
  `min_order_total` int(11) default NULL,
  `purchase_date` datetime default NULL,
  `restriction_type_id` int(11) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  `within_days` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_discounts` (
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `description` text,
  `discount_type_id` int(11) NOT NULL default '0',
  `enable` tinyint(4) NOT NULL default '1',
  `end_date` datetime default NULL,
  `fixed_price` decimal(10,2) default NULL,
  `id` int(11) NOT NULL auto_increment,
  `name` varchar(30) default NULL,
  `percentage` decimal(10,2) default NULL,
  `quantity` int(11) default NULL,
  `shipping_method_id` int(11) default NULL,
  `site_id` int(11) default NULL,
  `start_date` datetime default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_inventory` (
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `id` int(11) NOT NULL auto_increment,
  `office_id` int(11) NOT NULL default '0',
  `sku_id` int(11) NOT NULL default '0',
  `total` int(11) NOT NULL default '0',
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_license_agreements` (
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `id` int(11) NOT NULL auto_increment,
  `license_text` text NOT NULL,
  `name` varchar(30) NOT NULL default '',
  `site_id` int(11) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_manufacturers` (
  `created` datetime NOT NULL default '0000-00-00 00:00:00',
  `created_by` int(11) NOT NULL default '0',
  `id` int(11) NOT NULL auto_increment,
  `image` varchar(50) default NULL,
  `name` varchar(30) NOT NULL default '',
  `site_id` int(11) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  `website` varchar(255) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_offices` (
  `address1` varchar(30) default NULL,
  `address2` varchar(30) default NULL,
  `city` varchar(30) default NULL,
  `company` varchar(30) default NULL,
  `contact` varchar(50) default NULL,
  `country_id` int(11) NOT NULL default '0',
  `created` datetime NOT NULL default '0000-00-00 00:00:00',
  `created_by` int(11) NOT NULL default '0',
  `email` varchar(100) default NULL,
  `fax` varchar(18) default NULL,
  `id` int(11) NOT NULL auto_increment,
  `is_active` tinyint(4) NOT NULL default '1',
  `is_public` tinyint(4) NOT NULL default '1',
  `is_warehouse` tinyint(4) NOT NULL default '1',
  `name` varchar(30) NOT NULL default '',
  `phone1` varchar(18) default NULL,
  `site_id` int(11) default NULL,
  `state_province_id` int(11) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  `zip` varchar(10) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_order_attributes` (
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `id` int(11) NOT NULL auto_increment,
  `key_name` varchar(50) default NULL,
  `key_value` varchar(50) default NULL,
  `order_id` int(11) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_order_notes` (
  `id` int(11) NOT NULL auto_increment,
  `note` text,
  `order_id` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_order_payments` (
  `authorization_code` text,
  `charge` decimal(10,2) default NULL,
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `customer_payment_method_id` int(11) default NULL,
  `id` int(11) NOT NULL auto_increment,
  `order_id` int(11) default NULL,
  `status` char(1) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_order_shipments` (
  `charge` decimal(10,2) default NULL,
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `customer_address_id` int(11) default NULL,
  `id` int(11) NOT NULL auto_increment,
  `order_id` int(11) default NULL,
  `shipping_cost` decimal(10,2) default NULL,
  `shipment_date` datetime default NULL,
  `shipment_details` text,
  `shipping_method_id` int(11) default NULL,
  `shipment_status_id` int(11) default NULL,
  `tax` decimal(10,2) default NULL,
  `tracking_number` varchar(50) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_order_sku_parameters` (
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `id` int(11) NOT NULL auto_increment,
  `order_sku_id` int(11) default NULL,
  `parameter` varchar(50) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  `value` varchar(255) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_order_sku_shipments` (
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `id` int(11) NOT NULL auto_increment,
  `order_shipment_id` int(11) NOT NULL default '0',
  `order_sku_id` int(11) NOT NULL default '0',
  `quantity` int(11) NOT NULL default '0',
  `shipped` int(11) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_order_sku_sn` (
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `id` int(11) NOT NULL auto_increment,
  `order_sku_id` int(11) NOT NULL default '0',
  `sn` varchar(50) NOT NULL default '',
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_order_skus` (
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `discount` decimal(10,2) default NULL,
  `id` int(11) NOT NULL auto_increment,
  `name` varchar(100) default NULL,
  `order_id` int(11) NOT NULL default '0',
  `price` decimal(10,2) NOT NULL default '0.00',
  `quantity` int(11) NOT NULL default '0',
  `sku_id` int(11) NOT NULL default '0',
  `total_price` decimal(10,2) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_order_status` (
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `enable` tinyint(4) default '1',
  `friendly_name` varchar(50) default NULL,
  `id` int(11) NOT NULL auto_increment,
  `key` varchar(10) default NULL,
  `sortorder` int(11) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_orders` (
  `affiliate_id` int(11) default NULL,
  `affiliate_percent` decimal(10,2) default NULL,
  `completed` varchar(10) default NULL,
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `customer_discount` decimal(10,2) default NULL,
  `customer_id` int(11) default NULL,
  `email` varchar(100) default NULL,
  `id` int(11) NOT NULL auto_increment,
  `order_authorization_code` varchar(5) default NULL,
  `order_status_id` int(11) default NULL,
  `shipping_cost` decimal(10,2) default NULL,
  `shipping_method_id` int(11) default NULL,
  `shipping_type` varchar(100) default NULL,
  `site_id` int(11) default NULL,
  `tax` decimal(10,2) default NULL,
  `total` decimal(10,2) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_packages` (
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `height` float default NULL,
  `id` int(11) NOT NULL auto_increment,
  `length` float default NULL,
  `name` varchar(20) default NULL,
  `site_id` int(11) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  `width` float default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_payment_option_parameters` (
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `id` int(11) NOT NULL auto_increment,
  `parameter` varchar(20) default NULL,
  `payment_option_id` int(11) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  `value` varchar(255) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_payment_options` (
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `enable` tinyint(4) NOT NULL default '1',
  `file_key` varchar(30) default NULL,
  `id` int(11) NOT NULL auto_increment,
  `name` varchar(50) default NULL,
  `use_payment_plan` tinyint(4) NOT NULL default '0',
  `sortorder` int(11) default NULL,
  `system_key` varchar(30) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_pre_gen_sn` (
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `id` int(11) NOT NULL auto_increment,
  `is_used` tinyint(4) NOT NULL default '0',
  `sn` varchar(50) NOT NULL default '',
  `sn_package_id` int(11) NOT NULL default '0',
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_product_accessories` (
  `accessory_id` int(11) NOT NULL default '0',
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `id` int(11) NOT NULL auto_increment,
  `product_id` int(11) NOT NULL default '0',
  `sortorder` int(11) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_product_editorial_reviews` (
  `comments` text,
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `email` varchar(100) default NULL,
  `id` int(11) NOT NULL auto_increment,
  `is_approved` tinyint(4) NOT NULL default '0',
  `location` varchar(30) NOT NULL default '',
  `name` varchar(50) default NULL,
  `product_id` int(11) NOT NULL default '0',
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_product_reviews` (
  `comments` text,
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `customer_id` int(11) default NULL,
  `email` varchar(100) default NULL,
  `id` int(11) NOT NULL auto_increment,
  `is_approved` tinyint(4) NOT NULL default '0',
  `location` varchar(20) default NULL,
  `name` varchar(20) default NULL,
  `product_id` int(11) NOT NULL default '0',
  `review_rating_id` int(11) default NULL,
  `title` varchar(30) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_product_templates` (
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `id` int(11) NOT NULL auto_increment,
  `name` varchar(20) NOT NULL default '',
  `template_url` varchar(255) NOT NULL default '',
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_products` (
  `code` varchar(12) default NULL,
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `description` text,
  `enable` tinyint(4) NOT NULL default '1',
  `id` int(11) NOT NULL auto_increment,
  `is_inherited` tinyint(4) NOT NULL default '0',
  `manufacturer_id` int(11) default NULL,
  `meta_class_id` int(11) default NULL,
  `name` varchar(50) NOT NULL default '',
  `site_id` int(11) default NULL,
  `template_id` int(11) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_products_apparel` (
  `description` text NOT NULL,
  `id` int(11) NOT NULL auto_increment,
  `meta_description` text,
  `meta_keywords` text,
  `object_id` int(11) NOT NULL default '0',
  `page_title` varchar(255) default NULL,
  PRIMARY KEY  (`id`),
  KEY `object_id` (`object_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_products_standard` (
  `catalog_image` int(11) default NULL,
  `description` text NOT NULL,
  `id` int(11) NOT NULL auto_increment,
  `meta_description` text,
  `meta_keywords` text,
  `object_id` int(11) NOT NULL default '0',
  `page_title` varchar(255) default NULL,
  `primary_image` int(11) default NULL,
  PRIMARY KEY  (`id`),
  KEY `object_id` (`object_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_restrictions_skus` (
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `discount_restriction_id` int(11) NOT NULL default '0',
  `id` int(11) NOT NULL auto_increment,
  `sku_id` int(11) NOT NULL default '0',
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_review_ratings` (
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `customer_id` int(11) default NULL,
  `id` int(11) NOT NULL auto_increment,
  `product_id` int(11) NOT NULL default '0',
  `rating` int(11) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_shipping_countries` (
  `country_id` int(11) NOT NULL default '0',
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `id` int(11) NOT NULL auto_increment,
  `shipping_method_id` int(11) NOT NULL default '0',
  `site_id` int(11) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_shipping_method_cases` (
  `charge` float default NULL,
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `id` int(11) NOT NULL auto_increment,
  `shipping_method_id` int(11) NOT NULL default '0',
  `total` float default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_shipping_method_parameters` (
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `id` int(11) NOT NULL auto_increment,
  `parameter` varchar(20) default NULL,
  `shipping_method_id` int(11) NOT NULL default '0',
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  `value` varchar(50) NOT NULL default '',
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_shipping_methods` (
  `base_price` float default NULL,
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `deleted` tinyint(4) default NULL,
  `friendly_name` varchar(50) default NULL,
  `id` int(11) NOT NULL auto_increment,
  `name` varchar(50) default NULL,
  `shipping_option_id` int(11) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_shipping_option_parameters` (
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `id` int(11) NOT NULL auto_increment,
  `parameter` varchar(20) default NULL,
  `shipping_option_id` int(11) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  `value` varchar(15) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_shipping_options` (
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `enable` tinyint(4) NOT NULL default '1',
  `file_key` varchar(50) default NULL,
  `id` int(11) NOT NULL auto_increment,
  `name` varchar(50) default NULL,
  `system_key` varchar(50) default NULL,
  `sortorder` int(11) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_shipping_packages` (
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `id` int(11) NOT NULL auto_increment,
  `package_id` int(11) NOT NULL default '0',
  `package_name` varchar(50) default NULL,
  `shipping_option_id` int(11) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_shipping_regions` (
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `id` int(11) NOT NULL auto_increment,
  `shipping_method_id` int(11) NOT NULL default '0',
  `state_province_id` int(11) NOT NULL default '0',
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_sku_templates` (
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `id` int(11) NOT NULL auto_increment,
  `name` varchar(20) NOT NULL default '',
  `template_url` varchar(255) NOT NULL default '',
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_skus` (
  `code` varchar(12) NOT NULL default '',
  `created` datetime NOT NULL default '0000-00-00 00:00:00',
  `created_by` int(11) NOT NULL default '0',
  `currency_id` int(11) default NULL,
  `cycle_length` int(11) default NULL,
  `cycle_mode` int(11) default NULL,
  `description` text,
  `enable` tinyint(4) NOT NULL default '1',
  `id` int(11) NOT NULL auto_increment,
  `license_agreement_id` int(11) default NULL,
  `max_cycles_count` int(11) default NULL,
  `meta_class_id` int(11) default NULL,
  `name` varchar(30) default NULL,
  `out_of_stock_visible` tinyint(4) default NULL,
  `package_id` int(11) default NULL,
  `package_qty` int(11) NOT NULL default '1',
  `price` decimal(10,2) NOT NULL default '0.00',
  `product_id` int(11) NOT NULL default '0',
  `reorder_min_qty` int(11) default NULL,
  `reserve_qty` int(11) default NULL,
  `ship_enabled` tinyint(4) default NULL,
  `sku_template_id` int(11) default NULL,
  `sku_type` int(11) default NULL,
  `sn_package_id` int(11) default NULL,
  `sortorder` int(11) default NULL,
  `stock_qty` int(11) default NULL,
  `tax_category_id` int(11) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  `visible` tinyint(4) default NULL,
  `warehouse_id` int(11) NOT NULL default '0',
  `weight` decimal(10,4) default NULL,
  PRIMARY KEY  (`id`),
  KEY `ix_product_id` USING BTREE (`product_id`,`meta_class_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_skus_clothes` (
  `color` int(11) default NULL,
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `id` int(11) NOT NULL auto_increment,
  `object_id` int(11) NOT NULL default '0',
  `size` int(11) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_skus_discounts` (
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `discount_id` int(11) NOT NULL default '0',
  `id` int(11) NOT NULL auto_increment,
  `sku_id` int(11) NOT NULL default '0',
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_skus_photos` (
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `days_available` int(11) default NULL,
  `id` int(11) NOT NULL auto_increment,
  `object_id` int(11) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_sn_package_parameters` (
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `id` int(11) NOT NULL auto_increment,
  `parameter` varchar(15) NOT NULL default '',
  `sn_package_id` int(11) NOT NULL default '0',
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  `value` varchar(20) NOT NULL default '',
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_sn_packages` (
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `description` text,
  `id` int(11) NOT NULL auto_increment,
  `name` varchar(15) default NULL,
  `sn_package_type_id` int(11) NOT NULL default '0',
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_tax_categories` (
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `id` int(11) NOT NULL auto_increment,
  `name` varchar(20) NOT NULL default '',
  `site_id` int(11) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_tax_regions` (
  `country_id` varchar(10) NOT NULL default '',
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `id` int(11) NOT NULL auto_increment,
  `site_id` int(11) default NULL,
  `state_province_id` int(11) NOT NULL default '0',
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  `zip` varchar(50) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_tax_values` (
  `basis` int NULL,
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `id` int(11) NOT NULL auto_increment,
  `percentage` decimal(10,4) NOT NULL default '0.0000',
  `tax_id` int(11) NOT NULL default '0',
  `tax_category_id` int(11) NOT NULL default '0',
  `tax_region_id` int(11) NOT NULL default '0',
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_taxes` (
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `id` int(11) NOT NULL auto_increment,
  `name` varchar(20) NOT NULL default '',
  `site_id` int(11) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;
