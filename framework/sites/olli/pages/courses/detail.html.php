<?php
FrameworkManager::loadLibrary('functions');
FrameworkManager::loadLogic('course');
FrameworkManager::loadLogic('member');
FrameworkManager::loadLogic('term');
if (Page::get('debug')) {
    ini_set('display_errors', 1);
    error_reporting(E_ALL);
}
if ($message = Page::get('message')) {
    MessageManager::addMessage($message);
}
$course_sku_id = Page::get('course');
$has_membership = false;
$require_membership = true;
$is_enrolled = false;
$is_registration_disabled = false;

/** @var SqlCartMembershipProvider $customer */
$customer = Membership::getProvider();
//$items = $customer->get˜Cart()->getCartItems();

$t_member_types = MemberSkuLogic::getAvailableMemberTypes();
$member_types = new ResultSet();
while ($type = $t_member_types->getNext()) if ($type->enable == 1) $member_types->add($type);

if ($active_term = TermLogic::getActiveRegistrationTerm()) {

    FrameworkManager::loadLogic('memberterm');

    $has_membership = MemberTermLogic::isMemberOrMembershipInCart($customer, $active_term->id);

    if ($course_sku_struct = CourseLogic::getTermById($course_sku_id)) {
        if ($course_sku_struct->term_id != $active_term->id) Page::redirect(ConfigurationManager::get('DIR_WS_HOME') . 'courses/');

        $is_registration_disabled = ($course_sku_struct->disable_registration == 1);

        if ($course_struct = CourseLogic::getCourseById($course_sku_struct->product_id)) {
        	$course_name = $course_struct->name;
        	if ($is_registration_disabled) $course_name .= ' <span style="color:#c00;">(Closed)</span>';

            $lbl_course_name = &Page::getControlById('course_name');
            $lbl_course_name->setText($course_name);

            $lbl_course_description = &Page::getControlById('course_description');
            $lbl_course_description->setText('<p>' . nl2br($course_struct->description) . '</p>');

            $day_info = $course_sku_struct->day_info;
            if (empty($day_info)) $day_info = 'TBA';
            $lbl_course_day_info = &Page::getControlById('course_day_info');
            $lbl_course_day_info->setText(htmlOrTextFormat($day_info));

            $location = $course_sku_struct->location;
            if (empty($location)) $location = 'TBA';
            $lbl_course_location = &Page::getControlById('course_location');
            $lbl_course_location->setText(htmlOrTextFormat($location));

            $lbl_course_price = &Page::getControlById('course_price');
            $lbl_course_price->setText('$' . number_format($course_sku_struct->price, 2) );

            $lbl_course_fee = &Page::getControlById('course_fee');
            $lbl_course_fee->setText('$' . number_format($course_sku_struct->fee, 2) );

            $lbl_course_facilitator = &Page::getControlById('course_facilitator');
            $lbl_course_facilitator->setText(htmlOrTextFormat($course_sku_struct->facilitator));

            if (intval($course_sku_struct->fee) == 0 && intval($course_sku_struct->price) == 0) $require_membership = false;
            Page::set('option', $course_sku_id);
        }
    }

    // Check whether student is already enrolled in this course
	if ($user = Membership::getUser()) {
		if (CourseLogic::isMemberInCourse($user->getId(), $course_sku_id)) {
			$is_enrolled = true;
		}
	}
}

$debug_can_enroll = Page::get('canenroll', null);
if (null !== $debug_can_enroll) $has_membership = ($debug_can_enroll == 'true');
