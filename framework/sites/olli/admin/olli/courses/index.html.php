<?php

FrameworkManager::loadLogic('term');
FrameworkManager::loadLogic('course');

if ($current_registration_term = TermLogic::getActiveRegistrationTerm()) {
	$current_courses = CourseLogic::getCoursesByTermId($current_registration_term->id);

	$dl_reg_courses = &Page::getControlById('dl_reg_courses');
	$dl_reg_courses->setData( $current_courses );
	$lbl_current_desc = &Page::getControlById('lbl_current_desc');
	$lbl_current_desc->setText($current_registration_term->name . ' ' . $current_registration_term->academic_year);
}

if ($next_registration_term = TermLogic::getNextActiveRegistrationTerm()) {
	$next_courses = CourseLogic::getCoursesByTermId($next_registration_term->id);

	$dl_upcoming_courses = &Page::getControlById('dl_upcoming_courses');
	$dl_upcoming_courses->setData( $next_courses );

	$lbl_next_desc = &Page::getControlById('lbl_next_desc');
	$lbl_next_desc->setText($next_registration_term->name . ' ' . $next_registration_term->academic_year);
}

?>