<?php

use OLLI\String\PhoneHelper;

if (Membership::getUser()) {
	Page::redirect('/members/');
}

//// Load logic
//FrameworkManager::loadLogic('membership'); // Core membership logic
//FrameworkManager::loadLogic('member'); // OLLI member logic
//FrameworkManager::loadLogic('memberterm'); // OLLI member logic
//FrameworkManager::loadLogic('memberprofile'); // OLLI member profile logic
//// Load data structure
//FrameworkManager::loadStruct('membership');
FrameworkManager::loadStruct('memberprofile');

/** @var MemberProfileStruct $profile */
$email       = Page::get('email');
$username    = Page::get('username');
$password    = Page::get('password');
$conf_pass   = Page::get('confpass');
$agree_terms = Page::get('agree_terms', 'false');
$profile     = Page::getStruct('memberprofile');

$return_path = Page::get('returnpath');
if (SessionManager::get('returnpath')) {
	$return_path = SessionManager::get('returnpath');
}
if (empty($return_path)) $return_path = '/members/?welcome=true';

/**
 * Handle Posted Data
 */
if (Page::isPostBack()) {
	if (empty($profile->fname)) ErrorManager::addError('Please enter your first name.');
	if (empty($profile->lname)) ErrorManager::addError('Please enter your last name.');
	if (empty($profile->addr1)) ErrorManager::addError('Please enter your address.');
	if (empty($profile->city)) ErrorManager::addError('Please enter your city.');

	// State
	if (empty($profile->state)) ErrorManager::addError('Please enter your state.');
	else if (!preg_match('/^[A-Z]{2}$/i', $profile->state)) ErrorManager::addError('State should be a two-character state abbreviation.');

	if (empty($profile->zip)) ErrorManager::addError('Please enter your zip code.');

	// Phone
	if (empty($profile->phone1)) ErrorManager::addError('Please enter your phone number.');
	else if (!PhoneHelper::validate($profile->phone1)) ErrorManager::addError('Please enter a valid phone number.');

	// Email
	if (empty($email)) ErrorManager::addError('Please enter your email address.');
	else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) ErrorManager::addError('Please enter a valid email address.');
	else {
		$email_count = MembershipLogic::getNumMembershipsByEmail($email);
		// If a membership already exists with this email addres, throw an error; only display if the user error above is not shown
		if ($email_count > 0) ErrorManager::addError('The email you entered is already in use.  Please double check that you have not already created an account.');
	}

	// Username
	if (empty($username)) ErrorManager::addError('Please enter a username.');
	else if (strlen($username) < 5) ErrorManager::addError('Username must be at least 5 characters long.');
	else {
		$user_count = MembershipLogic::getNumMembershipsByUsername($username);

		if ($user_count > 0) ErrorManager::addError('The username you entered is already being used.  Please double check that you have not already created an account.');
	}

	if (empty($password)) ErrorManager::addError('Please enter a password.');
	else if (strlen($password) < 6) ErrorManager::addError('Password must be at least 6 characters long.');
	else if ($password != $conf_pass) ErrorManager::addError('The confirmation password does not match the password entered.');

	if ($agree_terms != 'true') ErrorManager::addError('You must agree to the Terms and Conditions in order to continue.');

	if (!ErrorManager::anyDisplayErrors()) {
		$membership_struct                = new MembershipStruct();
		$membership_struct->email         = $email;
		$membership_struct->enable        = 1;
		$membership_struct->password      = $password;
		$membership_struct->username      = $username;
		$membership_struct->last_login    = date('Y-m-d H:i:s');
		$membership_struct->last_activity = date('Y-m-d H:i:s');

		/** @var MembershipUser $membership */
		if ($membership = Membership::createUserAndLogin($membership_struct)) {
			$profile->membership_id = $membership->getId();
			MemberProfileLogic::save($profile);

			/**
			 * Record Terms and Conditions agreement
			 */
			$first_agree_terms = Membership::getParameter('first_agree_terms');
			if (!$first_agree_terms) {
				Membership::setParameter('first_agree_terms', date('Y-m-d H:i:s'));
			}
			Membership::setParameter('agree_terms', date('Y-m-d H:i:s'));

			Page::redirect($return_path);
		} else {
			ErrorManager::addError('Unable to create account. Please contact support.');
		}
	}
}