CREATE TABLE `[PREFIX]_meta_class_dictionaries` (
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `id` int(11) NOT NULL auto_increment,
  `meta_field_id` int(11) default NULL,
  `sortorder` int(11) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  `value` varchar(20) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_meta_classes` (
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `description` text,
  `friendly_name` varchar(50) default NULL,
  `id` int(11) NOT NULL auto_increment,
  `is_system` tinyint(4) NOT NULL default '0',
  `name` varchar(50) default NULL,
  `parent_id` int(11) default NULL,
  `primary_key` varchar(30) default NULL,
  `table_name` varchar(50) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

INSERT INTO `[PREFIX]_meta_classes` (created, created_by, description, friendly_name, id, is_system, name    , parent_id, primary_key, table_name, updated, updated_by) VALUES
(NULL, NULL, 'Category', 'Category', '1', '1', 'Category', '0', 'id', 'categories', NULL, NULL),
(NULL, NULL, 'Product', 'Products', '2', '1', 'Product', '0', 'id', 'products', NULL, NULL),
(NULL, NULL, 'Sku', 'Sku', '3', '1', 'Sku', '0', 'id', 'skus', NULL, NULL);

CREATE TABLE `[PREFIX]_meta_classes_meta_fields` (
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `meta_class_id` int(11) NOT NULL default '0',
  `meta_field_id` int(11) NOT NULL default '0',
  `sortorder` int(11) NOT NULL default '0',
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  KEY `ix_meta_class_id` USING BTREE (`meta_class_id`,`meta_field_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

INSERT INTO `[PREFIX]_meta_classes_meta_fields` (meta_class_id, meta_field_id, sortorder) VALUES
(1, 1, 1), (1, 2, 2), (1, 3, 3), (1, 4, 4), (1, 5, 5), (1, 6, 6), (1, 7, 7), (1, 8, 8), (1, 9, 9), (1, 10, 10), (1, 11, 11), (1, 12, 12),
(1, 13, 13), (1, 14, 14), (1, 15, 15), (3, 44, 0), (3, 43, 0), (2, 16, 3), (2, 19, 4), (2, 20, 5), (2, 21, 6), (2, 22, 7), (2, 23, 8),
(2, 24, 9), (2, 25, 10), (2, 26, 11), (3, 42, 0), (3, 41, 0), (3, 33, 0), (3, 32, 0), (3, 31, 0), (3, 32, 0), (3, 33, 0), (3, 34, 0),
(3, 37, 0), (3, 38, 0), (3, 39, 0), (3, 40, 0), (3, 41, 0), (3, 42, 0), (3, 43, 0), (3, 44, 0), (3, 45, 0), (3, 46, 0), (3, 47, 0),
(3, 48, 0), (3, 50, 0), (3, 51, 0), (3, 52, 0), (3, 53, 0), (3, 54, 0), (3, 55, 0), (3, 58, 0), (2, 17, 1), (2, 18, 2), (2, 19, 3),
(2, 20, 4), (2, 21, 5), (2, 22, 6), (2, 23, 7), (2, 24, 8), (2, 25, 9), (2, 26, 10), (3, 40, 0), (3, 39, 0), (3, 38, 0), (2, 17, 1),
(2, 18, 2), (2, 19, 3), (2, 20, 4), (2, 21, 5), (2, 22, 6), (2, 23, 7), (2, 24, 8), (2, 25, 9), (2, 26, 10), (3, 37, 0), (3, 34, 0),
(3, 33, 0), (2, 16, 3), (2, 17, 1), (2, 18, 2), (2, 19, 4), (2, 20, 5), (2, 21, 6), (2, 22, 7), (2, 23, 8), (2, 24, 9), (2, 25, 10),
(2, 26, 11), (3, 32, 0), (3, 30, 0), (3, 29, 0), (3, 45, 0), (3, 46, 0), (3, 47, 0), (3, 48, 0), (3, 50, 0), (3, 51, 0), (3, 52, 0),
(3, 53, 0), (3, 54, 0), (3, 55, 0), (3, 58, 0), (3, 34, 0), (3, 37, 0), (3, 38, 0), (3, 39, 0), (3, 40, 0), (3, 41, 0), (3, 42, 0),
(3, 43, 0), (3, 44, 0), (3, 45, 0), (3, 46, 0), (3, 47, 0), (3, 48, 0), (3, 50, 0), (3, 51, 0), (3, 52, 0), (3, 53, 0), (3, 54, 0),
(3, 55, 0), (3, 58, 0), (3, 29, 0), (3, 30, 0), (3, 31, 0), (3, 32, 0), (3, 33, 0), (3, 34, 0), (3, 37, 0), (3, 38, 0), (3, 39, 0),
(3, 40, 0), (3, 41, 0), (3, 42, 0), (3, 43, 0), (3, 44, 0), (3, 45, 0), (3, 46, 0), (3, 47, 0), (3, 48, 0), (3, 50, 0), (3, 51, 0),
(3, 52, 0), (3, 53, 0), (3, 54, 0), (3, 55, 0), (3, 58, 0);

CREATE TABLE `[PREFIX]_meta_data_types` (
  `allow_nulls` tinyint(4) NOT NULL default '1',
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `default_value` varchar(255) default NULL,
  `id` int(11) NOT NULL auto_increment,
  `is_custom` tinyint(4) default '0',
  `length` int(11) default NULL,
  `name` varchar(255) default NULL,
  `sql_type` varchar(255) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

INSERT INTO `[PREFIX]_meta_data_types` (allow_nulls, default_value, id, is_custom, length, name, sql_type) VALUES 
(1, '""', 1, 0, 255, 'VARCHAR', 'VARCHAR'), 
(1, '""', 2, 0, 1, 'TINYINT', 'TINYINT'), 
(1, '""', 3, 0, 1, 'TEXT', 'TEXT'), 
(1, '""', 4, 0, 10, 'DATE', 'DATE'), 
(1, '""', 5, 0, 2, 'SMALLINT', 'SMALLINT'), 
(1, '""', 6, 0, 3, 'MEDIUMINT', 'MEDIUMINT'), 
(1, '""', 7, 0, 4, 'INT', 'INT'), 
(1, '""', 8, 0, 8, 'BIGINT', 'BIGINT'), 
(1, '""', 9, 0, 4, 'FLOAT', 'FLOAT'), 
(1, '""', 10, 0, 8, 'DOUBLE', 'DOUBLE'), 
(1, '""', 11, 0, 4, 'DECIMAL', 'DECIMAL'), 
(1, '""', 12, 0, 19, 'DATETIME', 'DATETIME'), 
(1, '""', 13, 0, 4, 'TIMESTAMP', 'TIMESTAMP'), 
(1, '""', 14, 0, 8, 'TIME', 'TIME'), 
(1, '""', 15, 0, 4, 'YEAR', 'YEAR'), 
(1, '""', 16, 0, 255, 'CHAR', 'CHAR'), 
(1, '""', 17, 0, 255, 'TINYBLOB', 'TINYBLOB'), 
(1, '""', 18, 0, 255, 'TINYTEXT', 'TINYTEXT'), 
(1, '""', 19, 0, 65536, 'BLOB', 'BLOB'), 
(1, '""', 20, 0, 1, 'MEDIUMBLOB', 'MEDIUMBLOB'), 
(1, '""', 21, 0, 1, 'MEDIUMTEXT', 'MEDIUMTEXT'), 
(1, '""', 22, 0, 1, 'LONGBLOB', 'LONGBLOB'), 
(1, '""', 23, 0, 1, 'LONGTEXT', 'LONGTEXT'), 
(1, '""', 24, 0, 1, 'ENUM', 'ENUM'), 
(1, '""', 25, 0, 1, 'SET', 'SET'), 
(1, '""', 26, 0, 1, 'BOOL', 'BOOL'), 
(1, '""', 27, 0, 1, 'BINARY', 'BINARY'), 
(1, '""', 28, 0, 255, 'VARBINARY', 'VARBINARY'), 
(1, '""', 29, 1, 100, 'Email', 'VARCHAR'), 
(1, '""', 30, 1, 255, 'Website', 'VARCHAR'), 
(1, '""', 31, 0, 4, 'DictionarySingleValue', 'INT'), 
(1, '""', 32, 1, 4, 'ImageFile', 'INT'), 
(1, NULL, 33, 0, 1, 'FormattedText', 'TEXT');

CREATE TABLE `[PREFIX]_meta_fields` (
  `allow_nulls` tinyint(4) NOT NULL default '0',
  `allow_search` tinyint(4) NOT NULL default '0',
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `data_type_id` int(11) default NULL,
  `description` text,
  `friendly_name` varchar(50) default NULL,
  `id` int(11) NOT NULL auto_increment,
  `length` int(11) default NULL,
  `name` varchar(50) default NULL,
  `save_history` tinyint(4) NOT NULL default '0',
  `site_id` int(11) default NULL,
  `store_id` int(11) NOT NULL default '0',
  `system_meta_class_id` int(11) NOT NULL default '0',
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

INSERT INTO `[PREFIX]_meta_fields` (data_type_id, id, length, name, system_meta_class_id) VALUES
(12, 1, 0, 'created', 1),  (7, 2, 0, 'created_by', 1),  (2, 3, 0, 'enable', 1), (7, 4, 0, 'id', 1), (2, 5, 0, 'is_inherited', 1), (7, 6, 0, 'items_per_page', 1), (7, 7, 0, 'meta_class_id', 1),
(1, 8, 0, 'name', 1), (1, 9, 0, 'page_url', 1), (7, 10, 0, 'parent_category_id', 1), (7, 11, 0, 'site_id', 1), (7, 12, 0, 'sortorder', 1), (7, 13, 0, 'type_id', 1), (12, 14, 0, 'updated', 1),
(7, 15, 0, 'updated_by', 1), (1, 16, 12, 'code', 2), (12, 17, 0, 'created', 2), (7, 18, 0, 'created_by', 2), (2, 19, 0, 'enable', 2), (7, 20, 0, 'id', 2), (2, 21, 0, 'is_inherited', 2),
(7, 22, 0, 'manufacturer_id', 2), (7, 23, 0, 'meta_class_id', 2), (1, 24, 50, 'name', 2), (7, 25, 0, 'template_id', 2), (7, 26, 0, 'site_id', 2), (12, 27, 0, 'updated', 2), (7, 28, 0, 'updated_by', 2),
(0, 29, 0, 'code', 3), (0, 30, 0, 'created', 3), (0, 31, 0, 'created_by', 3), (0, 32, 0, 'cycle_length', 3), (0, 33, 0, 'cycle_mode', 3), (0, 34, 0, 'currency_id', 3), (0, 35, 0, 'description', 3),
(0, 36, 0, 'id', 3), (0, 37, 0, 'license_agreement_id', 3), (0, 38, 0, 'max_cycles_count', 3), (0, 39, 0, 'meta_class_id', 3), (0, 40, 0, 'name', 3), (0, 41, 0, 'out_of_stock_visible', 3),
(0, 42, 0, 'package_id', 3), (0, 43, 0, 'price', 3), (0, 44, 0, 'product_id', 3), (0, 45, 0, 'reorder_min_qty', 3), (0, 46, 0, 'reserve_qty', 3), (0, 47, 0, 'ship_enabled', 3), (0, 48, 0, 'sku_template_id', 3),
(0, 49, 0, 'sku_type', 3), (0, 50, 0, 'sn_package_id', 3), (0, 51, 0, 'sortorder', 3), (0, 52, 0, 'stock_qty', 3), (0, 53, 0, 'tax_category_id', 3), (0, 54, 0, 'updated', 3), (0, 55, 0, 'updated_by', 3),
(0, 56, 0, 'visible', 3), (0, 57, 0, 'warehouse_id', 3), (0, 58, 0, 'weight', 3);


CREATE TABLE `[PREFIX]_object_language` (
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `id` int(11) NOT NULL default '0',
  `language_id` int(11) default NULL,
  `object_group_id` int(11) default NULL,
  `object_id` int(11) default NULL,
  `object_type_id` int(11) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;
