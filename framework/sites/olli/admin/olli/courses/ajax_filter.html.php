<?php

FrameworkManager::loadLogic('course');
$search_id = Page::get('id');
$search_name = Page::get('name');
$search_description = Page::get('description'); // Not implemented

if ($search_id || $search_name) {
	$courses = CourseLogic::searchCoursesByIdAndName($search_id, $search_name, $search_description);
} else {
	$courses = CourseLogic::getCourses();
}

$dg_courses = &Page::getControlById('dg_courses');
$dg_courses->setData($courses);

?>