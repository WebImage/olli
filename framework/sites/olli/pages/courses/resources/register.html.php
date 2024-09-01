<?php

$course_sku_id = Page::get('c');
$email = Page::get('email');

if (empty($course_sku_id) || !is_numeric($course_sku_id)) {
	Page::redirect('/?invalid=missingcourse');
}
/** @var CourseSkuStruct|null $course_sku */
$course_sku = CourseLogic::getTermById($course_sku_id);
/** @var CourseStruct|null $course */
$course = null;

if ($course_sku) {
	if ($course_sku->show_resources != 1) {
		Page::redirect('/courses/resources/?invalid=noresources');
	}
	$course = CourseLogic::getCourseById($course_sku->product_id);
}

if (Page::isPostBack()) {
	$email = Page::get('email');

	$membership_id = null;
	$user = Membership::getUser();
	if ($user) $membership_id = $user->getId();

	if (!preg_match('/.+@.+\..+/', $email)) {
		ErrorManager::addError('A valid email is required');
	}

	if (!ErrorManager::anyDisplayErrors()) {
		ResourceEmailLogic::create($email, $course_sku_id, $membership_id);
		SessionManager::set('resource_email', $email);
		SessionManager::set('resource_email_' . $course_sku->id, $email);
		Page::redirect('/courses/resources/view.html?c=' . $course_sku_id);
	}
} else {
	Page::set('email', SessionManager::get('resource_email', ''));
}