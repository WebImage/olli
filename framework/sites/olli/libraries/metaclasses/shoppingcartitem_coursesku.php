<?php

class CourseSkuShoppingCartItem extends ShoppingCartItem {
	/**
	 * Temporarily holds membership information such as whether the user is a member or about to become a member, and how many courses they receive if they are a member
	 */
	private $membershipInfoCache;
	
	/** 
	 * @returns Dictionary of parameters
	 */
	private function getCourseCartParameterDictionary($for_shopping_cart_item) {
		$arr_parameters = $for_shopping_cart_item->getParameters();
		$parameters = new Dictionary();
		
		foreach($arr_parameters as $parameter) {
			$parameters->set($parameter->parameter, $parameter->value);
		}
		
		return $parameters;
	}
	
	private function getMembershipInformation($membership_id, $term_id) {
			
		// If null then we need to generate the 
		if (is_null($this->membershipInfoCache)) {
			
			$num_free_courses = 0;
			
			$return = new stdClass();
			$return->num_free_courses = 0;
			$is_member = false;
			
			#######################
			/**
			 * Check if the user is already OLLI member for the course being registered for (in other words, a previously purchased OLLI Plum Membership
			 */
			if ($member_term_struct = MemberTermLogic::getMemberInTerm($membership_id, $term_id)) {
				
				// Mark the user as a current member
				$is_member = true;
				
				FrameworkManager::loadLogic('product');
				
				if ($purchased_membership_sku = ProductLogic::getSkuBaseById($member_term_struct->sku_id)) {
					
					if ($mf_num_free_courses = $purchased_membership_sku->getMetaField('num_free_courses')) {
						
						$num_free_courses_value = $mf_num_free_courses->getValue();
						
						/**
						 * Make sure that the returned number of courses is numeric
						 */
						if (is_numeric($num_free_courses_value)) {
							
							/**
							 * Set the total number of free courses allowed based on the membership sku
							 */
							$num_free_courses = $num_free_courses_value;
							
							/**
							 * Get all terms for which the user is a member (based on the active membership)
							 * so that we can get the total number of courses registered for during the terms 
							 * that the student is already enrolled in
							 */
							#$member_terms = MemberTermLogic::getMemberTermsByOrderSkuId($member_term_struct->order_sku_id);

							// Iterate through current member's semesters/terms
							#while ($member_term = $member_terms->getNext()) {
								
								#$check_term_id = $member_term->term_id;
								
								/**
								 * Retrieve the courses that the student is actually registered for within the current membership
								 **/
								$term_courses = CourseMemberLogic::getCoursesForMemberByTermId($membership_id, $term_id);
								 	
								#$num_free_courses -= $term_courses->getCount(); // <!-- Old counting method, which did not take courses that should not count against a membership into consideration
								while ($term_course = $term_courses->getNext()) {
									
									$counts_towards_membership = CourseMemberLogic::doesCourseMemberStructCountAgainstMembership($term_course);
									
									if ($counts_towards_membership) {
												
										// If the course counts against the membership, then decrement the number of allowed free courses by 1
										$num_free_courses --;
										
									}
									
								}

								/**
								 * Check to see if the number of courses in this semester/term would put the total number of free 
								 * courses at or below zero.   Break if so, because there is no point in continuing to count courses
								 */
								/* Commented out since we are not longer using the outer loop
								if ($num_free_courses <= 0) {
									break;
								}
								*/
							#}
						}
					}
				}
				
				
			/**
			 * Not currently a member, so check the cart items to see if the user is purchasing a membership
			 */
			} else {
				// Get all cart items in the cart
				$shopping_cart = $this->getShoppingCart();
				$cart_items = $shopping_cart->getCartItems();
				
				foreach($cart_items as $cart_item) {
					$product = $cart_item->getProduct();
					// Check if the sku belongs to the product MEMBERSHIP
					if ($product->getCode() == 'MEMBERSHIP') {
						$membership_sku = $cart_item->getSku();
						
						// Mark the user as a member (since they are purchasing a membership as part of this order)
						$is_member = true;
				
						// Get meta key
						if ($membership_mf_num_free_courses = $membership_sku->getMetaField('num_free_courses')) {
							// Get value
							$num_free_courses_value = $membership_mf_num_free_courses->getValue();
							// Simple error checking - should never not be a numeric value, but you never know in this crazy world.
							if (is_numeric($num_free_courses_value)) $num_free_courses = $num_free_courses_value;

							break;
						}
					}
				}
			}
			
			$return->is_member = $is_member;
			$return->num_free_courses = $num_free_courses;

			$this->membershipInfoCache = $return;

			return $return;
			#######################
		// Otherwise return the cached information
		} else {
			return $this->membershipInfoCache;
		}
	}
	
	function canChangeQuantity() { return false; }
	
	function getDisplayName() {
		$product = $this->getProduct();
		$name = '';
		if (is_object($product)) {
			$name .= $product->getName();
			
			$sku = $this->getSku();
			if (is_object($product)) {
				$name .= ' - ' . $sku->getName();
			}
		}
		
		$parameters = $this->getCourseCartParameterDictionary($this);
		
		if ($parameters->get('for_guest') == 1) {
			$first	= $parameters->get('guest_first_name');
			$last	= $parameters->get('guest_last_name');
			#$email	= $parameters->get('email');
			if (empty($first) && empty($last)) {
				$name .= ' (for guest)';
			} else {
				$name .= ' (for ' . $first . ' ' . $last . ')';
			}
			
		}
		
#		echo '<pre>';
#		print_r(get_class_methods($this));exit;
		return $name;
	}
	
	private function getUnitPriceFromCourseSku($sku, $is_member=false) {
		$price = $sku->getPrice();
		
		if ($is_member) {
			/**
			 * Determine whether members need to pay the tuition cost
			 */
			if ($mf_tuition_free = $sku->getMetaField('free_member_tuition')) {
				$is_tuition_free = ($mf_tuition_free->getValue() == 1);
				if ($is_tuition_free) {
					$price = 0;
				}
			}
		}
		
		/** 
		 * Get the Course Fee and add it to the base course price
		 */
		if ($mf_fee = $sku->getMetaField('fee')) { // Meta field fee
			$fee = $mf_fee->getValue();
			if (is_numeric($fee)) {
				
				/** 
				 * Determine whether members need to pay the fee
				 */
				$is_fee_free = false;
				if ($is_member) {
					if ($mf_fee_free = $sku->getMetaField('free_member_fee')) {
						$is_fee_free = ($mf_fee_free->getValue() == 1);
					}
				}
				
				// Only add free if it has not been marked as free for members
				if (!$is_fee_free) {
					$price += $fee;
				}
			}
		}
		return $price;
	}
	
	function getUnitPrice() {
		$shopping_cart = $this->getShoppingCart();
		
		/**
		 * Get Sku Base object
		 */
		$sku = $this->getSku();
		/**
		 * Get the price for this course
		 */
		$price = $this->getUnitPriceFromCourseSku($sku);
		/**
		 *  Whether the user is a member - or if they are purchasing a membership
		 */
		$is_member = false;
		
		/**
		 * Check if this is for a guest - courses purchased for guests do not receive purchasing member's discount
		 */
		$parameters = $this->getCourseCartParameterDictionary($this);
		
		if ($parameters->get('for_guest') != 1) { // Only courses not purchased for a guest are eligible for a member's free courses
			/**
			 * Get the term for this course
			 */
			if ($mf_term_id = $sku->getMetaField('term_id')) {
				FrameworkManager::loadLogic('memberterm');
				FrameworkManager::loadLogic('coursemember');
	
				$term_id = $mf_term_id->getValue();
			
				// Default number of free courses should be zero (0)
				$num_free_courses = 0;
				
				if ($membership_id = $shopping_cart->getMembershipId()) {
					
					/** 
					 * Get membership info - is_member and num_free_courses
					 */
					$membership_info = $this->getMembershipInformation($membership_id, $term_id);
					
					$is_member = $membership_info->is_member;
					$num_free_courses = $membership_info->num_free_courses;				
					
					// Update price to reflect free membership tuition/fees
					if ($is_member) {
						$price = $this->getUnitPriceFromCourseSku($sku, $is_member);
					}
					/**
					 * Check if the number of free courses > 0 so that we can check if this course should receive a discount
					 */
					if ($num_free_courses > 0) {
						
						/**
						 * Get all course skus in the cart, descending ordered by price, to see if this course should receive a discount
						 */
						$course_items = $this->getCartCoursesByMostExpensive($num_free_courses, $is_member);
						
						/**
						 * Iterate through the most expensive course skus in the cart to see if this course is among them.  If so, apply discount
						 */
						foreach($course_items as $course_item) {
							// If this cart item's ID is within the most expensive course skus in the cart, apply the discount
							if ($this->getId() == $course_item->getId()) {
								/**
								 * Don't wait to continue, the price will be zero dollars
								 */
								return 0;
							}
						}
					}
				}
				
			}
		}
		return $price;
	}
	
	/**
	 * Gets the most expensive items in the cart - NOT including course purchases for guests
	 */
	private function getCartCoursesByMostExpensive($max_results=null, $is_member=false) {
		$return_course_items = array();
		
	
		$shopping_cart = $this->getShoppingCart();
		$shopping_cart_items = $shopping_cart->getCartItems();
		
		foreach($shopping_cart_items as $shopping_cart_item) {
			$sku = $shopping_cart_item->getSku();

			$is_excluded = false; // Whether this course can count as one of the free courses

			// Check if this purchase is for a guest and exclude it from the list if so
			$parameters = $this->getCourseCartParameterDictionary($shopping_cart_item);
			if ($parameters->get('for_guest') == 1) $is_excluded = true;

			// Check for coures only
			if (!$is_excluded && $sku->getMetaClassName() == 'CourseSku') {
				if ($mf_exclude_free = $sku->getMetaField('exclude_free')) { // Meta field exclude_free
					$is_excluded_value = $mf_exclude_free->getValue();
					$is_excluded = ($is_excluded_value == 1);
				} else {
					$is_excluded = true;
				}
				
				if ($is_excluded) continue;
				
				// Iterate through existing cart items to see where this cart item should be placed
				if (count($return_course_items) == 0) {
					array_push($return_course_items, $shopping_cart_item);
				} else {
					$found = false;
					
					// Iterate through already added course skus to check price
					for ($i=0; $i < count($return_course_items); $i++) {
						$return_course_item_sku = $return_course_items[$i]->getSku();
						if ($this->getUnitPriceFromCourseSku($sku, $is_member) > $this->getUnitPriceFromCourseSku($return_course_item_sku, $is_member)) {
							$found = true;
							// Insert sku into 
							array_splice($return_course_items, $i, 0, array($shopping_cart_item));
							break;
						}
					}
					// If the price of the current sku was not greater than any of the previously added skus ($return_course_items) then $found = false and will be added to the end of the stack
					if (!$found) array_push($return_course_items, $shopping_cart_item);
				}
			}
		}
		/**
		 * Trim number of results to $max_results, if necessary
		 */
		if (count($return_course_items) > $max_results) $return_course_items = array_slice($return_course_items, 0, $max_results);
		return $return_course_items;
	}

	/**
	 * Only allow a single course to be in the cart at a time
	 * @return bool
	 */
	public function isValid()
	{
		$sku = $this->getSku();

		$matches = array_map(
			function(ShoppingCartItem $item) {
				return $item->getId();
			},
			array_filter($this->getShoppingCart()->getCartItems(), function(ShoppingCartItem $item) use ($sku) {
				return $item->getSku()->getId() == $sku->getId();
			})
		);

		// This is valid if it is the only copy of the course in the cart OR it is the first one listed (all others would be removed)
		return count($matches) == 1 || array_search($this->getId(), $matches) == 0;
	}
}