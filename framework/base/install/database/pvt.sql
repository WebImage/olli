CREATE TABLE `[PREFIX]_field_input_types` (
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `class_name` varchar(30) default NULL,
  `enable` tinyint(4) NOT NULL default '1',
  `file_src` varchar(100) default NULL,
  `id` int(11) NOT NULL auto_increment,
  `label` varchar(20) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_pvt_apps` (
  `id` int(11) NOT NULL auto_increment,
  `name` varchar(50) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_pvt_field_types` (
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `data_field_class` varchar(30) default NULL,
  `element_class` varchar(30) default NULL,
  `is_formelement` tinyint(4) NOT NULL default '1',
  `is_tablefield` tinyint(4) NOT NULL default '1',
  `key` varchar(3) NOT NULL default '',
  `name` varchar(20) default NULL,
  `sortorder` tinyint(4) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  `visible` tinyint(4) default '1',
  PRIMARY KEY  (`key`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_pvt_form_fields` (
  `form_id` int(11) NOT NULL default '0',
  `field_name` varchar(50) NOT NULL default '',
  `label` varchar(255) default NULL,
  `sortorder` int(11) default NULL,
  PRIMARY KEY  (`form_id`,`field_name`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_pvt_forms` (
  `id` int(11) NOT NULL auto_increment,
  `name` varchar(50) default NULL,
  `table` varchar(50) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_pvt_table_fields` (
  `choice_type` char(1) NOT NULL default 'N',
  `choices` text,
  `config` text,
  `default_value` varchar(255) default NULL,
  `field_type` varchar(3) default NULL,
  `is_builtin` tinyint(4) NOT NULL default '0',
  `label` varchar(50) NOT NULL default '',
  `name` varchar(50) NOT NULL default '',
  `required` tinyint(4) NOT NULL default '0',
  `sortorder` int(11) NOT NULL default '0',
  `table` varchar(50) NOT NULL default '',
  PRIMARY KEY  (`table`,`name`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_pvt_table_relationships` (
  `table1` varchar(50) NOT NULL default '',
  `table1_key` varchar(50) NOT NULL default '',
  `table2` varchar(50) NOT NULL default '',
  `table2_key` varchar(50) NOT NULL default '',
  `type` enum('1:1','1:n','n:n') NOT NULL default '1:1'
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_pvt_tables` (
  `app_id` int(11) default NULL,
  `friendly_name` varchar(50) default NULL,
  `instance_name` varchar(50) default NULL,
  `is_managed` tinyint(4) NOT NULL default '0',
  `name` varchar(50) default NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;
