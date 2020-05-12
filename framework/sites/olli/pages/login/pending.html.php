<?php

define('ACTION_CHECKSTATUS', 'checkstatus');

$goto = ConfigurationManager::get('DIR_WS_HOME') . 'members/';

if ($return_path = Page::get('returnpath')) {
	$goto = $return_path;
} else if ($return_path = SessionManager::get('returnpath')) {
	$goto = $return_path;
}

Page::addScript('/assets/olli/js/jquery/jquery-3.2.1.min.js');

$email  = SessionManager::get('login_email');
$phone  = SessionManager::get('login_phone');
$action = Page::get('action');

$method = null;

if (!empty($email)) $method = 'email';
else if (!empty($phone)) $method = 'phone';
else {
	if (!empty($action) && $action != ACTION_CHECKSTATUS) {
		header('Content-type: application/json');
		echo json_encode([
			'success' => false,
			'reason' => 'invalid'
		]);
		exit;
	}
	Page::redirect('/?msg=' . urlencode('No pending logins'));
}

if ($action == 'checkstatus') {
	header('Content-type: application/json');
	$memberships = [];
	$code = SessionManager::get('login_code');

	if (!empty($email)) {
		$memberships = LoginMembershipLogic::getMembershipsByEmail($email);
	} else {
		$memberships = LoginMembershipLogic::getMembershipsByPhone($phone);
	}

	if (count($memberships) == 0) {

		if (Page::get('debug')) {
			echo '<pre>';
			echo 'Email: ' . $email . "\n";
			echo 'Phone: ' . $phone . "\n";
			print_r($memberships);
		}

		echo json_encode(['success' => false, 'reason' => 'no-users']);
		exit;
	} else {
		/** @var LoginMembershipStruct $membership */
		$activated_membership = null;
		$all_expired = true;

		foreach($memberships as $membership) {
			if ($membership->login_code == $code) {
				$expiration = strtotime($membership->login_code_expiration);
				if (time() < $expiration) {
					$all_expired = false;

					if ($membership->login_code_activated == 1) {
						$activated_membership = $membership;
						break;
					}
				}
			}
		}

		if ($activated_membership) {
			SessionManager::del('login_email');
			SessionManager::del('login_phone');
			SessionManager::del('login_code');
			Membership::loginAs($membership->id);
			echo json_encode(['success' => true]);
			exit;
		} else if ($all_expired) {
			echo json_encode(['success' => false, 'reason' => 'code-expired']);
			exit;
		} else {
			echo json_encode(['success' => false, 'reason' => 'pending-activation']);
			exit;
		}
	}
}