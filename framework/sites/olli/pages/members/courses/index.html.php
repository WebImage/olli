<?php

if (!$user = Membership::getUser()) Page::redirect('../index.html');

// Load logic
FrameworkManager::loadLogic('coursemember');

$courses = CourseMemberLogic::getCoursesByMembershipId($user->getId());

$dl_courses = &Page::getControlById('dl_courses');
$dl_courses->setData($courses);

?>