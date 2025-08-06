<?php

use WebImage\String\Url;

if (Page::get('logout')) {
	NotificationManager::addMessage('You have been successfully logged out.');
	Membership::logOut();

	$return_path = Page::get('returnpath');
	if ($return_path) Page::redirect($return_path);
	Page::redirect('/');
	exit;
}

Page::redirect('/login/');

if (Page::isPostBack()) {
	$login = Page::getStruct('membership');
	$username = $login->username;
	$password = $login->password;

	$agree_terms = (Page::get('agree_terms') == 'true');

//	if (!$agree_terms) {
//		ErrorManager::addError('You must agree to the Terms and Conditions in order to continue');
//	} else {
	if ($membership = Membership::validateUser($username, $password)) {
		// Require user to agree to terms - except for admin users
		$is_admin = Roles::isUserInRole('AdmBase', $membership->getId());
		if (!$is_admin && !$agree_terms) {
			ErrorManager::addError('You must agree to the Terms and Conditions in order to continue');
		} else {
			$first_agree_terms = Membership::getParameter('first_agree_terms', $membership->getId());
			if (!$first_agree_terms) {
				Membership::setParameter('first_agree_terms', date('Y-m-d H:i:s'), $membership->getId());
			}
			Membership::setParameter('agree_terms', date('Y-m-d H:i:s'), $membership->getId());

			$last_login = $membership->getLastLogin();

			$tm_last_login = empty($last_login) ? null : strtotime($last_login);
			$tm_require_update = strtotime('-1 year'); // The user must verify their profile information if they have not logged in since this date.
			$require_profile_update = $tm_last_login === null || $tm_last_login < $tm_require_update;

			if ($require_profile_update && !$is_admin) {
				$return_path = Page::get('returnpath');
				if (SessionManager::get('returnpath')) $return_path = SessionManager::get('returnpath');
				if (empty($return_path)) $return_path = '/';
				if (!empty($return_path)) SessionManager::set('returnpath', $return_path);

				SessionManager::set('updateprofile', $membership->getId());
				Page::redirect('/members/editprofile.html');
			}

			// Now that we have a valid user, log them in and update $membership with logged in version of membership
			$membership = Membership::loginAs($membership->getId());

			$goto = ConfigurationManager::get('DIR_WS_HOME') . 'account/';

			if ($return_path = Page::get('returnpath')) {
				$goto = $return_path;
			} else if ($return_path = SessionManager::get('returnpath')) {
				$goto = $return_path;
				SessionManager::del('returnpath');
			} else {
				if ($start_page = Roles::getStartPage()) $goto = $start_page;
				else if (Roles::isUserInRole('AdmBase')) $goto = ConfigurationManager::get('DIR_WS_ADMIN');
			}

			Page::redirect($goto);
		}
	} else {
		ErrorManager::addError('Invalid username/password credentials.  Please remember that new accounts are required starting in 2025.  If you had an account prior to 2025, you will need to create a new one by visiting the "Register for Courses" button and selecting a course.');
	}
} else if (Page::get('logout')) {
	NotificationManager::addMessage('You have been successfully logged out.');
	Membership::logOut();

	$return_path = Page::get('returnpath');
	if ($return_path) Page::redirect($return_path);
} else {
	if (Page::get('usepassword')) SessionManager::set('use-password', Page::get('usepassword') == 'true');

	$goto = ConfigurationManager::get('DIR_WS_HOME') . 'members/';

	if ($return_path = Page::get('returnpath')) {
		$goto = $return_path;
	} else if ($return_path = SessionManager::get('returnpath')) {
		$goto = $return_path;
		SessionManager::del('returnpath');
	} else {
		if ($start_page = Roles::getStartPage()) $goto = $start_page;
		else if (Roles::isUserInRole('AdmBase')) $goto = ConfigurationManager::get('DIR_WS_ADMIN');
	}

	// Prevent user from using this unless they have opted to not use the new /login/ interface
	if (!SessionManager::get('use-password')) Page::redirect('/login/?returnpath=' . urlencode($goto));
}