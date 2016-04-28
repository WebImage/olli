<?php

FrameworkManager::loadLogic('membership');

$membership_id = Page::get('membershipid');

if ($membership_id) {
	if (!$membership = Membership::getUser($membership_id)) Page::redirect('index.html');

	$roles = Roles::getRolesForUser($membership);
}

if (Page::isPostBack()) {
	$username = Page::get('username');
	$password = Page::get('password');
	$email = Page::get('email');
	
	if ($membership_id) { // Existing
		if (!ErrorManager::anyDisplayErrors()) {
			$membership->setUsername($username);
			$membership->setEmail($email);
			
			NotificationManager::addMessage('Username updated.');
			
			if (!empty($password)) {
				$membership->changePassword($password);
				NotificationManager::addMessage('Password updated.');
			}
			
			// Update membership
			Membership::updateUser($membership);
			Page::set('password', '');
		}
	} else { // New user
		FrameworkManager::loadDAO('membership');
		$membership_struct = new MembershipStruct();
		$membership_struct->enable = 1;
		$membership_struct->username = $username;
		$membership_struct->email = $email;
		$membership_struct->password = $password;
		
		if (empty($password)) NotificationManager::addMessage('The user account was created, but will not be active until it has been assigned a password.');
		
		if (!ErrorManager::anyDisplayErrors()) {
			$membership = Membership::createUser($membership_struct);
			Page::set('membershipid', $membership->getId());
			Page::set('password', '');
			NotificationManager::addMessage('User successfully created.');
		}
	}
} else {
	if ($membership_id) {
		$username = $membership->getUsername();
		$email = $membership->getEmail();
		Page::set('username', $username);
		Page::set('email', $email);
	}
}


?>