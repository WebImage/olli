<?php
FrameworkManager::loadLibrary('mail');
//1. User requests login code
//2. Code sent to user via email or text. Expiration of 10 minutes?
//3. User enters code or clicks link.  3 failed attempts.
//4. Clicked link will activate original session

use WebImage\String\Url;

FrameworkManager::loadLogic('loginmembership');
$code_sent = false;
$code = Page::get('code');
$email = Page::get('email');
ini_set('display_errors', 1); error_reporting(E_ALL);
if (Page::isPostBack()) {
	$email = Page::get('email');
	$phone = Page::get('phone');
	$agree_terms = (Page::get('agree_terms') == 'true');

	if (!empty($email) && !empty($phone)) {
		ErrorManager::addError('You must enter an email or phone number but not both');
	} else if (!$agree_terms) {
		ErrorManager::addError('You must agree to the Terms and Conditions in order to continue');
	} else {
		if (!empty($phone)) {
			$phone = preg_replace('/[^0-9]+/', '', $phone);
			if (strlen($phone) < 10) ErrorManager::addError('Please include your entire phone number, including area code');
			else {
				$code = LoginMembershipLogic::createLoginCodeForPhone($phone);

				if ($code === null) {
					ErrorManager::addError('An account was not found for the phone you entered');
				} else {
					SessionManager::set('login_code', $code);
					SessionManager::set('login_phone', $phone);

					/** @var \OLLI\TextMessage\IService $textService */
					$textService = FrameworkManager::getApplication()->getServiceManager()->get('OLLI\TextMessage\Service');

					$response = $textService->sendMessage([$phone], 'OLLI Login', 'Your login code is ' . $code);

					if ($response->success()) {
						Page::redirect('/login/pending.html');
					} else {
						ErrorManager::addError('There was an error sending your login code.  Please try another login message');
						foreach($response->getMessages() as $error) {
							ErrorManager::addError($error);
						}
						$message = new MailMessage();
						$message->setFrom(ConfigurationManager::get('EMAIL_FROM'));
						$message->setReplyTo(ConfigurationManager::get('EMAIL_FROM'));
						$message->addRecipient('rjones@corporatewebimage.com');
						$message->setSubject('OLLI Text Login Error');
						$message->setBody(implode("\n", $response->getMessages()));
						$message->send();
					}
				}
			}
		}
		if (!empty($email)) {
			if (!preg_match('/.+@.+\..+/', $email)) ErrorManager::addError('Invalid email');
			else {
				$code = LoginMembershipLogic::createLoginCodeForEmail($email);

				if ($code === null) {
					ErrorManager::addError('An account was not found for the email you entered');
				} else {
					$message = new MailMessage();
					$message->setFrom(ConfigurationManager::get('EMAIL_FROM'));
					$message->setReplyTo(ConfigurationManager::get('EMAIL_FROM'));
					$message->addRecipient($email);
					$message->setSubject('OLLI Login');



					$link = new Url((string)Page::getRequestedUrl());
					$link->setQueryString('');
					$link->setPath('/login/activate.html');
					$link->setQueryValues([
						'email' => $email,
						'code'  => $code
					]);

					$text = 'Dear Osher Lifelong Learning Institute student,' . PHP_EOL;
					$text . PHP_EOL;
					$text . 'A login request was submitted for the Osher Lifelong Learning Institute website.  If you did not submit this request please ignore this email' . PHP_EOL;
					$text .= PHP_EOL;
					$text .= 'To login click the link below.' . PHP_EOL;
					$text .= PHP_EOL;
					$text .= $link . PHP_EOL;
					$text .= 'Alternatively, you may also enter the code below if you left the login window open: ' . PHP_EOL;
					$text .= 'Code: ' . $code . PHP_EOL;
					$text .= PHP_EOL;
					$text .= 'Sincerely,' . PHP_EOL;
					$text .= '- OLLI Staff';

					$message->setBody($text);
					$message->send();

					SessionManager::set('login_code', $code);
					SessionManager::set('login_email', $email);

					Page::redirect('/login/pending.html');
				}
			}
		}
	}
} else if (!empty($code) && !empty($email)) {

	$membership = LoginMembershipLogic::getMemberhipByActiveLoginCode($code, $email);

	if ($membership) {
		$expiration = strtotime($membership->login_code_expiration);

		if (time() > $expiration) { // Expired
			ErrorManager::addError('Sorry, but the link you used has expired.  Please try logging in again');
		} else { // Valid -> Login
			$membership->login_code_activated++;
			$membership->login_code_activated = 1;
			LoginMembershipLogic::save($membership);
			Membership::loginAs($membership->id);
			Page::redirect('/?loggedin=true');
		}
	} else {
		ErrorManager::addError('Unknown login code.  If you tried to login multiple times then use the most recent email you received');
	}
}
