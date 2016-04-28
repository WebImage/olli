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
$time0 = FrameworkManager::getTime();
FrameworkManager::loadLogic('memberprofile');
$most_recent = Page::get('mostrecent', 30);
if (!is_numeric($most_recent)) $most_recent = 30;

$member_profiles = MemberProfileLogic::getRecentMemberProfiles($most_recent);
$time1 = FrameworkManager::getTime();

while ($member_profile = $member_profiles->getNext()) {
	$location = $member_profile->city;

	if (!empty($member_profile->city) && !empty($member_profiles->state)) $location .= ', ' . $member_profile->state;
	if (empty($location)) $location = 'N/A';
	
	$member_profile->location = $location;
	$member_profiles->setAt($member_profiles->getCurrentIndex(), $member_profile);
}

$dg_member_profiles = &Page::getControlById('dg_member_profiles');
$dg_member_profiles->setData($member_profiles);

?>