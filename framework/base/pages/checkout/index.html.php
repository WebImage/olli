<?php

if (strtolower(ConfigurationManager::get('STORE_USE_SECURE_CHECKOUT')) != 'false') Page::requireSecureConnection();

FrameworkManager::loadLogic('membership');
FrameworkManager::loadStruct('store');

// Registration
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
			Page::redirect('shipping.html');
		} else {
			ErrorManager::addError('Unable to create account. Please contact support.');
		}
	}
}

?>