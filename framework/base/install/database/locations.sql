CREATE TABLE `[PREFIX]_countries` (
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `enable` tinyint(4) default NULL,
  `id` int(11) NOT NULL auto_increment,
  `iso_code_2` varchar(2) default NULL,
  `iso_code_3` varchar(3) default NULL,
  `name` varchar(50) default NULL,
  `sortorder` int(11) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_state_provinces` (
  `abbrev` varchar(3) NOT NULL default '',
  `country_id` int(11) NOT NULL default '0',
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `enable` tinyint(4) NOT NULL default '1',
  `id` int(11) NOT NULL auto_increment,
  `name` varchar(20) NOT NULL default '',
  `updated` int(11) default NULL,
  `updated_by` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_zips` (
  `city` varchar(15) default NULL,
  `dst` varchar(15) default NULL,
  `county` varchar(15) default NULL,
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `st` varchar(15) NOT NULL default '',
  `tz` varchar(15) NOT NULL default '',
  `state_province_id` int(11) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  `zip` varchar(15) default NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
