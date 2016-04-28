<?php

if (strtolower(ConfigurationManager::get('STORE_USE_SECURE_CHECKOUT')) != 'false') Page::requireSecureConnection();

// Load logic
FrameworkManager::loadLogic('membership');
FrameworkManager::loadLogic('memberprofile'); // OLLI member profile logic

// Load data structure
FrameworkManager::loadStruct('store');
FrameworkManager::loadStruct('memberprofile');

// Registration
$first_name		= Page::get('firstname');
$last_name		= Page::get('lastname');

$address1		= Page::get('address1');
$address2		= Page::get('address2');
$city			= Page::get('city');
$state			= Page::get('state');
$zip			= Page::get('zip');
$phone1			= Page::get('phone1');

$email			= Page::get('email');
$confemail		= Page::get('confemail');
$password		= Page::get('password');
$confpass		= Page::get('confpass');

$return_path = urlencode(ConfigurationManager::get('DIR_WS_HOME') . 'checkout/index.html');

if ($user = Membership::getUser()) Page::redirect('shipping.html');
else {
	$customer = Membership::getProvider();
	if ($customer->getCartTotalItems() == 0) Page::redirect(ConfigurationManager::get('DIR_WS_HOME') . 'shop/');
}

if (Page::isPostBack()) {
	// Registration email
	if (empty($first_name)) ErrorManager::addError('First name is required.');
	if (empty($last_name)) ErrorManager::addError('Last name is required.');
	
	if (empty($address1)) ErrorManager::addError('Address is required.');
	if (empty($city)) ErrorManager::addError('City is required.');
	if (empty($state)) ErrorManager::addError('State is required.');
	if (empty($zip)) ErrorManager::addError('Zip is required.');
	
	if (empty($phone1)) ErrorManager::addError('Phone is required.');
	else {
		$phone_numbers_only = preg_replace('/[^0-9]+/', '', $phone1);
		if (strlen($phone_numbers_only) < 10) ErrorManager::addError('Please be sure to include your area code as part of the phone number.');
	}
	
	if (empty($email)) ErrorManager::addError('Email is required.');
	else {
		if ($confemail != $email) {
			ErrorManager::addError('Your confirmation email does not match.');
		} else {
			$user_count = MembershipLogic::getNumMembershipsByUsername($email);
			if (!empty($user_count) && $user_count > 0) {
				ErrorManager::addError('The email you entered is already registered.  If you are already a user, please <a href="'.ConfigurationManager::get('DIR_WS_HOME') . 'login.html?returnpath=' . $return_path . '">login here</a>.');
			}
		}
	}
	
	if (empty($password)) {
		ErrorManager::addError('Password required.');
	} else if (empty($confpass)) {
		ErrorManager::addError('Confirmation password is required.');
	} else if ($password != $confpass) {
		ErrorManager::addError('Password and confirmation password do not match.');
	}
	
	if (!ErrorManager::anyDisplayErrors()) {	
		$membership = new MembershipStruct();
		$membership->email	= $email;
		$membership->enable	= 1;
		$membership->password	= $password;
		$membership->username	= $email;

		if ($membership_user = Membership::createUserAndLogin($membership)) {
			$member_profile = new MemberProfileStruct();
			$member_profile->membership_id = $membership_user->getId();
			$member_profile->fname	= $first_name;
			$member_profile->lname	= $last_name;
			
			$member_profile->addr1	= $address1;
			$member_profile->addr2	= $address2;
			$member_profile->city	= $city;
			$member_profile->state	= $state;
			$member_profile->zip	= $zip;
			$member_profile->phone1	= $phone1;
			
			$member_profile = MemberProfileLogic::save($member_profile);

			Page::redirect('shipping.html');
		} else {
			ErrorManager::addError('Unable to create account. Please contact support.');
		}
	}
}

?>