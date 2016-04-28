<?php

FrameworkManager::loadLogic('order');
$created_start		= null;
$created_end		= null;
$status			= OrderLogic::getOrderStatusByKey('new');
$status_id		= $status->id;
$keywords		= null;

$dao = new DataAccessObject();

if (Page::get('action') == 'flag') {

	$order_id = Page::get('orderid');
	$membership_id = Page::get('membershipid'); // User being marked

	$user = Membership::getUser();
	$user_id = $user->getId(); // Logged in user
	
	$sql_check = "SELECT * FROM `" . DatabaseManager::getTable('student_tracking') . "` WHERE membership_id = '" . $membership_id . "'";
	$results = $dao->selectQuery($sql_check);
	
	if ($results->getCount() == 0) {
	
		$sql_insert = "INSERT INTO `" . DatabaseManager::getTable('student_tracking') . "` (created, created_by, contacted, contacted_date, membership_id, order_id) VALUES('" . date('Y-m-d H:i:s') . "', '" . $user_id . "', 1, '" . date('Y-m-d H:i:s') . "', '" . $membership_id . "', '" . $order_id . "')";
		$dao->commandQuery($sql_insert);
		
	}
	
} else if (Page::get('action') == 'unflag') {

	$membership_id = Page::get('membershipid'); // User being marked

	$sql_check = "DELETE FROM `" . DatabaseManager::getTable('student_tracking') . "` WHERE membership_id = '" . $membership_id . "'";
	$results = $dao->commandQuery($sql_check);
	
}





// Set the number of results to get
$current_page		= 1;
$results_per_page	= Page::get('numrecent', 100); // Get the 100 most recent orders
if (!is_numeric($results_per_page)) $results_per_page = 100;

// Orders result set
$rs_orders = OrderLogic::searchOrders(null, null, null, $created_start, $created_end, $status_id, $keywords, $current_page, $results_per_page);

// Get list of membership ids
$membership_ids = array();
while ($order = $rs_orders->getNext()) {
	if (!in_array($order->customer_id, $membership_ids)) array_push($membership_ids, $order->customer_id);
	$order->created = date('m/d/Y', strtotime($order->created));
}

$student_info = new Dictionary();



$sql_students = "
	SELECT * 
	FROM `" . DatabaseManager::getTable('student_tracking') . "`
	WHERE membership_id IN (" . implode(',', $membership_ids) . ")
	ORDER BY created";
$results = $dao->selectQuery($sql_students);

// Store student tracking data in an easy to lookup form (Dictionary)
while ($row = $results->getNext()) {

	if (!$student = $student_info->get($row->membership_id)) {
		
		$student = new Dictionary();
		$student_info->set($row->membership_id, $student);
		
	}
	
	if (($row->contacted == 1) && (!$student->get('first_contacted_date'))) $student->set('first_contacted_date', $row->contacted_date);

}

// Add student info to order record
while ($order = $rs_orders->getNext()) {
	
	$contacted = false;
	$contacted_date = null;
	
	if ($student = $student_info->get($order->customer_id)) {
		
		if ($first_contacted_date = $student->get('first_contacted_date')) {
			
			$contacted = true;
			$contacted_date = strtotime($first_contacted_date);
			
		}
		
	}
	#$contacted = ($rs_orders->getCurrentIndex() % 4 == 0);
	#$contacted_date = strtotime('2011-12-01 00:00:00');
	
	$order->flag_image = 'flag_red.png';
	$order->flag_link = ' | <img src="/assets/olli/img/flag_green.png" width="16" height="16" border="0" align="absmiddle" /> <a style="color:#009900;" href="index.html?action=flag&membershipid=' . $order->customer_id . '&orderid=' . $order->id . '&numrecent=' . Page::get('numrecent') . '">Flag</a>';
	
	if ($contacted) {
		$order->flag_image = 'flag_green.png';
		$order->row_style = 'background-color:#ccffcc;';
		$order->flag_link = ' | <img src="/assets/olli/img/flag_red.png" width="16" height="16" border="0" align="absmiddle" /> <a style="color:#cc0000;" href="#" onclick="if (confirm(\'Are you positive you want to unflag this user?  Doing so will erase the flagged history for this user and cannot be undone.\')) window.location.href=\'index.html?action=unflag&membershipid=' . $order->customer_id . '&orderid=' . $order->id . '&numrecent=' . Page::get('numrecent') . '\'">Unflag</a>';
	}
	#if ($contacted) $order->extra_info = sprintf('<em>Contacted %s</em>', date('F d, Y', $contacted_date));
	
}

// Assign dataset to control
if ($dl_orders = Page::getControlById('dl_orders')) {
	
	$dl_orders->setData($rs_orders);
	
}
/*
Order No., Total, Order Date, Email, Status
affiliate_id
affiliate_percent
completed
created
created_by
customer_discount
customer_id
email
id
order_authorization_code
order_status_id
shipping_cost
shipping_method_id
shipping_type
site_id
tax
total
updated
updated_by
order_status

*/

?>