<?php

class MembersController extends AppController {
	var $name = 'Members';
	function beforeFilter() {
		/*if ($_SERVER['REMOTE_ADDR'] == '198.189.237.157') {
			echo '<!-- SESSION :';
			print_r($_SESSION);
			echo '-->';
		}
		*/
		AppController::beforeFilter();
		
		// These pages do not require user access
		$pages = array(
			'cart',
			'cartDeleteItem',
			'login',
			'purchase',
			'confirmPurchase',
			'quickRegister',
			'upayresponse',
			'backfromupay',
			'backfromupay_error',
			'xyz'
		);
		
		if (!in_array($this->action, $pages) && !isset($this->params['admin'])) {
			if (!$this->user->isLoggedIn()) {
				$this->redirect(DIR_WS_HOME . 'members/login?message=You+do+not+have+access+to+the+request+page,+or+you+have+been+logged+out+for+inactivity.');
			} else if ($this->user->isLoggedIn() && $this->user->isOlliMember() && !$this->user->isActiveOlliMember()) { 
				$this->redirect(DIR_WS_HOME . 'members/purchase?finish=1');
			}
		}
	}
	
	function index() {}
	
	function login() {
		// Destroy user if upon request
		if (isset($this->params['url']['logout'])) $this->user->destroy();
		if (isset($this->params['url']['message'])) $this->set('login_message', $this->params['url']['message']);
		
		if (isset($this->params['url']['returnurl'])) $this->data['Remember']['returnurl'] = $this->params['url']['returnurl'];
		if (isset($this->params['form']['returnurl'])) $this->data['Remember']['returnurl'] = $this->params['form']['returnurl'];
		
		// Initialize errors
		$errors = array();

		if (isset($this->params['form']['username'])) {
			if (!empty($this->params['form']['username']) && !empty($this->params['form']['password'])) {
				if ($this->user->validate($this->params['form']['username'], $this->params['form']['password'])) {

					if (isset($this->data['Remember']['returnurl']) && !empty($this->data['Remember']['returnurl'])) {
						$redirect_url = $this->data['Remember']['returnurl'];
					} else {
						$redirect_url = DIR_WS_HOME . 'members/index';
					}
					
					//$this->redirect($redirect_url);
					$this->flash('You are now being logged in.  Click this link if you are not automatically forwarded.', $redirect_url);
				} else {
					$errors[] = 'The username or password you entered was invalid.';
				}
			} else {
				$errors[] = 'The username and password fields must contain values.';
			}
		} else {
			$this->params['form']['username'] = '';
			$this->params['form']['password'] = '';
		}
		
		// Send erorrs to template
		$this->set('errors', $errors);

		/*
		echo '<pre>';
		print_r($this->params);
		echo '</pre>';exit;
		*/
	}
	
	function courses() {
		loadModel('MembersCourses');
		$this->MembersCourses = new MembersCourses();
		$courses = $this->MembersCourses->findAllByMemberId($this->user->getUserId(), null, 'Term.term_start');
		$this->set('courses', $courses);
	}
	
	function purchase() {
		if ($this->user->cart->anyMembershipsInCart()) $this->flash('Only one membership can be purchased at a time.  Return to the Shopping Cart.', DIR_WS_HOME . 'members/cart/');
		if ($this->user->isActiveOlliMember()) $this->flash('You are already an active OLLI member.  Return to the OLLI Member Home.', DIR_WS_HOME . 'members/');

		loadModel('Product');
		loadModel('Term');
		
		$this->Product = new Product();
		$this->Term = new Term();
				
		// Setup error placeholder
		$errors = array(); 

		// Form Submitted
		if (isset($this->data)) {
			
			if (empty($this->data['Purchase']['membership_level'])) $errors[] = 'Please select a membership level.';

			if (empty($this->data['Member']['fname'])) $errors[] = 'Please enter your first name.';
			if (empty($this->data['Member']['lname'])) $errors[] = 'Please enter your last name.';

			if (strlen($this->data['Member']['mname']) > 1) $errors[] = 'Please enter a single character for your middle initial.';
			if (empty($this->data['Member']['email'])) $errors[] = 'Please enter your email.';
			
			/*
			if (empty($this->data['Member']['gender'])) $errors[] = 'Please specify your gender.';
			if (empty($this->data['Member']['age'])) $errors[] = 'Please enter your age.';
			if (empty($this->data['Member']['birth_month'])) $errors[] = 'Please select your birth month.';
			if (empty($this->data['Member']['address1'])) $errors[] = 'Please enter your address.';
			if (empty($this->data['Member']['city'])) $errors[] = 'Please enter your city.';
			if (empty($this->data['Member']['state'])) $errors[] = 'Please enter your state.';
			if (empty($this->data['Member']['zip'])) $errors[] = 'Please enter your zip.';
			if (empty($this->data['Member']['phone1'])) $errors[] = 'Please enter your phone number.';
			*/
			/*
			
			else {
				// Check that email is valid
				if (preg_match(VALID_EMAIL, $this->data['Member']['email']) && $this->data['Member']['email'] != 'you@websitehost.com') {
					
					$existing_account = $this->Member->find("Member.email = '" . $this->data['Member']['email'] . "'");
					
					if (!empty($existing_account)) {
						if ($this->user->isLoggedIn()) {
							//$errors[] = 'An OLLI account has already been established using this email address.  Please double check your records to see whether or not you have already created an account.';
						} else {
							$errors[] = 'An OLLI account has already been established using this email address.  Please double check your records to see whether or not you have already created an account.';
						}
					}
					
				// Otherwise return an error
				} else {
					$errors[] = 'Please enter a valid email address (i.e. you@websitehost.com).<br /><em>Your email address will be used as your username to log back into your OLLI account in the future.</em>';
				}
			}
			*/
			if (empty($this->data['Member']['username'])) $errors[] = 'Please enter a username.';
			else {
				$existing_account = $this->Member->find("Member.email = '" . $this->data['Member']['username'] . "' OR Member.username = '" . $this->data['Member']['username'] . "'");
					
				if (!empty($existing_account)) {
					if ($this->user->isLoggedIn()) {
						//$errors[] = 'An OLLI account has already been established using this email address.  Please double check your records to see whether or not you have already created an account.';
					} else {
						$errors[] = 'An OLLI account has already been established using this username.  Please double check your records to see whether or not you have already created an account.';
					}
				}
			}
			
			if (empty($this->data['Member']['password'])) $errors[] = 'Please enter a password for your OLLI account.';
			else {
				if (empty($this->data['Member']['confpass']) || $this->data['Member']['confpass'] != $this->data['Member']['password']) $errors[] = 'The confirmation password you entered does not match your password.';
			}
			/*
			if (empty($this->data['Member']['marital_status'])) $errors[] = 'Please enter your marital status.';
			if (empty($this->data['Member']['retired'])) $errors[] = 'Please specify whether you are retired.';
			if (empty($this->data['Member']['education'])) $errors[] = 'Please select your highest degree held.';
			
			if (empty($this->data['Member']['interests'])) $errors[] = 'Please select at least one interest.';
			
			if (empty($this->data['Member']['children'])) $errors[] = 'Please specify whether you have children.';
			else {
				if (empty($this->data['Member']['children_visit'])) $errors[] = 'Please specify whether your children visit.';
				if (empty($this->data['Member']['children_ages'])) $errors[] = 'Please enter your children\'s ages.';
				if (empty($this->data['Member']['children_concerns'])) $errors[] = 'Please specify whether you have concerns about your children.';
			}
			
			if (empty($this->data['Member']['grandchildren'])) $errors[] = 'Please specify whether you have grandchildren.';
			else {
				if (empty($this->data['Member']['grandchildren_visit'])) $errors[] = 'Please specify whether your grandchildren visit.';
				if (empty($this->data['Member']['grandchildren_ages'])) $errors[] = 'Please enter your grandchildren\'s ages.';
				if (empty($this->data['Member']['grandchildren_concerns'])) $errors[] = 'Please specify whether you have concerns about your grandchildren.';
			}
			
			if (empty($this->data['Member']['stores'])) $errors[] = 'Please enter the names of your favorite stores.';
			if (empty($this->data['Member']['television'])) $errors[] = 'Please enter the names of your favorite television shows.';
			if (empty($this->data['Member']['eatout'])) $errors[] = 'Please select how many times per week you eat out.';
			
			if (empty($this->data['Member']['hobbies'])) $errors[] = 'Please enter hobbies you have.';
			
			if (empty($this->data['Member']['computer'])) $errors[] = 'Please specify whether you have a computer.';
			else {
				if (empty($this->data['Member']['computer_platform'])) $errors[] = 'Please select whether you have an Apple or PC.';
			}
			
			if (empty($this->data['Member']['internet'])) $errors[] = 'Please select how you would rate your internet use.';
			*/
			
			if (isset($this->data['Purchase']['membership_level'])) {
				$member_product = $this->Product->find("Product.id = '" . $this->data['Purchase']['membership_level'] . "' AND Product.product_type_id = '2'");
				if (empty($member_product)) $errors[] = 'Invalid membership level section.';
			}
			
			if (count($errors) == 0) {
				//$errors[] = 'Will redirect to: ' . DIR_WS_HOME . 'members/index';
				if ($this->user->isLoggedIn()) {
					$this->data['Member']['id'] = $this->user->getUserID();
				}
				if (empty($this->data['Member']['id'])) {
					$this->data['Member']['create_date'] = date('Y-m-d H:i:s');
				}

				if (isset($this->data['Member']['interests']) && is_array($this->data['Member']['interests'])) {
					$this->data['Member']['interests'] = implode(',', $this->data['Member']['interests']);
				}
				if (isset($this->data['Member']['interests_other']) && !empty($this->data['Member']['interests_other'])) {
					$this->data['Member']['interests'] = str_replace('Other:', 'Other:'.$this->data['Member']['interests_other'], $this->data['Member']['interests']);
				}
				
				
				
				$this->Member->save($this->data['Member']);
				$this->user->logInById($this->Member->id);
				$this->user->cart->addMembership($this->data['Purchase']['membership_level'], $member_product['Product']['name'], $member_product['Product']['price']);
				$this->redirect(DIR_WS_HOME . 'members/cart/');
			}
			
		} else {
			if ($this->user->isLoggedIn()) {
				$this->data = $this->Member->read('*', $this->user->getUserID());
				$this->data['Member']['confpass'] = $this->data['Member']['password'];
				$interest_list = $this->data['Member']['interests'];
				$this->data['Member']['interests'] = explode(',', $this->data['Member']['interests']);
				if (preg_match('/Other:(.*)/', $interest_list, $matches)) {
					$this->data['Member']['interests'][] = 'Other:';
					if (isset($matches[1])) $this->data['Member']['interests_other'] = $matches[1];
				}
			}
			if (!isset($this->data['Member']['olli_member_gift'])) {
				if (!isset($this->data)) $this->data = array();
				if (!isset($this->data['Member'])) $this->data['Member'] = array();
				
				if (isset($this->params['url']['gift'])) {
					$this->data['Member']['olli_member_gift'] = 1;
				} else {
					$this->data['Member']['olli_member_gift'] = 0;
				}
			}
		}
		
		$products = $this->Product->findAll('Product.product_type_id=2');
		
		/**
		 * Products 
		 * Semester OLLI Charter Membership => OLLI Plum Membership (Semester)
		 * Annual OLLI Membership => OLLI Membership (Annual)
		 */
		
		$membership_levels = array();
		
		// Determine if this is the first semester, or second
		$next_active_term_in_academic_year = $this->Term->findNextActiveTermInAcademicYear();
		// If empty it means we are in the second semester and should not allow user to purchaes an annual (two-term) membership
		if (empty($next_active_term_in_academic_year)) {
			$allow_annual = false;
		// If !empty then this is the first semester and we should allow the user to select an annual (two-term) membership
		} else {
			$allow_annual = true;
		}
		
		// Hard coded values for now, since we only assume two semesters per year and two membership packages
		foreach($products as $product) {
			if (!$allow_annual && $product['Product']['id'] == 17) continue;
			$membership_levels[$product['Product']['id']] = $product['Product']['name'] . '($' . number_format($product['Product']['price'],2) . ')';
		}

		$this->set('membership_levels', $membership_levels);
		$this->set('errors', $errors);
	}
	
	
	function quickRegister() {
	
		// Setup error placeholder
		$errors = array(); 
		
		// Form Submitted
		if (isset($this->data)) {
			
			if (empty($this->data['Member']['fname'])) $errors[] = 'Please enter your first name.';
			if (empty($this->data['Member']['lname'])) $errors[] = 'Please enter your last name.';

			if (strlen($this->data['Member']['mname']) > 1) $errors[] = 'Please enter a single character for your middle initial.';
			/*
			if (empty($this->data['Member']['gender'])) $errors[] = 'Please specify your gender.';
			if (empty($this->data['Member']['age'])) $errors[] = 'Please enter your age.';
			if (empty($this->data['Member']['birth_month'])) $errors[] = 'Please select your birth month.';
			if (empty($this->data['Member']['address1'])) $errors[] = 'Please enter your address.';
			if (empty($this->data['Member']['city'])) $errors[] = 'Please enter your city.';
			if (empty($this->data['Member']['state'])) $errors[] = 'Please enter your state.';
			if (empty($this->data['Member']['zip'])) $errors[] = 'Please enter your zip.';
			if (empty($this->data['Member']['phone1'])) $errors[] = 'Please enter your phone number.';
			*/
			/*
			if (empty($this->data['Member']['email'])) $errors[] = 'Please enter your email.';
			else {
				// Check that email is valid
				if (preg_match(VALID_EMAIL, $this->data['Member']['email']) && $this->data['Member']['email'] != 'you@websitehost.com') {
					
					$existing_account = $this->Member->find("Member.email = '" . $this->data['Member']['email'] . "'");
					
					if (!empty($existing_account)) {
						if ($this->user->isLoggedIn()) {
							//$errors[] = 'An OLLI account has already been established using this email address.  Please double check your records to see whether or not you have already created an account.';
						} else {
							$errors[] = 'An OLLI account has already been established using this email address.  Please double check your records to see whether or not you have already created an account.';
						}
					}
					
				// Otherwise return an error
				} else {
					$errors[] = 'Please enter a valid email address (i.e. you@websitehost.com).<br /><em>Your email address will be used as your username to log back into your OLLI account in the future.</em>';
				}
			}
			*/
			
			if (empty($this->data['Member']['username'])) $errors[] = 'Please enter a username.';
			else {
				$existing_account = $this->Member->find("Member.email = '" . $this->data['Member']['username'] . "' OR Member.username = '" . $this->data['Member']['username'] . "'");
					
				if (!empty($existing_account)) {
					if ($this->user->isLoggedIn()) {
						//$errors[] = 'An OLLI account has already been established using this email address.  Please double check your records to see whether or not you have already created an account.';
					} else {
						$errors[] = 'An OLLI account has already been established using this username.  Please double check your records to see whether or not you have already created an account.';
					}
				}
			}
			
			if (empty($this->data['Member']['password'])) $errors[] = 'Please enter a password for your OLLI account.';
			else {
				if (empty($this->data['Member']['confpass']) || $this->data['Member']['confpass'] != $this->data['Member']['password']) $errors[] = 'The confirmation password you entered does not match your password.';
			}
			
			if (count($errors) == 0) {
				
				if ($this->user->isLoggedIn()) {
					$this->data['Member']['id'] = $this->user->getUserID();
				}
				if (empty($this->data['Member']['id'])) {
					$this->data['Member']['create_date'] = date('Y-m-d H:i:s');
				}

				$this->Member->save($this->data['Member']);
				$this->user->logInById($this->Member->id);
				
				if (isset($this->data['Remember']['returnurl']) && !empty($this->data['Remember']['returnurl'])) {
					$redirect_url = $this->data['Remember']['returnurl'];
				} else {
					$redirect_url = DIR_WS_HOME . 'members/cart/';
				}
				
				$this->redirect($redirect_url);
			}
			
		} else {
			if ($this->user->isLoggedIn()) {
				$this->data = $this->Member->read('*', $this->user->getUserID());
				$this->data['Member']['confpass'] = $this->data['Member']['password'];
			}
		}
		
		if (isset($this->params['url']['returnurl'])) $this->data['Remember']['returnurl'] = $this->params['url']['returnurl'];
		if (isset($this->params['form']['returnurl'])) $this->data['Remember']['returnurl'] = $this->params['form']['returnurl'];
		
		$this->set('errors', $errors);
	}
	
	function confirmPurchase() {
		/*
		if (isset($_GET['payupay'])) {
			$this->action = 'confirm_purchase';
		} else {
			$this->action = 'confirm_purchase_paypal';
		}*/
		
		if (!$this->user->isLoggedIn()) {
			$this->redirect(DIR_WS_HOME . 'members/quickRegister/?returnurl=' . DIR_WS_HOME . 'members/confirmPurchase/');
		}
		loadModel('Order');
		loadModel('Lineitem');
		
		$this->Order = new Order();
		$this->LineItem = new Lineitem();
		
		$cart = $this->user->cart->getCart();
		if ($this->user->cart->getTotalItems() == 0) $this->redirect(DIR_WS_HOME . 'members/cart/');
		
		
		/* Production for uPay */
		
		$this->Order->query("UPDATE " . $this->Order->tablePrefix.$this->Order->table . " SET status = 'D' WHERE member_id = '" . $this->user->getUserId() ."' AND status='P'");
		
		$order = array(
			'member_id'	=> $this->user->getUserId(),
			'create_date'	=> date('Y-m-d H:i:s'),
			'status'	=>'P',
			'total'		=> number_format($this->user->cart->getTotalPrice(),2)
		);
		
		$this->Order->save($order);
		
		foreach($cart as $item) {
			$li = array(
				'id'		=> '',
				'item_id'	=> $item['Cart']['item_id'],
				'key1'		=> $item['Cart']['key1'],
				'name'		=> $item['Cart']['name'],
				'order_id'	=> $this->Order->id,
				'price'		=> number_format($item['Cart']['price'],2),
				'quantity'	=> $item['Cart']['quantity'],
				'total_price'	=> number_format($item['Cart']['price'] * $item['Cart']['quantity'],2),
				'type'		=> $item['Cart']['type']
				);
			
			$this->LineItem->save($li);

		}
		$this->set('order_id', $this->Order->id);
		
		if ($this->user->cart->getTotalPrice() == 0) { // If order total == 0 then process right away and send user on their way.
			$this->requestAction('/upay/finalizeOrder/'.$this->Order->id);
			$this->redirect(DIR_WS_HOME . 'members/backfromupay/');
		}
		
	}
	
	function newsletter() {}
	
	function calendar() {}
	
	function resources() {}
	
	function links() {}
	
	function languageLibrary() {}
	
	function worldTheater() { $this->redirect('http://www.csumb.edu/worldtheater'); }
	
	function cart() {
		/* ### START REMOVE FOR UPAY ### */
		if (isset($_GET['payupay'])) {
			$this->set('paymentlink', DIR_WS_HOME . 'members/confirmPurchase/?payupay=1');
		} else {
			$this->set('paymentlink', DIR_WS_HOME . 'members/confirmPurchase/');
		}
		/* ### END REMOVE FOR UPAY ### */
		$this->set('cart_items', $this->user->cart->getCart());
	}
	function cartDeleteItem($id) {
		$this->user->cart->removeCartItemById($id);
		$this->redirect(DIR_WS_HOME . 'members/cart/');
	}
	
	/**
	 * This is the page a user comes back to after a uPay payment.  It wipes the cart out since the user has already made their purchases.
	 */
	function backfromupay() {
		$membership_is_gift = false;
		$this->user->cart->emptyCart();
		if ($this->user->isLoggedIn()) {
			$this_member = $this->Member->read('*', $this->user->getUserID());
			if ($this_member['Member']['olli_member_gift'] == 1) {
				$membership_is_gift = true;
			} 
		}
		$this->set('membership_is_gift', $membership_is_gift);
	}
	function backfromupay_error() {}
	function backfromupay_cancel() {
		$this->redirect(DIR_WS_HOME . 'members/cart/');
	}
	
	function emptyCart() {
		$this->user->cart->emptyCart();
		$this->redirect(DIR_WS_HOME . 'members/cart/');
	}
	
	function admin_index() {
		$academic_year_stats = $this->getMemberAcademicStats();		
		$non_member_course_stats = $this->getNonMemberCourseStats();
		/*
Academic Year User Summary: 
# Annual Members:
# Fall Semester Members:
# Spring Semester Members:
Total # of Courses Registered:
# Fall students who are not members:
# Spring students who are not members:
*/
		
		$academic_year_array = $this->getCurrentAcademicYear();
		$academic_year_start = $academic_year_array['start'];
		$academic_year_end = $academic_year_array['end'];
		
		//echo $academic_year_start . '-'. $academic_year_end;

		// Get all active members
		#$members = $this->Member->findAll('Member.enable=1');
		#$members = $this->Member->findAll("Member.enable=1 AND Member.olli_member=1 AND Member.olli_member_enddate >= '" . $academic_year_start . "'", null, 'Member.olli_member_type');
		
		// Search Params
		if (isset($this->params['url']['fname'])) $fname = $this->params['url']['fname'];
		else $fname = '';
		$this->set('fname', $fname);
		
		if (isset($this->params['url']['lname'])) $lname = $this->params['url']['lname'];
		else $lname = '';
		$this->set('lname', $lname);
		
		if (!empty($fname) || !empty($lname)) {

			if (!empty($fname)) $sql_member_search .= " AND Member.fname LIKE '%" . $fname . "%'";
			if (!empty($lname)) $sql_member_search .= " AND Member.lname LIKE '%" . $lname . "%'";
		} else {
			$sql_member_search = " AND
			(
				(
					Member.olli_member=1 AND Member.olli_member_enddate >= '" . $academic_year_start . "'
				) OR (
					Member.olli_member=0
				)
			)";
		}
		
		
		// Member Query		
		$members = $this->Member->findAll("Member.enable=1 " . $sql_member_search,	null, 'Member.olli_member_type DESC');
		
		// Set template vars
		$this->set('academic_year_stats', $academic_year_stats);
		$this->set('non_member_course_stats', $non_member_course_stats);
		$this->set('courses_registered_stats', array());
		$this->set('members', $members);
	}
	
	function admin_new() {
		loadModel('Product');
		loadModel('Term');
		
		$this->Product = new Product();
		$this->Term = new Term();
				
		// Setup error placeholder
		$errors = array(); 
		
		if (isset($this->data)) {
			#if (empty($this->data['Purchase']['membership_level'])) $errors[] = 'Please select a membership level.';

			if (empty($this->data['Member']['fname'])) $errors[] = 'Please enter your first name.';
			if (empty($this->data['Member']['lname'])) $errors[] = 'Please enter your last name.';

			#if (strlen($this->data['Member']['mname']) > 1) $errors[] = 'Please enter a single character for your middle initial.';
			
			if (empty($this->data['Member']['username'])) $errors[] = 'Please enter a username.';
			else {
				$existing_account = $this->Member->find("Member.email = '" . $this->data['Member']['username'] . "' OR Member.username = '" . $this->data['Member']['username'] . "'");
					
				if (!empty($existing_account)) {
					if ($this->user->isLoggedIn()) {
						//$errors[] = 'An OLLI account has already been established using this email address.  Please double check your records to see whether or not you have already created an account.';
					} else {
						$errors[] = 'An OLLI account has already been established using this username.  Please double check your records to see whether or not you have already created an account.';
					}
				}
			}
			
			if (empty($this->data['Member']['password'])) $errors[] = 'Please enter a password for your OLLI account.';
			else {
				if (empty($this->data['Member']['confpass']) || $this->data['Member']['confpass'] != $this->data['Member']['password']) $errors[] = 'The confirmation password you entered does not match your password.';
			}
			
			if (isset($this->data['Purchase']['membership_level'])) {
				$member_product = $this->Product->find("Product.id = '" . $this->data['Purchase']['membership_level'] . "' AND Product.product_type_id = '2'");
				if (empty($member_product)) $errors[] = 'Invalid membership level section.';
			}
			
			if (count($errors) == 0) {
				//$errors[] = 'Will redirect to: ' . DIR_WS_HOME . 'members/index';
				if ($this->user->isLoggedIn()) {
					$this->data['Member']['id'] = $this->user->getUserID();
				}
				if (empty($this->data['Member']['id'])) {
					$this->data['Member']['create_date'] = date('Y-m-d H:i:s');
				}

				if (isset($this->data['Member']['interests']) && is_array($this->data['Member']['interests'])) {
					$this->data['Member']['interests'] = implode(',', $this->data['Member']['interests']);
				}
				if (isset($this->data['Member']['interests_other']) && !empty($this->data['Member']['interests_other'])) {
					$this->data['Member']['interests'] = str_replace('Other:', 'Other:'.$this->data['Member']['interests_other'], $this->data['Member']['interests']);
				}
	
				$activate_membership = false;
			
				$member_type = 'error';
				switch ($this->data['Purchase']['membership_level']) {
					case '16'; // Semi-Annual
						$activate_membership = true;
				
						$member_type = 'semi-annual';
						
						$this_registration_term = $this->Term->findActiveRegistrationTerm();
						
						$start_date = $this_registration_term['Term']['term_start'];
						$end_date = $this_registration_term['Term']['term_end'];
						
						break;
					case '17': // Annual
						$activate_membership = true;
				
						$member_type = 'annual';
						
						$this_registration_term = $this->Term->findActiveRegistrationTerm();
						$next_registration_term = $this->Term->findNextActiveRegistrationTerm();
				
						$start_date = $this_registration_term['Term']['term_start'];
						$end_date = $next_registration_term['Term']['term_end'];
						
						break;
				}
				if ($activate_membership) {
					$this->data['Member']['olli_member']		= 1;
					$this->data['Member']['olli_member_active']	= 1;
					$this->data['Member']['olli_member_enddate']	= $end_date;
					$this->data['Member']['olli_member_startdate']	= $start_date;
					$this->data['Member']['olli_member_type']	= $member_type;
					if (empty($this->data['Member']['olli_member_since'])) $this->data['Member']['olli_member_since'] = date("Y-m-d H:i:s");
				}
				
				$this->Member->save($this->data['Member']);
				#$this->user->logInById($this->Member->id);
				#$this->user->cart->addMembership($this->data['Purchase']['membership_level'], $member_product['Product']['name'], $member_product['Product']['price']);
				$this->flash('Member created.  You will now be forwarded to the normal member edit screen.', DIR_WS_HOME . 'admin/members/edit/'.$this->Member->id);
			}
		}

		$products = $this->Product->findAll('Product.product_type_id=2');
		$membership_levels = array();
		
		// Determine if this is the first semester, or second
		$next_active_term_in_academic_year = $this->Term->findNextActiveTermInAcademicYear();
		// If empty it means we are in the second semester and should not allow user to purchaes an annual (two-term) membership
		if (empty($next_active_term_in_academic_year)) {
			$allow_annual = false;
		// If !empty then this is the first semester and we should allow the user to select an annual (two-term) membership
		} else {
			$allow_annual = true;
		}
		
		// Hard coded values for now, since we only assume two semesters per year and two membership packages
		foreach($products as $product) {
			if (!$allow_annual && $product['Product']['id'] == 17) continue;
			$membership_levels[$product['Product']['id']] = $product['Product']['name'] . '($' . number_format($product['Product']['price'],2) . ')';
		}

		$this->set('membership_levels', $membership_levels);
		$this->set('errors', $errors);

	}
	
	function admin_edit($id=null) {
		$cart = array();
		
		if (isset($this->data)) {
			$this->Member->save($this->data);
			$this->flash('OLLI Membership Information Saved.', DIR_WS_HOME.'admin/members/');
		} else {
			$this->data = $this->Member->read('*', $id);
		}
		
		loadModel('Course');
		loadModel('MembersCourses');
		loadModel('Product');
		loadModel('Cart');
		loadModel('Lineitem');
		loadModel('Term');
		loadModel('AcademicYear');
		
		$this->Course = new Course();
		$this->MembersCourses = new MembersCourses();
		$this->Product = new Product();
		$this->Cart = new Cart();
		$this->Lineitem = new Lineitem();
		$this->AcademicYear = new AcademicYear();
		$this->Term = new Term();
		
		$courses = array();
		if (!empty($this->data['Member']['id'])) {
			$courses = $this->Course->query("
				SELECT *
				FROM " . $this->MembersCourses->tablePrefix . $this->MembersCourses->table . " MembersCourses
					INNER JOIN " . $this->Course->tablePrefix . $this->Course->table . " Course ON Course.id = MembersCourses.course_id
					INNER JOIN " . $this->Product->tablePrefix . $this->Product->table . " Product ON Product.id = Course.product_id
					LEFT JOIN " . $this->Term->tablePrefix . $this->Term->table . " Term ON Term.id = MembersCourses.term_id
					LEFT JOIN " . $this->AcademicYear->tablePrefix . $this->AcademicYear->table . " AcademicYear ON AcademicYear.id = Term.academic_year_id
				WHERE 
					MembersCourses.member_id = '" . $this->data['Member']['id'] . "' AND
					MembersCourses.dropped = 0
					");

			$cart = $this->Cart->findAll("Cart.member_id = '" . $this->data['Member']['id'] . "'");
		}
		
		$line_items = $this->Lineitem->findAllByMemberId($this->data['Member']['id']);
		$available_classes = $this->Course->findAllActiveClasses();
		$available_class_term = $this->Term->findActiveRegistrationTerm();

		$this->set('courses', $courses);
		$this->set('cart', $cart);
		$this->set('line_items', $line_items);
		$this->set('available_classes', $available_classes);
		$this->set('available_class_term', $available_class_term);
	}
	
	function admin_addtoclass() {
		if (isset($this->data['Member']['id']) && isset($this->data['Course']['id']) && isset($this->data['Term']['id'])) {
			loadModel('MembersCourses');
			$this->MembersCourses = new MembersCourses();
			$members_courses = array();
			$members_courses['MembersCourses'] = array();
			$members_courses['MembersCourses']['member_id'] = $this->data['Member']['id'];
			$members_courses['MembersCourses']['course_id'] = $this->data['Course']['id'];
			$members_courses['MembersCourses']['note'] = 'Added via admin ' . date("Y-m-d");
			$members_courses['MembersCourses']['register_date'] = date("Y-m-d H:i:s");
			$members_courses['MembersCourses']['term_id'] = $this->data['Term']['id'];
			$this->MembersCourses->save($members_courses);
			$this->redirect(DIR_WS_HOME . 'admin/members/edit/'.$this->data['Member']['id']);
		} else {
			$this->redirect(DIR_WS_HOME . 'admin/members/');
		}
	}
	function admin_dropclass($member_id, $course_id, $term_id) {
		loadModel('MembersCourses');
		$this->MembersCourses = new MembersCourses();
		$this->MembersCourses->dropMemberFromClassTerm($member_id, $course_id, $term_id, 'Dropped via admin ' . date("Y-m-d H:i:s"));
		$this->flash('Student dropped from class.', DIR_WS_HOME . 'admin/members/edit/'.$member_id);
	}
	
	function admin_closeorder($id) {
		loadModel('Order');

		$this->Order = new Order();
		$this->autoRender = false;
		
		$order = $this->Order->read('*', $id);

		$this->requestAction('/upay/finalizeorder/'.$id);
	}
	
	function getMemberAcademicStats() {
		// Load required models
		loadModel('AcademicYear');
		loadModel('Term');
		
		// Initialize required models
		$this->AcademicYear = new AcademicYear();
		$this->Term = new Term();
		
		// Get active academic year
		/**
		 * 
		 * Replaced:
		 *	$academic_year = $this->AcademicYear->find('AcademicYear.enable = 1 AND AcademicYear.active = 1');
		 * 	$academic_year_id = $academic_year['AcademicYear']['id'];
		 *	$academic_year_name = $academic_year['AcademicYear']['name'];
		 */
		$active_term = $this->Term->findActiveTerm();
		
		$academic_year_id = $active_term['AcademicYear']['id'];
		$academic_year_name = $active_term['AcademicYear']['name'];
		
		// Get terms associated with above academic year
		$terms = $this->Term->findAll('Term.enable = 1 AND Term.academic_year_id='.$academic_year_id, null, 'Term.term_start');
		
		$member_table = $this->Member->tablePrefix . $this->Member->table;
		
		$academic_year_start = null;
		$academic_year_end = null;

		$academic_year_stats = array();
		
		// Calculate semi-annual OLLI memberships
		foreach($terms as $term) {
			
			// Determine earliest date in academic year
			if (is_null($academic_year_start) || $term['Term']['term_start'] < $academic_year_start) {
				$academic_year_start = $term['Term']['term_start'];
			}
			
			// Determine latest date in academic year
			if (is_null($academic_year_end) || $term['Term']['term_end'] > $academic_year_end) {
				$academic_year_end = $term['Term']['term_end'];
			}
			
			// query total number of registered members for the selected term
			$sql = "
				SELECT COUNT(*) AS total
				FROM " . $member_table . " 
				WHERE 
					olli_member_type = 'semi-annual' AND
					olli_member_startdate <= '" . $term['Term']['term_start'] . "' AND
					olli_member_enddate >= '" . $term['Term']['term_end'] . "'
					";
			
			$temp_query = $this->Member->query($sql);
			$total_members = $temp_query[0][0]['total'];
			
			// append stats to academic year stats
			$academic_year_stats[] = array(
				'term_name' => '# ' . $term['Term']['name'] . ' Semester Members',
				'total' => $total_members
				);
			
		}
		
		// Query stats for annual OLLI memberships
		$sql = "
			SELECT COUNT(*) AS total
			FROM " . $member_table . " 
			WHERE 
				olli_member_type = 'annual' AND
				olli_member_startdate <= '" . $academic_year_start . "' AND
				olli_member_enddate >= '" . $academic_year_end . "'
				";
		$temp_query = $this->Member->query($sql);
		$total_members = $temp_query[0][0]['total'];
		$annual_members = array(
			'term_name' => '# Annual Members (' . $academic_year_name . ')',
			'total' => $total_members
			);
		
		// Add annual stats to beginning of stats (before semi-annual statistics)
		array_unshift($academic_year_stats, $annual_members);
		
		return $academic_year_stats;
	}
	
	function getCurrentAcademicYear() {
		loadModel('AcademicYear');
		loadModel('Term');
		
		$this->AcademicYear = new AcademicYear();
		$this->Term = new Term();

		$active_term = $this->Term->findActiveTerm();
		$academic_year_id = $active_term['AcademicYear']['id'];
		
		$academic_year_table = $this->AcademicYear->tablePrefix . $this->AcademicYear->table;
		$term_table = $this->Term->tablePrefix . $this->Term->table;
		
		$start = $this->AcademicYear->query("
			SELECT MIN(Term.term_start) AS start
			FROM " . $term_table . " Term
				INNER JOIN " . $academic_year_table . " AcademicYear ON AcademicYear.id = Term.academic_year_id
			WHERE AcademicYear.id = '" . $academic_year_id . "'");
		
		$end = $this->AcademicYear->query("
			SELECT MAX(Term.term_end) AS end
			FROM " . $term_table . " Term
				INNER JOIN " . $academic_year_table . " AcademicYear ON AcademicYear.id = Term.academic_year_id
			WHERE AcademicYear.id = '" . $academic_year_id . "'");

		return array(
			'start' => $start[0][0]['start'],
			'end'=>$end[0][0]['end']
			);
	}
	
	function getNonMemberCourseStats() {
		// Load required models
		loadModel('AcademicYear');
		loadModel('Term');
		
		// Initialize required models
		$this->AcademicYear = new AcademicYear();
		$this->Term = new Term();
		
		// Get active academic year
		/**
		 * 
		 * Replaced:
		 *	$academic_year = $this->AcademicYear->find('AcademicYear.enable = 1 AND AcademicYear.active = 1');
		 * 	$academic_year_id = $academic_year['AcademicYear']['id'];
		 *	$academic_year_name = $academic_year['AcademicYear']['name'];
		 */
		$active_term = $this->Term->findActiveTerm();
		
		$academic_year_id = $active_term['AcademicYear']['id'];
		$academic_year_name = $active_term['AcademicYear']['name'];
		
		// Get terms associated with above academic year
		$terms = $this->Term->findAll('Term.enable = 1 AND Term.academic_year_id='.$academic_year_id, null, 'Term.term_start');
		
		$member_table = $this->Member->tablePrefix . $this->Member->table;
		
		$academic_year_start = null;
		$academic_year_end = null;

		$member_course_stats = array();

		// Calculate semi-annual OLLI memberships
		foreach($terms as $term) {
			
			// Determine earliest date in academic year
			if (is_null($academic_year_start) || $term['Term']['term_start'] < $academic_year_start) {
				$academic_year_start = $term['Term']['term_start'];
			}
			
			// Determine latest date in academic year
			if (is_null($academic_year_end) || $term['Term']['term_end'] > $academic_year_end) {
				$academic_year_end = $term['Term']['term_end'];
			}
			
			// query total number of registered members for the selected term
			$sql = "
				SELECT COUNT(MembersCourses.member_id)
				FROM olli_members_courses AS MembersCourses
					INNER JOIN olli_members AS Members ON MembersCourses.member_id = Members.id
				WHERE 
					Members.enable = 1 AND 
					MembersCourses.term_id = '" . $term['Term']['id'] . "' AND
					(
						Members.olli_member = 0 OR
						Members.olli_member_active = 0 OR
				
						(
							(Members.olli_member_startdate IS NULL AND Members.olli_member_enddate IS NULL) OR
							(Members.olli_member_startdate = '' AND Members.olli_member_enddate = '') OR
							Members.olli_member_startdate > '" . $term['Term']['term_end'] . "' OR 
							Members.olli_member_enddate < '" . $term['Term']['term_start'] . "'
						)
					)
				GROUP BY MembersCourses.member_id";

			$temp_query = $this->Member->query($sql);
			$total = count($temp_query);
			
			// append stats to academic year stats
			$member_course_stats[] = array(
				'term_name' => '# ' . $term['Term']['name'] . ' students who are not members',
				'total' => $total
				);
		}
		
		return $member_course_stats;
	}
	
	//
	// For general testing
	//
	function xyz() {
		
		/*
		$membership_levels = array();
		
		// Determine if this is the first semester, or second
		$next_active_term_in_academic_year = $this->Term->findNextActiveTermInAcademicYear();
		// If empty it means we are in the second semester and should not allow user to purchaes an annual (two-term) membership
		if (empty($next_active_term_in_academic_year)) {
			$allow_annual = false;
		// If !empty then this is the first semester and we should allow the user to select an annual (two-term) membership
		} else {
			$allow_annual = true;
		}
		
		// Hard coded values for now, since we only assume two semesters per year and two membership packages
		foreach($products as $product) {
			if (!$allow_annual && $product['Product']['id'] == 17) continue;
			$membership_levels[$product['Product']['id']] = $product['Product']['name'] . '($' . number_format($product['Product']['price'],2) . ')';
		}*/
		die("XYZ");
	}
}

?>