<?php

FrameworkManager::loadLogic('course');
FrameworkManager::loadLogic('coursemember');
FrameworkManager::loadLogic('term');

$active_term = TermLogic::getActiveRegistrationTerm();
$next_active_term = TermLogic::getNextActiveRegistrationTerm();

$is_new = (Page::get('new') == 'true');

if ($course_id = Page::get('cid')) {
	$course = CourseLogic::getCourseById($course_id);
} else {
	Page::redirect('index.html');
}

$lbl_course_id = &Page::getControlById('lbl_course_id');
$lbl_course_id->setText($course_id);

$lbl_course_enable = &Page::getControlById('lbl_course_enable');
$lbl_course_enable->setText( $course->enable == 1 ? 'Enabled':'Not Enabled' );

$lbl_course_name = &Page::getControlById('lbl_course_name');
$lbl_course_name->setText( 'Course Semesters for ' . htmlentities($course->name) );

if (empty($course->name)) $course->name = '&lt;No Title&gt;';
Page::setTitle( Page::getTitle() . ': ' . $course->name );

$lbl_course_desc = &Page::getControlById('lbl_course_desc');
$lbl_course_desc->setText( nl2br(htmlentities($course->description)) );

$terms = CourseLogic::getTermsByCourseId($course_id);

if ($is_new && $terms->getCount() == 0) Page::redirect('editterm.html?new=true&cid=' . $course_id);

/** @var CourseSkuStruct $term */
while ($term = $terms->getNext()) {
	$term->term_status_icon = '&nbsp;';
	$term->display_name = $term->academic_year . ' - ' . $term->term_name;

	if ($term->disable_registration == 1) {
		$term->term_status_icon = 'N/A';
		$term->display_name = '<span style="color:#c00;"><span style="text-decoration:line-through;">' . $term->display_name . '</span> <strong>(Registration Disabled)</strong></span>';
	} else {
		if ($active_term && $term->term_id == $active_term->id) {
			$term->term_status_icon = '<img src="' . ConfigurationManager::get('DIR_WS_ADMIN_ASSETS_IMG') . 'icons/i_asterisk_orange.gif" width="16" height="16" border="0" alt="This semester is currently active for registration" />';
			$term->display_name = '<strong>' . $term->display_name . '</strong> - Available now for registration.';
		} else if ($next_active_term && $term->term_id == $next_active_term->id) {
			$term->term_status_icon = '<img src="' . ConfigurationManager::get('DIR_WS_ADMIN_ASSETS_IMG') . 'icons/i_paperclip.gif" width="16" height="16" border="0" alt="This semester will be available during the next registration period." />';
			$term->display_name = '<strong>' . $term->display_name . '</strong> - Available ' . database_format_date('F d, Y', $next_active_term->registration_start) . ' for registration.';
		}
	}
	
	$terms->setAt($terms->getCurrentIndex(), $term);
}

$course_term_ids = array_map(function(CourseSkuStruct $course) {
	return $course->object_id;
}, $terms->getAll());
$enrollment_lookup = CourseMemberLogic::createNumRegistrantsLookupForCourseSkuIds($course_term_ids);

while ($term = $terms->getNext()) {
	$term->num_enrolled = $enrollment_lookup->get($term->object_id);
	if (!$term->num_enrolled) $term->num_enrolled = 0;
}

$dl_terms = &Page::getControlById('dl_terms');
$dl_terms->setData($terms);