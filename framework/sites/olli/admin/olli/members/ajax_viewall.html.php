<?php

function normalize_student_phone_number($phone) {
	$phone = preg_replace('/[^0-9]+/', '', $phone);
	if (substr($phone, 0, 1) == 1) $phone = substr($phone, 1);
	if (strlen($phone) == 10) {
		return '(' . substr($phone, 0, 3) . ') ' . substr($phone, 3, 3) . '-' . substr($phone, 6, 4);
	} else if (strlen($phone) == 7) {
		return substr($phone, 0, 3) . '-' . substr($phone, 3, 4);
	} else return $phone;
}


FrameworkManager::loadLogic('membership');
FrameworkManager::loadLogic('memberprofile');

$first_name = Page::get('first');
$last_name = Page::get('last');
$email = Page::get('email');

$dl_member_profiles = &Page::getControlById('dl_member_profiles');

if (!empty($first_name) || !empty($last_name)) {
	$rs_member_profiles = MemberProfileLogic::getMemberProfilesByFirstNameAndLastName($first_name, $last_name);
} else {
	$rs_member_profiles = new ResultSet();
}

if (!empty($email)) {
	$memberships = MembershipLogic::getMembershipsByUsernameOrEmail($email);
	while ($membership = $memberships->getNext()) {
		$member_profile = MemberProfileLogic::getMemberProfileByMembershipId($membership->id);
		$rs_member_profiles->add($member_profile);
	}
}

$dl_member_profiles->setData($rs_member_profiles);

/*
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
*/
?>