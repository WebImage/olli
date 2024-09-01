<?php

$today = SessionManager::get('overridetoday', date('m/d/Y'));
$display_today = date('m/d/Y', strtotime($today));

FrameworkManager::loadDAO('passwordreset');
$reset_dao = new PasswordResetDAO();

$mark_sent = Page::get('marksent');
if ($mark_sent) {
	$reset = $reset_dao->load($mark_sent);
	if ($reset) {
		$reset->sent = 1;
		$reset_dao->save($reset);
	}
}

$resets = $reset_dao->getRecent();

$resource_emails = ResourceEmailLogic::getCurrentResourceEmails();