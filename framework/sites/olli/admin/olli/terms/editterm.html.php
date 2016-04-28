<?php

FrameworkManager::loadLogic('term');

$term = Page::getStruct('term');

if (Page::isPostBack()) {
	
	$term_start		= $term->term_start;
	$term_end		= $term->term_end;
	$registration_start	= $term->registration_start;
	$registration_end	= $term->registration_end;
	
	if (empty($term->term_start)) ErrorManager::addError('Please enter a start date for the term.');
	else {
		if (!preg_match('#[0-9]{1,2}/[0-9]{1,2}/20[0-9]{2}#', $term->term_start)) ErrorManager::addError('Please enter a start date in the format mm/dd/20yy');
		$term->term_start		= date('Y-m-d', strtotime($term->term_start)) . ' 00:00:00';
	}

	if (empty($term->term_end)) ErrorManager::addError('Please enter an end date for the term.');
	else {
		if (!preg_match('#[0-9]{1,2}/[0-9]{1,2}/20[0-9]{2}#', $term->term_end)) ErrorManager::addError('Please enter an end date in the format mm/dd/20yy');
		$term->term_end = date('Y-m-d', strtotime($term->term_end)) . ' 23:59:59';
	}
	
	if (empty($term->registration_start)) ErrorManager::addError('Please enter a start date for the registration term.');
	else {
		if (!preg_match('#[0-9]{1,2}/[0-9]{1,2}/20[0-9]{2}#', $term->registration_start)) ErrorManager::addError('Please enter registration start date in the format mm/dd/20yy');
		$term->registration_start = date('Y-m-d', strtotime($term->registration_start)) . ' 00:00:00';
	}
	
	if (empty($term->registration_end)) ErrorManager::addError('Please enter an end date for the registration term.');
	else {
		if (!preg_match('#[0-9]{1,2}/[0-9]{1,2}/20[0-9]{2}#', $term->registration_end)) ErrorManager::addError('Please enter a registration end date in the format mm/dd/20yy');
		$term->registration_end = date('Y-m-d', strtotime($term->registration_end)) . ' 23:59:59';
	}
	
	if (!ErrorManager::anyDisplayErrors()) {
		TermLogic::save($term);
		Page::redirect('viewterms.html?y='.$term->academic_year);
	}
		
} else {
	if ($term_id = Page::get('t')) {
		$term = TermLogic::getTermById($term_id);
	} else {
		if ($year = Page::get('y')) {
			$term->academic_year = $year;
		}
	}
}

// Convert dates to user-friendly format
if (!empty($term->term_start))		$term->term_start = database_format_date('m/d/Y', $term->term_start);
if (!empty($term->term_end))		$term->term_end = database_format_date('m/d/Y', $term->term_end);
if (!empty($term->registration_start))	$term->registration_start = database_format_date('m/d/Y', $term->registration_start);
if (!empty($term->registration_end))	$term->registration_end = database_format_date('m/d/Y', $term->registration_end);

if (empty($term->id)) {
	Page::setTitle('New Semester for ' . $term->academic_year);
} else {
	Page::setTitle('Edit Semester: ' . $term->name . ' of ' . $term->academic_year);
}

Page::setStruct('term', $term);

?>