CREATE TABLE `[PREFIX]_asset_categories` (
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `folder` varchar(30) default NULL,
  `id` int(11) NOT NULL auto_increment,
  `name` varchar(50) default NULL,
  `parent_id` int(11) default NULL,
  `site_id` int(11) default NULL,
  `type` varchar(20) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_asset_types` (
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `extensions` varchar(50) default NULL,
  `folder` varchar(20) default NULL,
  `id` int(11) NOT NULL auto_increment,
  `name` varchar(20) default NULL,
  `site_id` int(11) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

INSERT INTO `[PREFIX]_asset_types` VALUES 
(NULL, NULL, 'jpg,jpeg,gif,png,bmp', NULL, '1', 'Image', NULL, NULL, NULL), 
(NULL, NULL, 'pdf', NULL, '2', 'PDF', NULL, NULL, NULL), 
(NULL, NULL, 'doc,docx', NULL, '3', 'DOC', NULL, NULL, NULL), 
(NULL, NULL, 'xls', NULL, '4', 'Spreadsheet', NULL, NULL, NULL), 
(NULL, NULL, 'fla,flv,swf', NULL, '5', 'Flash', NULL, NULL, NULL);

CREATE TABLE `[PREFIX]_assets` (
  `asset_type_id` int(11) default NULL,
  `caption` varchar(255) default NULL,
  `category_id` int(11) default NULL,
  `config` text,
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `description` text,
  `display_date` datetime default NULL,
  `file_src` varchar(255) default NULL,
  `height` int(11) default NULL,
  `id` int(11) NOT NULL auto_increment,
  `manageable` tinyint(4) default '0',
  `options` text,
  `original_file_name` varchar(255) default NULL,
  `site_id` int(11) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  `width` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_content` (
  `abstract` mediumtext,
  `category_id` int(11) default NULL,
  `checked_out` tinyint(4) default NULL,
  `checked_out_time` datetime default NULL,
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `description` text,
  `id` int(11) NOT NULL auto_increment,
  `meta_desc` text,
  `meta_key` text,
  `publish_end` datetime default NULL,
  `publish_start` datetime default NULL,
  `published` tinyint(4) default NULL,
  `section_id` int(11) default NULL,
  `site_id` int(11) default NULL,
  `sort_order` int(11) default NULL,
  `title` varchar(100) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_controls` (
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `id` int(11) NOT NULL auto_increment,
  `class_name` varchar(30) default NULL,
  `enable` tinyint(4) NOT NULL default '1',
  `file_src` varchar(100) default NULL,
  `label` text NOT NULL,
  `site_id` int(11) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

INSERT INTO `[PREFIX]_controls` VALUES (NULL,NULL,1,'EditableContentControl',1,'~/controls/editablecontent/editablecontent.php','Text',NULL,NULL,NULL);

CREATE TABLE `[PREFIX]_membership_parameters` (
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `id` int(11) NOT NULL auto_increment,
  `membership_id` int(11) default NULL,
  `parameter` varchar(50) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  `value` varchar(255) default NULL,
  PRIMARY KEY  (`id`),
  KEY `ix_membership_id` (`membership_id`,`parameter`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_memberships` (
  `approved` tinyint(4) NOT NULL default '0',
  `approved_by` int(11) NOT NULL default '0',
  `comment` text,
  `created` datetime default NULL,
  `created_by` int(11) NOT NULL default '0',
  `email` varchar(100) default NULL,
  `enable` tinyint(4) NOT NULL default '1',
  `failed_login_attempts` int(11) default NULL,
  `id` int(11) NOT NULL auto_increment,
  `last_activity` datetime NOT NULL default '0000-00-00 00:00:00',
  `last_login` datetime default NULL,
  `last_password_changed` datetime default NULL,
  `login_key` varchar(50) NOT NULL default '',
  `password` varchar(255) default NULL,
  `password_answer` varchar(255) default NULL,
  `password_question` varchar(255) default NULL,
  `site_id` int(11) NOT NULL default '0',
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  `username` varchar(100) NOT NULL default '',
  `verify_key` varchar(20) default NULL,
  `visitor_id` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

INSERT INTO `[PREFIX]_memberships` (username, password) VALUES('admin', 'password');

CREATE TABLE `[PREFIX]_memberships_roles` (
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `membership_id` int(11) NOT NULL default '0',
  `role_id` int(11) NOT NULL default '0',
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

INSERT INTO `[PREFIX]_memberships_roles` (membership_id, role_id) VALUES('1', '1');

CREATE TABLE `[PREFIX]_page_control_assets` (
  `asset_id` int(11) NOT NULL default '0',
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `id` int(11) NOT NULL auto_increment,
  `page_control_id` int(11) NOT NULL default '0',
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_page_controls` (
  `config` text,
  `control_id` int(11) default NULL,
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `favorite_title` VARCHAR(100),
  `id` int(11) NOT NULL auto_increment,
  `is_draft` tinyint(4) NOT NULL default '0',
  `is_favorite` tinyint(4) NOT NULL DEFAULT '0',
  `mirror_id` int(11) NOT NULL default '0',
  `page_id` int(11) default NULL,
  `placeholder` varchar(50) default NULL,
  `sortorder` int(11) default NULL,
  `template_placeholder_id` int(11) default NULL,
  `title` VARCHAR(100),
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_page_parameters` (
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `id` int(11) NOT NULL auto_increment,
  `page_id` int(11) NOT NULL default '0',
  `parameter` varchar(20) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  `value` varchar(50) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_pages` (
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `enable` tinyint(4) NOT NULL default '1',
  `id` int(11) NOT NULL auto_increment,
  `is_section` tinyint(4) NOT NULL default '0',
  `is_secure` tinyint(4) NOT NULL default '0',
  `meta_desc` text,
  `meta_key` text,
  `page_key` varchar(100) default NULL,
  `page_left` INT,
  `page_right` INT,
  `page_url` varchar(255) NOT NULL default '',
  `parent_id` int(11) NOT NULL default '0',
  `short_title` varchar(255) NOT NULL default '',
  `site_id` int(11) default NULL,
  `template_id` int(11) default NULL,
  `title` varchar(100) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  PRIMARY KEY  (`id`),
  KEY `ix_page_page_url` (`page_url`(100))
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

INSERT INTO `[PREFIX]_pages` (enable, id, is_section, page_key, page_url, template_id, title) VALUES(1, 1, 1, 'index.html', '/index.html', 1, 'Default Site Loaded');

CREATE TABLE `[PREFIX]_permissions` (
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `permission` varchar(60) NOT NULL default '',
  `site_id` int(11) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  PRIMARY KEY  (`permission`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_roles` (
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `description` text,
  `id` int(11) NOT NULL auto_increment,
  `name` varchar(20) default NULL,
  `site_id` int(11) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  `visible` tinyint(4) NOT NULL default '1',
  PRIMARY KEY  (`id`),
  KEY `ix_roles_name` (`name`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

INSERT INTO `[PREFIX]_roles` VALUES (NULL,NULL,NULL,1,'AdmBase',0,NULL,NULL,1),(NULL,NULL,NULL,2,'AdmStoreBase',NULL,NULL,NULL,1);

CREATE TABLE `[PREFIX]_roles_permissions` (
  `allow_create` tinyint(4) default NULL,
  `allow_read` tinyint(4) default NULL,
  `allow_update` tinyint(4) default NULL,
  `allow_delete` tinyint(4) default NULL,
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `permission` varchar(60) default NULL,
  `role_id` int(11) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_sites` (
  `company_id` int default NULL,
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `domain` varchar(255) default NULL,
  `environment` varchar(15) default NULL,
  `id` int(11) NOT NULL auto_increment,
  `key` varchar(20) default NULL,
  `name` varchar(255) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_templates` (
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `file_contents` TEXT,
  `file_src` varchar(100) default NULL,
  `id` int(11) NOT NULL auto_increment,
  `is_default` tinyint NOT NULL default 0,
  `name` varchar(20) default NULL,
  `sortorder` int(11) default NULL,
  `site_id` int(11) default NULL,
  `type` VARCHAR(20) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

INSERT INTO `[PREFIX]_templates` VALUES (NULL,NULL,'', '~/templates/default.tpl',1, 1,'Default Template',1,0,'Page',NULL,NULL);

