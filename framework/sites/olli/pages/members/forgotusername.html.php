<?php

FrameworkManager::loadLogic('membership');

$email		= Page::get('email'); // Retrieve form only
//$conf_email	= Page::get('confemail'); // Retrieve form only
$verify		= Page::get('verify'); // Retrieve form only
//$pass		= Page::get('pass'); // Reset form only
//$conf_pass	= Page::get('confpass'); // Reset form only

// Set default form visibility
$ctl_retrieve_username = Page::getControlById('retrieveusername');
$ctl_email_sent = Page::getControlById('emailsent');

$ctl_email_sent->visible(false);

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
        } else {

            $check_membership = $memberships->getAt(0);
            $login_key = $check_membership->login_key;

            $unique_usernames = array();

            while ($membership = $memberships->getNext()) {
                $username = $membership->username;
                if (empty($username)) $username = $membership->email;

                if (!isset($unique_usernames[$username])) $unique_usernames[$username] = 0;
                $unique_usernames[$username]++;
            }

            $body = '* * * * * * * * * * * * * * * * * * * * * *' . PHP_EOL;
            $body .= PHP_EOL;
            $body .= '     DO NOT RESPOND - AUTOMATED MESSAGE' . PHP_EOL;
            $body .= PHP_EOL;
            $body .= '* * * * * * * * * * * * * * * * * * * * * *' . PHP_EOL;
            $body .= PHP_EOL;

            $body .= 'You have ' . $memberships->getCount() . ' username(s) associated with this email address: ' . PHP_EOL;

            foreach($unique_usernames as $username => $count) {
                $login_link = 'https://' . ConfigurationManager::get('DOMAIN') . ConfigurationManager::get('DIR_WS_HOME') . 'login.html?username=' . urlencode($username);
                $body .= PHP_EOL;
                $body .= 'USERNAME: ' . $username . PHP_EOL;
                $body .= 'LOGIN LINK: ' . $login_link . PHP_EOL;

                if ($count > 1) {
                    $body .= 'NOTE: There appears to be more than one account with the username ' . $username . '.  Please contact support to ask them to merge your account' . PHP_EOL;
                }
            }

            $body .= PHP_EOL;
            $body .= 'Please DO NOT RESPOND to this automated message as it is not monitored.' . PHP_EOL;

            $headers = [];
            $header_from = 'no-reply@' . ConfigurationManager::get('DOMAIN');
            $headers[] = 'From: ' . $header_from;
            $headers[] = 'Reply-to: ' . $header_from;
            mail($email, 'OLLI Username Reminder', $body, implode("\n", $headers), '-f ' . $header_from);
            $ctl_email_sent->visible(true);
            $ctl_retrieve_username->visible(false);
        }
    }
}
