<?php

FrameworkManager::loadLogic('term');
FrameworkManager::loadLogic('course');
FrameworkManager::loadLogic('coursemember');
FrameworkManager::loadLogic('coursewaitlist');

$course_term_ids = array();
$num_enrolled_lookup = new Dictionary();

if ($current_registration_term = TermLogic::getActiveRegistrationTerm()) {
	$current_courses = CourseLogic::getCoursesByTermId($current_registration_term->id);

	$course_term_ids = array_map(
		function(CourseSkuStruct $course) {
			return $course->object_id;
		},
		$current_courses->getAll()
	);

	$num_enrolled_lookup = CourseMemberLogic::createNumRegistrantsLookupForCourseSkuIds($course_term_ids);
	$waitlist_lookup = CourseWaitlistLogic::createCourseWaitlistLookupByCourseTermIds($course_term_ids);

	/** @var CourseSkuStruct $course */
	while ($course = $current_courses->getNext()) {
		$course->display_course_name = $course->course_name;

		$is_using_waitlist = CourseMemberLogic::isCourseUsingWaitlist($course, $num_enrolled_lookup);

		if ($course->disable_registration == 1) {
			$course->display_course_name = '<span style="color: #c00;"><span style="text-decoration: line-through;">' . $course->display_course_name . '</span> <strong>(Registration Disabled)</strong></span>';
		}

		if ($is_using_waitlist) {
			$course->waitlist_text = 'Waitlist';
			$num_on_waitlist = $waitlist_lookup->get($course->object_id);
			if ($num_on_waitlist) $course->waitlist_text = '<nobr>' . $course->waitlist_text . ' (' . $num_on_waitlist . ')</nobr>';
		}

		$num_enrolled = $num_enrolled_lookup->get($course->object_id);
		$course->num_enrolled = $num_enrolled ? $num_enrolled : 0;
		$course->enrollment_level = $course->stock_qty > 0 : round($course->num_enrolled / $course->stock_qty * 100) : 0;
		$course->chart_enrollment_level = $course->enrollment_level;
		if ($course->chart_enrollment_level > 100) $course->chart_enrollment_level = 100;
	}

	$dl_reg_courses = Page::getControlById('dl_reg_courses');
	$dl_reg_courses->setData( $current_courses );
	$lbl_current_desc = Page::getControlById('lbl_current_desc');
	$lbl_current_desc->setText($current_registration_term->name . ' ' . $current_registration_term->academic_year);
}

if ($next_registration_term = TermLogic::getNextActiveRegistrationTerm()) {
	$next_courses = CourseLogic::getCoursesByTermId($next_registration_term->id);

	$dl_upcoming_courses = Page::getControlById('dl_upcoming_courses');
	$dl_upcoming_courses->setData( $next_courses );

	$lbl_next_desc = Page::getControlById('lbl_next_desc');
	$lbl_next_desc->setText($next_registration_term->name . ' ' . $next_registration_term->academic_year);
}
