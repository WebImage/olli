CREATE TABLE `[PREFIX]_calendar_items` (
  `abstract` text,
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `description` text,
  `end` datetime default NULL,
  `id` int(11) NOT NULL auto_increment,
  `name` varchar(50) default NULL,
  `publish_end` datetime default NULL,
  `publish_start` datetime default NULL,
  `short_name` varchar(20) default NULL,
  `start` datetime default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_calendars` (
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `id` int(11) NOT NULL auto_increment,
  `name` varchar(100) default NULL,
  `site_id` int(11) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;