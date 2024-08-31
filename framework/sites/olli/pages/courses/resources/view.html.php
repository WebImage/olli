<?php

$courseId = Page::get('c');
if (empty($courseId) || !is_numeric($courseId)) {
	Page::redirect('/?invalid=missingcourse');
}
/** @var CourseSkuStruct $course_sku */
$course_sku = CourseLogic::getTermById($courseId);
$course = null;

if ($course_sku) {
	if ($course_sku->show_resources != 1) {
		Page::redirect('/courses/resources/?invalid=noresources');
	}
	$course = CourseLogic::getCourseById($course_sku->product_id);
}