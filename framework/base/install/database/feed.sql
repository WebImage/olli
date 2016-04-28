CREATE TABLE `[PREFIX]_feed_categories` (
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `description` text,
  `id` int(11) NOT NULL default '0',
  `feed_id` int(11) default NULL,
  `name` varchar(30) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_feed_comments` (
  `anon_email` varchar(100) default NULL,
  `anon_name` varchar(100) default NULL,
  `body` text,
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `feed_item_id` int(11) NOT NULL default '0',
  `id` int(11) NOT NULL auto_increment,
  `member_id` int(11) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  `user_host` varchar(255) default NULL,
  `user_ip` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_feed_items` (
  `abstract` text NOT NULL,
  `approved` datetime default NULL,
  `approved_by` int(11) default NULL,
  `author_id` int(11) default NULL,
  `body` text,
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `enable_comments` tinyint(4) default '1',
  `id` int(11) NOT NULL auto_increment,
  `is_draft` tinyint(4) default '1',
  `feed_category_id` int(11) default NULL,
  `feed_id` int(11) default NULL,
  `publish_end` datetime default NULL,
  `publish_start` datetime default NULL,
  `short_title` varchar(50) default NULL,
  `title` varchar(255) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_feed_types` (
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `id` int(11) NOT NULL auto_increment,
  `name` varchar(8) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE `[PREFIX]_feeds` (
  `created` datetime default NULL,
  `created_by` int(11) default NULL,
  `default_category` int(11) default NULL,
  `description` text,
  `enable_comments` tinyint(4) default '0',
  `enable_public_comments` tinyint(4) default '0',
  `id` int(11) NOT NULL auto_increment,
  `max_comments` int(11) default NULL,
  `name` varchar(100) default NULL,
  `notify_email` varchar(100) default NULL,
  `notify_type` int(11) NOT NULL default '0',
  `post_approval` tinyint(4) default NULL,
  `short_name` varchar(30) default NULL,
  `site_id` int(11) default NULL,
  `type_id` int(11) default NULL,
  `updated` datetime default NULL,
  `updated_by` int(11) default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;