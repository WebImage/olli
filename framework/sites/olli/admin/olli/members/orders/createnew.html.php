<?php

// Load libraries
FrameworkManager::loadLibrary('store');
FrameworkManager::loadLibrary('mail');

// Load logic
FrameworkManager::loadLogic('coursemember');
FrameworkManager::loadLogic('member'); // OLLI member logic
FrameworkManager::loadLogic('memberterm');
FrameworkManager::loadLogic('course');
FrameworkManager::loadLogic('term');
FrameworkManager::loadLogic('order');
FrameworkManager::loadLogic('sku');
FrameworkManager::loadLogic('product');

// Load structs
FrameworkManager::loadStruct('store'); // For OrderStruct

$membership_id = Page::get('membershipid');
if (!$membership_id) Page::redirect('index.html');
if (!$user = Membership::getUser($membership_id)) Page::redirect('index.html');


$selected_member_type = Page::get('member_type');
$selected_courses = Page::get('courses', array());

if (Page::isPostBack()) {
	$order_items = array();
	$order_total = 0;
	
	if (empty($selected_member_type) && count($selected_courses) == 0) ErrorManager::addError('An order cannot be created without at least one membership type or course selected.');
	
	if (!ErrorManager::anyDisplayErrors()) {
		$order_struct = new OrderStruct();
		$order_struct->customer_id = $membership_id;
		$order_struct->email = $user->getEmail();
		$order_struct->total = 0;
		
		if (!empty($selected_member_type)) {
			$order_sku_struct = new OrderSkuStruct();
			$order_sku_struct->sku_id = $selected_member_type;
			$order_sku_struct->price = $order_sku_struct->total_price = Page::get('price_' . $selected_member_type, 0);
			$order_sku_struct->quantity = 1;
			array_push($order_items, $order_sku_struct);
			$order_struct->total += $order_sku_struct->price;
		}

		foreach($selected_courses as $selected_course) {
			$sku = SkuLogic::getSkuById($selected_course);
			$product = ProductLogic::getProductById($sku->product_id);

			$order_sku_struct = new OrderSkuStruct();
			$order_sku_struct->sku_id = $selected_course;
			$order_sku_struct->sku_code = $sku->code;
			$order_sku_struct->sku_name = $sku->name;
			$order_sku_struct->price = $order_sku_struct->total_price = Page::get('price_' . $selected_course, 0);
			$order_sku_struct->quantity = 1;
			$order_sku_struct->product_code = $product->code;
			$order_sku_struct->product_name = $product->name;

			array_push($order_items, $order_sku_struct);
			$order_struct->total += $order_sku_struct->price;
		}
		
		$order = new Order($order_struct);
		foreach($order_items as $order_item) {
			$order->addOrderItem($order_item);
		}
		
		$order->complete();
		
		$html_email = OrderHelper::getConfirmationHtmlEmail($order);

		$mail = new MailMessage();
		$mail->setFrom('no-reply@olli.csumb.edu');
		$mail->setSubject('OLLI Order #' . $order->getId() . ' confirmation');
		$mail->addRecipient($order->getEmail());
		$mail->setHtmlBody($html_email);
		$mail->send();

		Page::redirect('../view.html?membershipid=' . $membership_id);
	}
}



/**
 * Get the currently available membership types
 */
$member_types = MemberSkuLogic::getAvailableMemberTypes();

if ($member_types->getCount() > 0) {

	$term = TermLogic::getActiveRegistrationTerm();
	
	if (!MemberTermLogic::isMemberInTerm($membership_id, $term->id)) { // Make sure the user is not already a member - what would be the point of purchasing a membership if they are already a member
		$rs_member_types = new ResultSet();
		while ($member_type = $member_types->getNext()) {
			$member_type->selected = '';
			if (Page::get('member_type') == $member_type->sku_id) $member_type->selected = ' checked="true"'; // Make sure to check the box
			$rs_member_types->add($member_type);
		}
		$dl_member_types = Page::getControlById('dl_member_types');
		$dl_member_types->setData($rs_member_types);
	}	
}


/**
 * Get the courses for the current registration term
 */
$courses = CourseLogic::getActiveRegistrationCourses();
$course_term_ids = array_map(
	function(CourseSkuStruct $course) {
		return $course->object_id;
	},
	$courses->getAll()
);
$num_enrolled_lookup = CourseMemberLogic::createNumRegistrantsLookupForCourseSkuIds($course_term_ids);

$rs_courses = new ResultSet();
while ($course = $courses->getNext()) {
	$course->selected = '';
	$course->customer_price = Page::get('price_' . $course->sku_id, $course->price + $course->fee);

	if (is_array($selected_courses) && in_array($course->sku_id, $selected_courses)) {
		$course->selected = ' checked="true"';
	}

	$course->display_course_name = $course->course_name;

	if ($course->disable_registration == 1) {
		$course->display_course_name = '<span style="color: #c00;"><span style="text-decoration: line-through;">' . $course->display_course_name . '</span> <strong>(Registration Disabled)</strong></span>';
	}

	$num_enrolled = $num_enrolled_lookup->get($course->object_id);
	$course->num_enrolled = $num_enrolled ? $num_enrolled : 0;
	$course->enrollment_level = $course->stock_qty > 0 ? round($course->num_enrolled / $course->stock_qty * 100) : 0;
	$course->chart_enrollment_level = $course->enrollment_level;
	if ($course->chart_enrollment_level > 100) $course->chart_enrollment_level = 100;

	$rs_courses->add($course);
}

if ($dl_courses = Page::getControlById('dl_courses')) {
	$dl_courses->setData($rs_courses);
}

?>
