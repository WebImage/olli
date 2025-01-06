<?php
// Load required libraries
FrameworkManager::loadLibrary('store');
// Load required logic
FrameworkManager::loadLogic('memberprofile');
FrameworkManager::loadLogic('memberterm');
FrameworkManager::loadLogic('coursemember');
FrameworkManager::loadLogic('coursecredit');
FrameworkManager::loadLogic('order');
FrameworkManager::loadLogic('term');
FrameworkManager::loadLogic('course');

$active_term = TermLogic::getActiveRegistrationTerm();

if (!$membership_id = Page::get('membershipid')) Page::redirect('index.html');
if (!$membership_user = Membership::getUser($membership_id)) Page::redirect('index.html');
if (Page::get('debug') == 1) {
	FrameworkManager::loadLibrary('store');
	FrameworkManager::loadLogic('cart');

	$cart_items = CartLogic::getCartByCustomerId($membership_user->getId());

	$shopping_cart = new ShoppingCart();
	$shopping_cart->setMembershipId($membership_user->getId());

	while ($cart_item = $cart_items->getNext()) {

		$parameters = array();
		$rs_params = CartLogic::getCartParametersByCartId($cart_item->id);
		while ($parameter = $rs_params->getNext()) {
			array_push($parameters, $parameter);
		}

		$shopping_cart->addCartItemByStruct($cart_item, $parameters);
	}

	echo 'Count: ' . count($shopping_cart->getCartItems()) . '<br/>' . PHP_EOL;
	$cart_items = $shopping_cart->getCartItems();
	echo 'Count: ' . $cart_items->getCount() . '<br/>' . PHP_EOL;
	echo '<pre>';
	#$cart = $membership_user->getCart();
	foreach($cart_items as $cart_item) {
		echo 'Item:  '. $cart_item->getDisplayName() . ' - ' . $cart_item->getQuantity() . ' - ' . $cart_item->getUnitPrice() . ' = ' . $cart_item->getTotalPrice() . '<br />';
		$parameters = $cart_item->getParameters();
		echo '<pre>';
		print_r($parameters);


	}

	exit;
}
/**
 * Process any requested actions
 */
if ($action = Page::get('action')) {
	switch ($action) {
		case 'dropcourse':
			// Make sure the course id is present
			if ($course_term_id = Page::get('coursetermid')) {
				CourseMemberLogic::dropMembershipFromCourse($membership_id, $course_term_id, 'Dropped via admin ' . date('m/d/Y H:i:s'));
				NotificationManager::addMessage('This student has been dropped from the selected course.');
			}
			break;
	}
}

$profile = MemberProfileLogic::getMemberProfileByMembershipId($membership_id);

$course_credits = CourseCreditLogic::getCreditHistory($membership_id);
$num_available_credits = 0;
/** @var CourseCreditStruct $credit */
while($credit = $course_credits->getNext()) {
	$status = 'Unknown';
	$credit->available = false;
	if ($credit->used == 1) {
		$status = 'Used' . (empty($credit->used_date) ? '' : ' ' . date('m/d/Y', strtotime($credit->used_date)));
	} else if ($credit->deleted == 1) {
		$status = 'Deleted';
	} else if (!empty($credit->expiration) && time() > 0 && strtotime($credit->expiration) < time()) {
		$status = 'Expired ' . date('m/d/Y', strtotime($credit->expiration));
	} else {
		$status = 'Available' . (empty($credit->expiration) ? '' : ' (expires ' . date('m/d/Y', strtotime($credit->expiration)) . ')');
		$num_available_credits++;
		$credit->available = true;
	}

	$credit->status = $status;
}

$name = '';
if ($profile) {
	$name = $profile->fname;
	$name .= ' ' . $profile->mname;
	$name .= ' ' . $profile->lname;
}

Page::setTitle('View Profile: ' . $name);

$lbl_name     = Page::getControlById('name');
$lbl_gender   = Page::getControlById('gender');
$lbl_age      = Page::getControlById('age');
$lbl_created  = Page::getControlById('created');
$lbl_address1 = Page::getControlById('address');
$lbl_phone1   = Page::getControlById('phone1');
$lbl_username = Page::getControlById('username');
$lbl_email    = Page::getControlById('email');

if (empty($profile->admin_notes)) {
//	Page::getControlById('panel-notes')->visible(false);
} else {
	$lbl_notes = Page::getControlById('lbl_notes');
	$lbl_notes->setText(empty($profile->admin_notes) ? 'None' : $profile->admin_notes);
}
// Prepare gender field
$gender = '';
if ($profile) $gender = $profile->gender;
if (empty($gender)) $gender = 'N/A';
else if ($gender == 'F') $gender = 'Female';
else if ($gender == 'M') $gender = 'Male';

// Prepare age field
$age = '';
if ($profile) $age = $profile->age;
if (empty($age)) $age = 'N/A';

// Prepare address field
$address = '';
if ($profile) {
	$address = $profile->addr1 . '<br />';
	if (!empty($profile->addr2)) $address .= $profile->addr2 . '<br />';
	$address .= $profile->city . ', ' . $profile->state . ' ' . $profile->zip;
}

// Set field values
$lbl_name->setText($name);
$lbl_gender->setText($gender);
$lbl_age->setText($age);
if ($profile) $lbl_created->setText(database_format_date('F d, Y', $profile->created));
$lbl_address1->setText($address);
if ($profile) $lbl_phone1->setText($profile->phone1);
$lbl_username->setText( $membership_user->getUsername() );

$email = $membership_user->getEmail();
if (empty($email)) $email = htmlentities('<None>');
else $email = '<a href="mailto:' . $email . '">' . $email . '</a>';
$lbl_email->setText( $email );


/*User View / Edit
Login Settings
Memberships Purchased
Courses
Order History
*/
$rs_member_terms = MemberTermLogic::getMemberTermsByMembershipId($membership_id);
$dl_purchased_memberships = Page::getControlById('dl_purchased_memberships');
$dl_purchased_memberships->setData($rs_member_terms);

$rs_member_courses = CourseMemberLogic::getCoursesByMembershipId($membership_id, false, [$active_term->id]);

$dl_enrolled_courses = Page::getControlById('dl_enrolled_courses');
$dl_enrolled_courses->setData($rs_member_courses);

$rs_order_items = new ResultSet();

$since_date = date('Y-m-d H:i:s', strtotime('-2 years'));
$orders = OrderLogic::getOrdersByCustomerIdAndStatusKeys($membership_user->getId(), ['new', 'processing', 'shipped', 'complete'], $since_date);
//$orders = OrderLogic::getOrdersByCustomerId($membership_user->getId());

while ($order = $orders->getNext()) {
	$order_info = OrderHelper::getFromOrderId($order->id);

	$line_items = $order_info->getOrderItems();
	$payments = $order_info->getPayments();

	$payment = false;
	if (isset($payments[0])) $payment = $payments[0];

	foreach($line_items as $line_item) {
		$line_item_struct = $line_item['order_item_struct'];

		$line_item_struct->order_created		= $order->created;
		$line_item_struct->order_id			= $order->id;
		$line_item_struct->order_total			= $order->total;
		$line_item_struct->order_status			= $order->order_status;
		if ($payment) {
			$line_item_struct->billing_address	= $payment->billing_address1;
			if (!empty($payment->billing_address2)) $line_item_struct->billing_address .= '<br />' . $payment->billing_address2;

			$line_item_struct->billing_city		= $payment->billing_city;
			$line_item_struct->billing_company	= $payment->billing_company;
			$line_item_struct->billing_phone1	= $payment->billing_phone1;
			$line_item_struct->billing_zip		= $payment->billing_zip;
			$line_item_struct->billing_name		= $payment->billing_name;
			$line_item_struct->billing_state_abbrev	= $payment->billing_state_abbrev;
			$line_item_struct->billing_state_name	= $payment->billing_state_name;
		}
		$line_item_struct->display_name			= $line_item_struct->product_name . ' - ' . $line_item_struct->sku_name;

		$parameters = new Dictionary();

		foreach($line_item['parameters'] as $parameter) {
			$parameters->set($parameter->parameter, $parameter->value);
		}

		if ($parameters->get('is_gift') == 1 || $parameters->get('for_guest') == 1) {
			$line_item_struct->display_name			= '<img src="' . ConfigurationManager::get('DIR_WS_ASSETS_IMG') . 'icons/i_cake.gif" width="16" height="16" border="0" align="absmiddle" /> ' . $line_item_struct->display_name;

			$line_item_struct->display_name .= '<br />';

			if ($parameters->get('is_gift') == 1) {
				FrameworkManager::loadLogic('memberterm');

				$gift_terms = MemberTermLogic::getMemberTermsByOrderSkuId($line_item_struct->id);

				$gift_name = $parameters->get('first_name') . ' ' . $parameters->get('last_name');

				if ($gift_term = $gift_terms->getAt(0)) {
					if (!empty($gift_term->membership_id)) {
						$gift_name = '<a href="' . ConfigurationManager::get('DIR_WS_ADMIN') . 'olli/members/view.html?membershipid=' . $gift_term->membership_id . '">' . $gift_name . '</a>';
					}
				}
				$line_item_struct->display_name .= '&rarr; <em>Gift purchased for ' . $gift_name . '</em>';
			} else if ($parameters->get('for_guest') == 1) {
				$line_item_struct->display_name .= '&rarr; <em>Purchased for guest ' . $parameters->get('guest_first_name') . ' ' . $parameters->get('guest_last_name') . '</em>';
			}
		}

		$rs_order_items->add($line_item_struct);
	}

}

$dl_order_items = Page::getControlById('dl_order_items');
$dl_order_items->setData($rs_order_items);

?>