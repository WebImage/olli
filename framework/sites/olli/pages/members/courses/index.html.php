<?php

if (!$user = Membership::getUser()) Page::redirect('/login.html?returnpath=' . Page::getCurrentPageRequest()->getRequestedUrl());

// Load logic
FrameworkManager::loadLogic('coursemember');

$courses = CourseMemberLogic::getCoursesByMembershipId($user->getId());

$dl_courses = Page::getControlById('dl_courses');
$dl_courses->setData($courses);

?>