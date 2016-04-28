<?php

FrameworkManager::loadLogic('course');
FrameworkManager::loadLogic('term');

if ($active_term = TermLogic::getActiveRegistrationTerm()) {
	
	$course_sku_id = Page::get('course');

	if ($course_sku_struct = CourseLogic::getTermById($course_sku_id)) {
		if ($course_sku_struct->term_id != $active_term->id) Page::redirect(ConfigurationManager::get('DIR_WS_HOME') . 'courses/');
		
		if ($course_struct = CourseLogic::getCourseById($course_sku_struct->product_id)) {
			$lbl_course_name = &Page::getControlById('course_name');
			$lbl_course_name->setText($course_struct->name);
			
			$lbl_course_description = &Page::getControlById('course_description');
			$lbl_course_description->setText('<p>' . nl2br($course_struct->description) . '</p>');
			
			$day_info = $course_sku_struct->day_info;
			if (empty($day_info)) $day_info = 'TBA';
			$lbl_course_day_info = &Page::getControlById('course_day_info');
			$lbl_course_day_info->setText($day_info);
			
			$location = $course_sku_struct->location;
			if (empty($location)) $location = 'TBA';
			$lbl_course_location = &Page::getControlById('course_location');
			$lbl_course_location->setText($location);
			
			$lbl_course_price = &Page::getControlById('course_price');
			$lbl_course_price->setText('$' . number_format($course_sku_struct->price, 2) );
			
			$lbl_course_fee = &Page::getControlById('course_fee');
			$lbl_course_fee->setText('$' . number_format($course_sku_struct->fee, 2) );
			
			$lbl_course_facilitator = &Page::getControlById('course_facilitator');
			$lbl_course_facilitator->setText($course_sku_struct->facilitator);
			
			Page::set('option', $course_sku_id);
			
		}
	}
	
	// Check whether student is already enrolled in this course
	$enrolled = false;
	if ($user = Membership::getUser()) {
		if (CourseLogic::isMemberInCourse($user->getId(), $course_sku_id)) {
			$enrolled = true;
		}
	}
}	

?>