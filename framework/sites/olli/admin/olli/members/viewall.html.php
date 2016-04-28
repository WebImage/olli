<?php

/*
function normalize_student_phone_number($phone) {
	$phone = preg_replace('/[^0-9]+/', '', $phone);
	if (substr($phone, 0, 1) == 1) $phone = substr($phone, 1);
	if (strlen($phone) == 10) {
		return '(' . substr($phone, 0, 3) . ') ' . substr($phone, 3, 3) . '-' . substr($phone, 6, 4);
	} else if (strlen($phone) == 7) {
		return substr($phone, 0, 3) . '-' . substr($phone, 3, 4);
	} else return $phone;
}

*/
#FrameworkManager::loadLogic('memberprofile');
#$member_profiles = MemberProfileLogic::getMemberProfiles();

#$dg_member_profiles = &Page::getControlById('dg_member_profiles');
#$dg_member_profiles->setData($member_profiles);

?>