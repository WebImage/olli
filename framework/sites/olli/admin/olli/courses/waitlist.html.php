<?php

FrameworkManager::loadLogic('course');
FrameworkManager::loadLogic('coursewaitlist');

$course_term_id = Page::get('t');
$course_sku = CourseSkuLogic::getCourseSkuByObjectId($course_term_id);
$waitlist = CourseWaitlistLogic::getCourseWaitlistByCourseTermId($course_term_id);

/** @var LiteralControl $lbl_course_name */
$lbl_course_name = Page::getControlById('lbl_course_name');
if ($lbl_course_name) $lbl_course_name->setText($course_sku->course_name);

/** @var DataGridControl $dg_waitlist */
$dg_waitlist = Page::getControlById('dg_waitlist');
if ($dg_waitlist) $dg_waitlist->setData($waitlist);
