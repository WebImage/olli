<?php

if (!$user = Membership::getUser()) Page::redirect('/login.html?returnpath=' . Page::getCurrentPageRequest()->getRequestedUrl());

// Load logic
FrameworkManager::loadLogic('coursemember');

$limit_term_ids = [];
if ($term = TermLogic::getActiveRegistrationTerm()) $limit_term_ids[] = $term->id;
if ($term = TermLogic::getActiveTerm()) $limit_term_ids[] = $term->id;

$courses = CourseMemberLogic::getCoursesByMembershipId($user->getId(), false, $limit_term_ids);

$dl_courses = Page::getControlById('dl_courses');
$dl_courses->setData($courses);