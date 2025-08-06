<?php

FrameworkManager::loadLogic('membership');
FrameworkManager::loadDAO('passwordreset');

$email		= Page::get('email'); // Retrieve form only
$conf_email	= Page::get('confemail'); // Retrieve form only
$verify		= Page::get('verify'); // Retrieve form only
$pass		= Page::get('pass'); // Reset form only
$conf_pass	= Page::get('confpass'); // Reset form only

$form_mode = ($conf_email & $verify) ? 'reset' : 'retrieve';

// Set default form visibility
$retrievepassword	 = Page::getControlById('retrievepassword');
$retrievepassword->visible(false);

$resetpassword		 = Page::getControlById('resetpassword');
$resetpassword->visible(false);

$emailsent		= Page::getControlById('emailsent');
$emailsent->visible(false);

$passwordreset		= Page::getControlById('passwordreset');
$passwordreset->visible(false);

switch ($form_mode) {
	case 'reset':

		// Make sure all required fields are present
		if (empty($conf_email) || empty($verify)) Page::redirect(ConfigurationManager::get('DIR_WS_HOME'));

		$resetpassword->visible(true);

		$memberships = MembershipLogic::searchMemberships(null, $conf_email);
		if ($memberships->getCount() != 1) Page::redirect(ConfigurationManager::get('DIR_WS_HOME'));;
		$check_membership = $memberships->getAt(0);
		if ($check_membership->login_key != $verify) ErrorManager::addError('There is a problem with your password reset link.  Try copying and pasting the entire link into your browser.');

		if (Page::isPostBack()) {
			if (strlen($pass) < 6) ErrorManager::addError('Your password must be at least 6 characters.');
			else if ($conf_pass != $pass) ErrorManager::addError('The confirmation password you entered did not match.');

			if (!ErrorManager::anyDisplayErrors()) {
				$user = Membership::getUser($check_membership->id);
				$user->changePassword($pass);

				Membership::updateUser($user);

				$resetpassword->visible(false);
				$passwordreset->visible(true);
			}
		}

		break;

	case 'retrieve':
		$retrievepassword->visible(true);

		if (Page::isPostBack()) {
			if (empty($email)) ErrorManager::addError('Please specify an email account.');
			else {
				if (!preg_match('/.*?@.*\..{2,}/', $email)) ErrorManager::addError('Please enter a valid email address.');
			}
			if (!ErrorManager::anyDisplayErrors()) {
				$memberships = MembershipLogic::searchMemberships(null, $email);
				$count_memberships = $memberships->getCount();

				if ($count_memberships == 0) {
					ErrorManager::addError('We could not locate an account with the email address you entered.  Please try again.');
				} else if ($count_memberships == 1) {
					/** @var MembershipStruct $check_membership */
					$check_membership = $memberships->getAt(0);
					$login_key = $check_membership->login_key;
					$body = '* * * * * * * * * * * * * * * * * * * * * * 

     DO NOT RESPOND - AUTOMATED MESSAGE 

* * * * * * * * * * * * * * * * * * * * * *

This is an automated message sent to you because you recently requested to reset your password on the Osher Lifelong Learning Institute website.  Please click the link below to reset your password:

https://' . ConfigurationManager::get('DOMAIN') . ConfigurationManager::get('DIR_WS_HOME') . 'members/forgotpassword.html?confemail=' . urlencode($email) . '&verify=' . urlencode($login_key) . '

Please DO NOT RESPOND to this automated message as it is not a manned account.';

					$headers = [];
					$header_from = 'no-reply@' . ConfigurationManager::get('DOMAIN');
					$headers[] = 'From: ' . $header_from;
					$headers[] = 'Reply-to: ' . $header_from;
					mail($email, 'OLLI Password Reset', $body, implode("\n", $headers), '-f ' . $header_from);
					$emailsent->visible(true);
					$retrievepassword->visible(false);
					$reset_dao = new PasswordResetDAO();
					$reset_dao->createEntry($check_membership->id, $check_membership->email, $body);
				} else if ($count_memberships > 1) {
					ErrorManager::addError('There was more than one account associated with the email address you entered.  Please contact us to help fix this problem.');
				}

				// If the email sent content is not shown, show the password retrieval form
			}
		}

		break;
}

?>
