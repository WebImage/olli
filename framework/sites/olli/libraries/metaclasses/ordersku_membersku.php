<?php

class MemberSkuOrderSku extends OrderSku {
	/**
	 * Generate a random password
	 **/
	function generatePassword() {
		// Chars to use for password
		$avail_chars = array('a', 'b', 'c', 'd', 'e', 'f', 'g', 'h', 'i', 'j', 'k', 'l', 'm', 'n', 'o', 'p', 'q', 'r', 's', 't', 'u', 'v', 'w', 'x', 'y', 'z', '0', '1', '2', '3', '4', '5', '6', '7', '8', '9');
		$num_avail_chars = count($avail_chars);
		// Length of password to be generated
		$pass_len = 8;
		
		$password = '';
		
		// Generate password
		for ($i=0; $i < $pass_len; $i++) {
			
			// Randomly select character
			$char_index = rand(0, $num_avail_chars-1);
			$use_char = $avail_chars[$char_index];
			
			// Determine whether char should be upper cased
			$upper_case = rand(0, 1);
			
			if ($upper_case == 1) $use_char = strtoupper($use_char);
			
			// Add char to password
			$password .= $use_char;
			
		}
		return $password;
		
	}
	/**
	 * Take any required action when an order's status changes
	 */
	function onOrderStatusChange() {
		FrameworkManager::loadLogic('order');
		FrameworkManager::loadLogic('product');
		
		$order = $this->getOrder();
		$order_struct = $order->getOrderStruct();
		$order_status = OrderLogic::getOrderStatusKeyById($order->getOrderStatusId());
		$order_sku_struct = $this->getOrderSkuStruct();
		$member_id = $order_struct->customer_id;
		
		
		/**
		 * Check if we need to do anything for this order status change
		 */
		switch ($order_status) {
			case 'new':
				//case 'complete':
				// Load logic
				FrameworkManager::loadLogic('memberterm');
				
				// Get sku for order item
				$sku_base = ProductLogic::getSkuBaseById($order_sku_struct->sku_id);
				
				// Get product information
				$product_id = $sku_base->getProductId();
				$product_struct = ProductLogic::getProductById($product_id);
				$product_name = $product_struct->name;
				
				// Gift parameters, if available
				$is_gift		= ($this->getParam('is_gift') == 1);
				$gift_first_name	= $this->getParam('first_name'); // Gift recipient's first name
				$gift_last_name		= $this->getParam('last_name'); // Gift recipient's last name
				$gift_email		= $this->getParam('email'); // Gift recipient's email
				$gift_membership_id	= 0; // Default membership id (will be generated below)
				$gift_delivery_method	= $this->getParam('delivery_method');
				$gift_recipient_message	= $this->getParam('gift_recipient_message');
				
				// Instantiate object to hold custom user message (based on whether the membership is a gift or not)
				$user_message		= '';
				
				// Handle gift membership purchases
				if ($is_gift) {
					$user_message = 'Thank you for registering for a gift OLLI Plum Membership for ' . $gift_first_name . ' ' . $gift_last_name . '.  This letter is to confirm the gift membership for the following semester(s):';
					
					FrameworkManager::loadLogic('membership');
					FrameworkManager::loadStruct('membership');
					
					// Generate a base username based on the gift recipient's first and last name
					$base_username = strtolower($gift_first_name . '_' . $gift_last_name);
					
					// Vars to track whether a user account already exists for the automatically generated username
					$username_available = false;
					$username_check_index = 0;
					$generated_username = '';
					
					// Loop until we find an available username
					while (!$username_available) {
						
						$username_check_index ++;
						// Generate new username using base + integer (index)
						$generated_username = $base_username . $username_check_index;
						
						// Check whether username already exists
						$user_count = MembershipLogic::getNumMembershipsByUsername($generated_username);
						if ($user_count == 0) $username_available = true;
					}
					$generated_password = $this->generatePassword();
					
					// Setup new membership object
					$gift_membership_struct = new MembershipStruct();
					$gift_membership_struct->enable		= 1;
					$gift_membership_struct->username	= $generated_username;
					$gift_membership_struct->password	= $generated_password;
					if (!empty($gift_email)) $gift_membership_struct->email = $gift_email;
					
					// Create user account
					$gift_membership = Membership::createUser($gift_membership_struct);
					$gift_membership_id = $gift_membership->getId();
					
					FrameworkManager::loadLogic('memberprofile'); // OLLI member profile logic
					FrameworkManager::loadStruct('memberprofile');
					
					$purchaser_profile = MemberProfileLogic::getMemberProfileByMembershipId($member_id);
					$purchaser_first_name = $purchaser_profile->fname;
					$purchaser_last_name = $purchaser_profile->lname;
					
					// Attach membership profile to guest account
					$member_profile = new MemberProfileStruct();
					$member_profile->fname	= $gift_first_name;
					$member_profile->lname	= $gift_last_name;
					$member_profile->membership_id = $gift_membership_id;
					MemberProfileLogic::save($member_profile);
					
				} else {
					$user_message = 'Thank you for your decision to become an OLLI Plum Member.  This letter is to confirm your membership for the following semester(s):';
				}
				
				$message_to		= $order_struct->email;
				$message_subject	= 'OLLI Plum Membership Confirmation';
				$message_body		= 'Dear Student,
				
- - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - -

This message is automatically generated, please DO NOT reply.

- - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - -

' . $user_message . '
';
				
				if ($mf_num_free_courses = $sku_base->getMetaField('num_free_courses')) {
					$num_free_courses = $mf_num_free_courses->getValue();
				}
				
				// Keep track of the semesters/terms for the email (used in email to purchaser, gift recipient, and admin)
				$message_terms = '';
				
				if ($mf_num_terms = $sku_base->getMetaField('num_terms')) {
					$num_terms = $mf_num_terms->getValue();
					FrameworkManager::loadLogic('term');
					$terms = TermLogic::getNextNActiveRegistrationTerms($num_terms);

					while ($term = $terms->getNext()) {
						$message_terms .= $term->name . "\r\n";
						if ($is_gift) {
							MemberTermLogic::addMemberToTerm($gift_membership_id, $term->id, $order_sku_struct->id);
						} else {
							MemberTermLogic::addMemberToTerm($member_id, $term->id, $order_sku_struct->id);
						}
					}
					$message_body .= $message_terms;
				}
				
				if (!empty($order_struct->email)) {
					$message_body .= '					
Sincerely,

- The Osher Lifelong Learning Staff';
					#mail($message_to, $message_subject, $message_body, 'From:system@olli.csumb.edu');
				}
				
				// Handle gift membership purchases messages
				if ($is_gift) {
					
					$gift_message = '';
					
					// Admin email
					$admin_gift_message = '';
					$admin_gift_message = 'A gift membership was purchased for : ' . $gift_first_name . ' ' . $gift_last_name . "\r\n";
					if (!empty($gift_email)) $admin_gift_message .= 'Recipients email: ' . $gift_email . "\r\n";
					$admin_gift_message .= 'Delivery method selected: ' . $gift_delivery_method . "\r\n";
					if (!empty($message_terms)) $admin_gift_message .= 'For the following semesters:' . "\r\n" . $message_terms;
					$admin_gift_message .= "\r\n";
					$admin_gift_message .= 'Review the order at http://olli.csumb.edu/admin/olli/reports/orders/details.html?orderid=' . $order->getId();
					#mail(ConfigurationManager::get('EMAIL_GIFT_MEMBERSHIP_NOTIFICATION'), 'Gift Membership Purchased', $admin_gift_message);
					
					if ($gift_delivery_method == 'email' && !empty($gift_email)) {
						
						// Setup recipient's greeting - just in case first and last name are not defined
						$greeting = '';
						if (!empty($gift_first_name)) {
							$greeting = 'Dear ' . $gift_first_name . ' ' . $gift_last_name . ',';
						} else {
							$greeting = 'Welcome new Osher Lifelong Learning Institute Student!';
						}
						    
						$gift_message = $greeting . "\r\n";
						$gift_message .= "\r\n";
						$gift_message .= 'A Gift Certificate for an OLLI@CSUMB Plum Membership has been given to you';

if (empty($purchaser_first_name)) {
	$gift_message .= '.';
} else {
	$gift_message .= ' with best wishes from ' . $purchaser_first_name . ' ' . $purchaser_last_name . '.';
}

						$gift_message .= '

This letter is to confirm the gift membership for the following semester(s): 
' . $message_terms . '

For your convenience we have generated a username and password for you so that you can start using your membership right away.  Follow these simple steps to get started:

1. Go to http://olli.csumb.edu/members/
2. You will be prompted to login.  Your username and password are:
Username: ' . $generated_username . '
Password: ' . $generated_password . '

Call 831.582.5500 or visit csumb.edu/olli to get started today!

Sincerely,

The Osher Lifelong Learning Institute at CSU Monterey Bay';
						#mail($gift_email, 'OLLI@CSUMB Gift Certificate Delivery', $gift_message);

					}
				}
				
				break;
		}
		return true;
	}
}

?>
