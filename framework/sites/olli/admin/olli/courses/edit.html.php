<?php

FrameworkManager::loadLogic('course');
FrameworkManager::loadLogic('meta');

$course = Page::getStruct('course');

if (Page::isPostBack()) {
	$course->enable = Page::get('course_enabled', 0);

	if (empty($course->name)) ErrorManager::addError('Please enter a name for the course to be added.');
	if (empty($course->description)) ErrorManager::addError('Please add a description for this course.');
	
	if (!ErrorManager::anyDisplayErrors()) {
		$new = empty($course->id);

		$meta_class = MetaLogic::getMetaClassByName('CourseProduct');
		$course->meta_class_id = $meta_class->id;

		$course = CourseLogic::save($course);

        $messages = DebugDBManager::getMessages();print_r($messages);

		if ($new) {
			Page::redirect('view.html?new=true&cid=' . $course->id);
		} else {
			Page::redirect('index.html');
		}
	}
} else {
	
	if ($course_id = Page::get('cid')) {
		$course = CourseLogic::getCourseById($course_id);
		Page::set('course_enabled', $course->enable);
	} else {
		Page::set('course_enabled', 1);
	}
}

Page::setStruct('course', $course);

?>