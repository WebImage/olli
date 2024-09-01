<?php

$course_id = Page::get('c');
if (empty($course_id) || !is_numeric($course_id)) {
	Page::redirect('/?invalid=missingcourse');
}
/** @var CourseSkuStruct $course_sku */
$course_sku = CourseLogic::getTermById($course_id);
$course = null;

if ($course_sku) {
	if ($course_sku->show_resources != 1) {
		Page::redirect('/courses/resources/?invalid=noresources');
	}
	$course = CourseLogic::getCourseById($course_sku->product_id);
}

/**
 * Make sure the user is registered or has "registered" for the resources
 */
/** @var MembershipUser|null $user */
$user = Membership::getUser();
if ($user) {
	$resource_email = $user->getEmail();
	ResourceEmailLogic::create($resource_email, $course_id, $user->getId());
} else {
	$resource_email = SessionManager::get('resource_email_' . $course_sku->id);
}

if (empty($resource_email)) Page::redirect('/courses/resources/register.html?c=' . $course_id);
