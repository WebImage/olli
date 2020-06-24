<?php

$code = Page::get('code');
$email = Page::get('email');
$phone = Page::get('phone');
$type = Page::get('type', ''); // empty or "ajax" when coming from pending.html

if ($type == 'ajax') {
	header('Content-type: application/json');
}

FrameworkManager::loadLogic('loginmember');

$error = '';
if (empty($code)) {
	$error = 'Missing code';
} else if (empty($phone) && empty($email)) {
	$error = 'Missing phone or email';
} else {

	if (!empty($phone)) $membership = LoginMembershipLogic::getMemberhipByLoginCodeAndPhone($code, $phone);
	else if (!empty($email)) $membership = LoginMembershipLogic::getMemberhipByLoginCodeAndEmail($code, $email);

	if ($membership) {

		$expiration = strtotime($membership->login_code_expiration);

		if (time() > $expiration) {
			$error = 'The login code you entered has expired';
		} else if ($membership->login_code_activated == 1) {
			$error = 'This login code has already been used';
		} else {
			$membership->login_code_activated = 1;
			LoginMembershipLogic::save($membership);
			Membership::loginAs($membership->id);

			if ($type == 'ajax') {
				echo json_encode(['success' => true]);
				exit;
			}
		}
	} else {
		$error = 'The login code you entered is invalid.  If you tried to login more than one time please use the most recent message received.';
	}
}

if (!empty($error)) {
	if ($type == 'ajax') {
		echo json_encode(['success' => false, 'error' => $error]);
		exit;
	} else {
		ErrorManager::addError($error);
	}
}