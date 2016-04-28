<?php

// Load required logic
Frameworkmanager::loadLogic('speaker');

$series = Page::getStruct('speakerseries');

if (Page::isPostBack()) {
	if (empty($series->name)) ErrorManager::addError('Please enter a name for the speaker series event.');
	if (empty($series->speaker)) ErrorManager::addError('Please enter the name of the speaker (20 characters or less).');
	
	if (empty($series->date)) ErrorManager::addError('Please enter a date for the speaker series.');
	else if (!preg_match('#[0-9]{1,2}/[0-9]{1,2}/[0-9]{4}#', $series->date)) ErrorManager::addError('Please enter the date in the format MM/DD/YYYY.');
	else {
		$series->date = date('Y-m-d', strtotime($series->date));
	}
	
	if (!ErrorManager::anyDisplayErrors()) {
		SpeakerLogic::save($series);
		Page::redirect('index.html');
	}
	
} else {
	if ($series_id = Page::get('series')) {
		$series = SpeakerLogic::getSpeakerById($series_id);
	}
}

if (!empty($series->date)) $series->date = date('m/d/Y', strtotime($series->date));

Page::setStruct('speakerseries', $series);

?>