<?php
NotificationManager::addMessage('Please check your SPAM folder if you do not receive the email in your inbox.');

if (Page::isPostBack()) {
	$login = Page::getStruct('membership');
	$username = $login->username;
	$password = $login->password;

	$agree_terms = (Page::get('agree_terms') == 'true');

	if (!$agree_terms) {
		ErrorManager::addError('You must agree to the Terms and Conditions in order to continue');
	} else {

		if ($membership = Membership::validateUser($username, $password)) {
			$first_agree_terms = Membership::getParameter('first_agree_terms');
			if (!$first_agree_terms) {
				Membership::setParameter('first_agree_terms', date('Y-m-d H:i:s'));
			}
			Membership::setParameter('agree_terms', date('Y-m-d H:i:s'));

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
		} else {
			ErrorManager::addError('Invalid username/password credentials');
		}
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