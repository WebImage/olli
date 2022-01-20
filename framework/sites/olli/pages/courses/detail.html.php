<?php

define('SESSION_WAITLIST_EMAIL', 'waitlist_email');
define('SESSION_WAITLIST_NAME', 'waitlist_name');
define('SESSION_WAITLIST_PHONE', 'waitlist_phone');

FrameworkManager::loadLibrary('functions');
FrameworkManager::loadLibrary('string.urlmanipulator');
FrameworkManager::loadLogic('course');
FrameworkManager::loadLogic('coursemember');
FrameworkManager::loadLogic('coursewaitlist');
FrameworkManager::loadLogic('member');
FrameworkManager::loadLogic('term');
if (Page::get('debug')) {
    ini_set('display_errors', 1);
    error_reporting(E_ALL);
}
if ($message = Page::get('message')) {
    NotificationManager::addMessage($message);
}
$course_sku_id = Page::get('course');
$action = Page::get('action');
$has_membership = false;
$require_membership = true;
$is_enrolled = false;
$is_registration_disabled = false;
$is_using_waitlist = false;
$is_in_waitlist = false;

/** @var MembershipUser $user */
$user = Membership::getUser();
$user_id = $user ? $user->getId() : null;

/** @var SqlCartMembershipProvider $customer */
$customer = Membership::getProvider();
//$items = $customer->get˜Cart()->getCartItems();

$t_member_types = MemberSkuLogic::getAvailableMemberTypes();
$member_types = new ResultSet();
while ($type = $t_member_types->getNext()) if ($type->enable == 1) $member_types->add($type);

if ($active_term = TermLogic::getActiveRegistrationTerm()) {

    FrameworkManager::loadLogic('memberterm');

    $has_membership = MemberTermLogic::isMemberOrMembershipInCart($customer, $active_term->id);

    /** @var CourseSkuStruct $course_sku_struct */
    if ($course_sku_struct = CourseLogic::getTermById($course_sku_id)) {
        if ($course_sku_struct->term_id != $active_term->id) Page::redirect(ConfigurationManager::get('DIR_WS_HOME') . 'courses/');

        $is_registration_disabled = ($course_sku_struct->disable_registration == 1);
		$is_course_full = CourseMemberLogic::isCourseFull($course_sku_struct);
        $is_using_waitlist = CourseMemberLogic::isCourseUsingWaitlist($course_sku_struct);

        if ($course_struct = CourseLogic::getCourseById($course_sku_struct->product_id)) {
        	$course_name = $course_struct->name;
        	if ($is_registration_disabled) $course_name .= ' <span style="color:#c00;">(Closed)</span>';
        	else if ($is_using_waitlist) $course_name .= '<span style="color: #c00;">(Waitlist)</span>';

            $lbl_course_name = Page::getControlById('course_name');
            $lbl_course_name->setText($course_name);

            $lbl_course_description = Page::getControlById('course_description');
            $lbl_course_description->setText('<p>' . nl2br($course_struct->description) . '</p>');

            $day_info = $course_sku_struct->day_info;
            if (empty($day_info)) $day_info = 'TBA';
            $lbl_course_day_info = Page::getControlById('course_day_info');
            $lbl_course_day_info->setText(htmlOrTextFormat($day_info));

            $location = $course_sku_struct->location;
            if (empty($location)) $location = 'TBA';
            $lbl_course_location = Page::getControlById('course_location');
            $lbl_course_location->setText(htmlOrTextFormat($location));

            $lbl_course_price = Page::getControlById('course_price');
            $lbl_course_price->setText('$' . number_format($course_sku_struct->price, 2) );

            $lbl_course_fee = Page::getControlById('course_fee');
            $lbl_course_fee->setText('$' . number_format($course_sku_struct->fee, 2) );

            $lbl_course_facilitator = Page::getControlById('course_facilitator');
            $lbl_course_facilitator->setText(htmlOrTextFormat($course_sku_struct->facilitator));

            if (intval($course_sku_struct->fee) == 0 && intval($course_sku_struct->price) == 0) $require_membership = false;
            Page::set('option', $course_sku_id);
	        Page::set('option2', $course_sku_id);
        }
    }

    // Check whether student is already enrolled in this course
	if ($user) {
		if (CourseLogic::isMemberInCourse($user->getId(), $course_sku_id)) {
			$is_enrolled = true;
		}
	}
}

$course_term_id = $course_sku_struct->object_id;

if ($action == 'addtowaitlist') {
	$name = Page::get('waitlist_name');
	$email = Page::get('waitlist_email');
	$phone = Page::get('waitlist_phone');

	if (empty($name)) ErrorManager::addError('Name is required');
	if (empty($email)) ErrorManager::addError('Email is required');
	else if (!preg_match('/.+@.+\..+/', $email)) ErrorManager::addError('Verify your email address');
	if (empty($phone)) ErrorManager::addError('Phone is required');
	else {
		$check_phone = preg_replace('/[^0-9]+/', '', $phone);
		if (strlen($check_phone) < 10) ErrorManager::addError('Make sure to include an area code in your phone number');
	}

	if (!ErrorManager::anyDisplayErrors()) {
		/**
		 * id
		 * object_id
		 * term_id
		 * sku_id
		 * product_id
		 */
		CourseWaitlistLogic::register($course_term_id, $user_id, $name, $email, $phone);
		$redirect_url = PathManager::getCurrentUrl();
		$redirect_url = CWI_STRING_UrlManipulator::appendUrl($redirect_url, 'message', 'You have been successfully added to the waitlist');
		SessionManager::set(SESSION_WAITLIST_EMAIL, $email);
		SessionManager::set(SESSION_WAITLIST_NAME, $name);
		SessionManager::set(SESSION_WAITLIST_PHONE, $phone);
		SessionManager::set('waitlist_' . $course_term_id, true);
		Page::redirect($redirect_url);
	}
} else {
	Page::set(SESSION_WAITLIST_NAME, SessionManager::get(SESSION_WAITLIST_NAME));
	Page::set(SESSION_WAITLIST_PHONE, SessionManager::get(SESSION_WAITLIST_PHONE));
	Page::set(SESSION_WAITLIST_EMAIL, SessionManager::get(SESSION_WAITLIST_EMAIL));
	if (SessionManager::get('waitlist_' . $course_term_id) === true) {
		$is_in_waitlist = true;
	}
}

$debug_can_enroll = Page::get('canenroll', null);
if (null !== $debug_can_enroll) $has_membership = ($debug_can_enroll == 'true');