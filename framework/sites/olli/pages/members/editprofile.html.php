<?php

use OLLI\String\PhoneHelper;

$user    = Membership::getUser();
$user_id = SessionManager::get('updateprofile'); // Allow a user that has been validated, but not logged in because they require a profile update/verification

$return_path = null;
if (!$user && !empty($user_id)) $user = Membership::getUser($user_id);

if (!$user) Page::redirect('/login.html');

if (Page::isPostBack()) {
	/** @var MemberProfileStruct $profile */
	$profile = Page::getStruct('memberprofile');

	if (empty($profile->fname)) ErrorManager::addError('Please enter your first name.');
	if (empty($profile->lname)) ErrorManager::addError('Please enter your last name.');
	if (empty($profile->addr1)) ErrorManager::addError('Please enter your address.');
	if (empty($profile->city)) ErrorManager::addError('Please enter your city.');
	if (empty($profile->state)) ErrorManager::addError('Please enter your state.');
	if (empty($profile->zip)) ErrorManager::addError('Please enter your zip code.');
//	if (!empty($profile->age) && ( (is_numeric($profile->age) && ($profile->age < 0 || $profile->age > 120)) || !is_numeric($profile->age) )) ErrorManager::addError('Please enter a valid age.');
//	if (!empty($profile->gender) && strlen($profile->gender) > 2) ErrorManager::addError('Please select a gender');

	if (empty($profile->phone1)) ErrorManager::addError('Please enter a contact phone number.');
	else if (!PhoneHelper::validate($profile->phone1)) ErrorManager::addError('Please enter a valid phone number in the format (###) ###-####.');

	if (!ErrorManager::anyDisplayErrors()) {
		$profile->membership_id = $user->getId(); // Make sure the profile is associated with the user.

		MemberProfileLogic::save($profile);

		$return_path = Page::get('returnpath');
		if (SessionManager::get('returnpath')) {
			$return_path = SessionManager::get('returnpath');
			SessionManager::del('returnpath');
		}
		if (empty($return_path)) $return_path = '/members/';

		if ($user_id) {
			$user = Membership::loginAs($user_id);
			$now = date('Y-m-d H:i:s');
			$user->setLastActivity($now);
			$user->setLastLogin($now);
			Membership::updateUser($user);
		}

		Page::redirect($return_path);
	}

} else {
	$profile = MemberProfileLogic::getMemberProfileByMembershipId($user->getId());
	Page::setStruct('memberprofile', $profile);
}
//$rs_months = ResultSetHelper::buildResultSetFromArray( array('' => '-- Select Month --', 1=>'January', 2=>'February', 3=>'March', 4=>'April', 5=>'May', 6=>'June', 7=>'July', 8=>'August', 9=>'September', 10=>'October', 11=>'November', 12=>'December') );
//$cbo_birth_month = Page::getControlById('birth_month');
//$cbo_birth_month->setData($rs_months);