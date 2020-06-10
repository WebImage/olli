<?php

class CourseSkuOrderSku extends OrderSku {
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
				$sku_base = ProductLogic::getSkuBaseById($order_sku_struct->sku_id);
				
				$product_id = $sku_base->getProductId();
				$product_struct = ProductLogic::getProductById($product_id);
				$product_name = $product_struct->name;
				
				// Guest parameters, if available
				$for_guest = ($this->getParam('for_guest') == 1);
				$guest_first_name = $this->getParam('guest_first_name');
				$guest_last_name = $this->getParam('guest_last_name');
				$course_credit_id = $this->getParam('course_credit_id');
				#$guest_email
				$guest_membership_id = 0;
				
				############
				
				// Generate new username and account for guest user
				if ($for_guest) {
					FrameworkManager::loadLogic('membership');
					FrameworkManager::loadStruct('membership');
					
					$base_username = strtolower($guest_first_name . '_' . $guest_last_name);
					
					$username_available = false;
					$username_check_index = 0;
					
					while (!$username_available) {
						$username_check_index ++;
						$username = $base_username . $username_check_index;
						
						$user_count = MembershipLogic::getNumMembershipsByUsername($username);
						if ($user_count == 0) $username_available = true;
					}
					
					$guest_membership_struct = new MembershipStruct();
					$guest_membership_struct->enable	= 1;
					$guest_membership_struct->username	= $username;

				
					$guest_membership = Membership::createUser($guest_membership_struct);
					$guest_membership_id = $guest_membership->getId();
					
					FrameworkManager::loadLogic('memberprofile'); // OLLI member profile logic
					FrameworkManager::loadStruct('memberprofile');
					
					// Attach membership profile to guest account
					$member_profile = new MemberProfileStruct();
					$member_profile->fname	= $guest_first_name;
					$member_profile->lname	= $guest_last_name;
					$member_profile->membership_id = $guest_membership_id;
					MemberProfileLogic::save($member_profile);
				}

				// Check if any course credits are associated with this record so that they can get flagged as used
				if ($course_credit_id) {
					$course_credit = CourseCreditLogic::getCourseCreditById($course_credit_id);

					if ($course_credit) { // This should ALWAYS be set, but we'll check to prevent errors from popping up
						$course_credit->used = 1;
						$course_credit->used_date = date('Y-m-d H:i:s');
						$course_credit->order_sku_id = $order_sku_struct->id;

						CourseCreditLogic::save($course_credit);
					}
				}

				############
				if (!empty($order_struct->email)) {
					
					$user_message		= '';
					if ($for_guest) {
						$user_message	= 'Thank you for enrolling ' . $guest_first_name . ' ' . $guest_last_name . ' in an Osher Lifelong Learning Institute course.  In reference to order #' . OrderHelper::getFormattedIdFromStruct($order_struct) . ', your guest has been successfully enrolled in the following course:';
					} else {
						$user_message	= 'Thank you for enrolling in an Osher Lifelong Learning Institute course.  In reference to order #' . OrderHelper::getFormattedIdFromStruct($order_struct) . ', you have been successfully enrolled in the following course:';
					}
					
					$message_to		= $order_struct->email;
					$message_subject	= 'OLLI Course Registration Confirmation';
					$message_body		= 'Dear Student,
				
- - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - -

This message is automatically generated, please DO NOT reply.

- - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - -

' . $user_message . '

Course Name: ' . $product_name . '
Semester: ' . $sku_base->getName() . '

Sincerely,

- The Osher Lifelong Learning Staff';
					#mail($message_to, $message_subject, $message_body, 'From:system@olli.csumb.edu');
					
				}
				//case 'complete':
				

				#$mf_term = $sku_base->getMetaField('term_id'); // Term meta field
				#$course_term_id = $mf_term->getValue();
				$course_term_id = $sku_base->getId();
				
				FrameworkManager::loadLogic('course');
				if ($for_guest) {
					CourseLogic::addMemberToCourse($guest_membership_id, $course_term_id, $order_sku_struct->id);
				} else {
					CourseLogic::addMemberToCourse($member_id, $course_term_id, $order_sku_struct->id);
				}
		
				break;
		}
		return true;
	}
}

?>
