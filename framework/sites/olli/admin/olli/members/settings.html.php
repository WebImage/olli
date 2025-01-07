<?php

if (Page::isPostBack()) {
	$archive_days = Page::get('archivedays');

	if (is_numeric($archive_days)) {
		ConfigValueLogic::setGroupConfigValue('archive', 'days', $archive_days);
		NotificationManager::addMessage('Archive settings have been updated.');
	} else {
		ErrorManager::addError('Please enter a valid number of days.');
	}
} else {
	$archive_days = ConfigValueLogic::getConfigValue('archive', 'days');
	if (strlen($archive_days) == 0) $archive_days = 365;
	Page::set('archivedays', $archive_days);
}