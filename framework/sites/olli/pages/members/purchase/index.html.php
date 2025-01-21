<?php

// Load logic
FrameworkManager::loadLogic('membership'); // Core membership logic
FrameworkManager::loadLogic('member'); // OLLI member logic
FrameworkManager::loadLogic('memberterm'); // OLLI member logic
FrameworkManager::loadLogic('memberprofile'); // OLLI member profile logic
// Load data structure
FrameworkManager::loadStruct('membership');
FrameworkManager::loadStruct('memberprofile');

$course_sku_id = Page::get('course');
// Where should we forward the user next (may be modified below)
$next_step_url = ConfigurationManager::get('DIR_WS_HOME') . 'members/cart/';

// Get display controls
$membership_levels = Page::getControlById('membership_levels');
$membership_nolevels = Page::getControlById('membership_nolevels');

$membership = Membership::getProvider();
$user = $membership->getUser();
if (!$user) {
	$login_link = Page::getControlById('login_link');
	if ($login_link) {
		$login_link->visible(true);
	}
}
$req_profile_fields = true;
$req_user_fields = true;

if ($membership->getUser()) { // If the person is already signed in, there's no point in having them fill out the questions again
	$user_fields = Page::getControlById('user_fields');
	$profile_fields = Page::getControlById('profile_fields');
	$req_user_fields = false;

	$user_fields->visible(false);
	if (!MemberProfileLogic::memberNeedsToFillInProfile($user->getId())) {
		$req_profile_fields = false;
		$profile_fields->visible(false);
	}
} else {
	$return_path = PathManager::getCurrentUrl();

	$account_message = Page::getControlById('account_message');
//	$account_message->setText('<p>Already have an account?  <a href="' . ConfigurationManager::get('DIR_WS_HOME') . 'login.html?returnpath=' . urlencode($return_path) . '">Login here first.</a></p>');
}

FrameworkManager::loadLogic('course');
FrameworkManager::loadLogic('term');

$course_sku = null;
$term = TermLogic::getActiveRegistrationTerm();

if (is_numeric($course_sku_id)) {

	$course_sku = CourseSkuLogic::getCourseSkuByObjectId($course_sku_id);

	if ($course_sku->term_id == $term->id) {
		// Allows a user to continue registering for a course after they have added the membership to their cart
		if (null !== $course_sku) $next_step_url = ConfigurationManager::get('DIR_WS_HOME') . 'courses/add.html?option=' . $course_sku_id;
	} else {
		ErrorManager::addError('You cannot register for a course that is not part of the current registration term');
	}
}

/**
 * Check if the user is already a member
 */
//    if (MemberTermLogic::isMemberOrMembershipInCart($membership, $term->id))) {
if ($user && MemberTermLogic::isMemberInTerm($user->getId(), $term->id)) {
	Page::redirect($next_step_url);
}

/**
 * Retrieve the membership types that are available for purchase today
 */
$member_types = MemberSkuLogic::getAvailableMemberTypes();

if ($member_types->getCount() == 0 || ErrorManager::anyDisplayErrors()) {
	// If there are not currently any membership types available for purchase (e.g. between semesters), hide controls and display friendly message.
	$membership_levels->visible(false);
	$membership_nolevels->visible(true);
} else {
	// Iterate through membership types and select previously selected membership level
	$rs_member_types = new ResultSet();

	while ($member_type = $member_types->getNext()) {
		if ($member_type->enable == 1) {
			if ($member_type->sku_id == Page::get('member_level') || $member_types->getCount() == 0) {
				$member_type->selected = ' checked="true" ';
			} else {
				$member_type->selected = '';
			}
			$member_type->display_price = $member_type->price == 0 ? 'Free' : '$'.number_format($member_type->price, 2);

			$rs_member_types->add($member_type);
		}
	}

	// Membership levels data list - set data
	$dl_membership_levels = Page::getControlById('dl_membership_levels');
	$dl_membership_levels->setData($rs_member_types);

	/**
	 * Handle Posted Data
	 */
	if (Page::isPostBack()) {
		if (strlen(Page::get('member_level')) == 0) ErrorManager::addError('Please select a membership level.');

		$member_profile = new MemberProfileStruct();

		if ($membership->getUser()) {
			if ($existing_profile = MemberProfileLogic::getMemberProfileByMembershipId($membership->getUser()->getId())) {
				$member_profile = $existing_profile;
			}
		}

		$agree_terms = (Page::get('agree_terms') == 'true');

		if ($req_user_fields && !$agree_terms) ErrorManager::addError('You must agree to the Terms and Conditions in order to continue');

		// Member profile struct
		if ($req_profile_fields) {
			$member_profile->fname = Page::get('first_name');
			#$member_profile->middle_initial	= Page::get('middle_initial');
			$member_profile->lname       = Page::get('last_name');
//			$member_profile->gender      = Page::get('gender');
//			$member_profile->age         = Page::get('age');
//			$member_profile->birth_month = Page::get('birth_month');
			$member_profile->addr1    = Page::get('address1');
			$member_profile->city        = Page::get('city');
			$member_profile->state       = Page::get('state');
			$member_profile->zip         = Page::get('zip');
			$member_profile->phone1      = Page::get('phone1');

			/**
			 * Error Checking
			 */
			if (empty($member_profile->fname)) ErrorManager::addError('Please enter a first name.');
			if (empty($member_profile->lname)) ErrorManager::addError('Please enter your last name.');
			#if (empty($member_profile->gender))		ErrorManager::addError('Please specify your gender.');
			#if (empty($member_profile->age))		ErrorManager::addError('Please enter your age.');
			#if (empty($member_profile->birth_month))	ErrorManager::addError('Please select your birth month.');
			if (empty($member_profile->addr1)) ErrorManager::addError('Please enter your address.');
			if (empty($member_profile->city)) ErrorManager::addError('Please enter your city.');

			// Check state
			if (empty($member_profile->state)) ErrorManager::addError('Please enter your state.');
			else if (preg_match('/[^A-Z]+/i', $member_profile->state)) {
				ErrorManager::addError('State should be a two-character state abbreviation.');
			}

			// Check ZIP
			if (empty($member_profile->zip)) ErrorManager::addError('Please enter a zip code for your address.');

			// Check phone
			if (empty($member_profile->phone1)) ErrorManager::addError('Please enter a contact phone number.');
			else {
				// Get phone digits only
				$phone1 = preg_replace('/[^0-9]+/', '', $member_profile->phone1);
				if (strlen($phone1) < 10) {
					$phone_error = 'Your phone number did not include enough digits.';

					// If there are 7 digits, they probably just forgot to add their area code.  Make note of that in the error here
					if (strlen($phone) >= 7) $phone_error .= '  Be sure to include your area code.';

					ErrorManager::addError($phone_error);
				} else {
					if (substr($phone1, 0, 1) == '1') $phone1 = substr($phone1, 1); // Drop country code
					if (strlen($phone1) > 10) ErrorManager::addError('Phone number should be in the format (###) ###-#### or ###-###-####.');
				}
			}
		}

		if ($req_user_fields) {
			$username = Page::get('username');
			$email    = Page::get('email');
			$password = Page::get('password');
			$confpass = Page::get('confpass');

			$user_count  = 0;
			$email_count = 0;

			if (strlen($username) == 0) ErrorManager::addError('Please specify a username.  Must be 5-15 alphanumeric characters.');
			else {
				$user_count = MembershipLogic::getNumMembershipsByUsername($username);

				if ($user_count > 0) ErrorManager::addError('The username you entered is already being used.  Please double check that you have not already created an account.');
			}

			if (strlen($email) == 0) ErrorManager::addError('Please enter your email address.');
			else {
				$email_count = MembershipLogic::getNumMembershipsByEmail($email);
				// If a membership already exists with this email addres, throw an error; only display if the user error above is not shown
				if ($user_count == 0 && $email_count > 0) ErrorManager::addError('The email you entered is already in use.  Please double check that you have not already created an account.');
			}

			if ($password != $confpass) ErrorManager::addError('The confirm password you entered did not match the password you entered.');
		}

		if (!ErrorManager::anyDisplayErrors()) {
			// Only need to setup the membership struct if this user is not a member
			if (!$membership->getUser()) {
				$membership_struct = new MembershipStruct();
				$membership_struct->email	= $email;
				$membership_struct->enable	= 1;
				$membership_struct->password	= $password;
				$membership_struct->username	= $username;
			}

			FrameworkManager::loadLogic('product');

			$sku_id = Page::get('member_level');

			if ($sku = ProductLogic::getSkuById($sku_id)) {
				$message = '';
				$membership->addCartItem($sku, 1, $message);
				#Page::redirect(ConfigurationManager::get('DIR_WS_HOME') . 'members/cart/');
			} else {
				ErrorManager::addError('There is an error with the membership you selected.  Please contact support.');
			}

			if ($membership->getUser()) { // Already a user and logged in
				$member_profile->membership_id = $membership->getUser()->getId();
				MemberProfileLogic::save($member_profile);
				Page::redirect($next_step_url);
			} else {
				/** @var MembershipUser $membership */
				if ($membership = Membership::createUserAndLogin($membership_struct)) {
					$member_profile->membership_id = $membership->getId();
					MemberProfileLogic::save($member_profile);

					/**
					 * Record Terms and Conditions agreement
					 */
					$first_agree_terms = Membership::getParameter('first_agree_terms');
					if (!$first_agree_terms) {
						Membership::setParameter('first_agree_terms', date('Y-m-d H:i:s'));
					}
					Membership::setParameter('agree_terms', date('Y-m-d H:i:s'));

					Page::redirect($next_step_url);
				} else {
					ErrorManager::addError('Unable to create account. Please contact support.');
				}
			}
		}
	} else {
		if ($membership->getUser() && ($member_profile = MemberProfileLogic::getMemberProfileByMembershipId($membership->getUser()->getId()))) {
			Page::set('first_name', $member_profile->fname);
//			#Page::set('middle_initial', $member_profile->middle_initial);
			Page::set('last_name', $member_profile->lname);
//			Page::set('gender', $member_profile->gender);
//			Page::set('age', $member_profile->age);
//			Page::set('birth_month', $member_profile->birth_month);
			Page::set('address1', $member_profile->addr1);
			Page::set('address2', $member_profile->addr2);
			Page::set('city', $member_profile->city);
			Page::set('state', $member_profile->state);
			Page::set('zip', $member_profile->zip);
			Page::set('phone1', $member_profile->phone1);
		}
	}
}

//$rs_months = ResultSetHelper::buildResultSetFromArray( array('' => '-- Select Month --', 1=>'January', 2=>'February', 3=>'March', 4=>'April', 5=>'May', 6=>'June', 7=>'July', 8=>'August', 9=>'September', 10=>'October', 11=>'November', 12=>'December') );
//$cbo_birth_month = Page::getControlById('birth_month');
//$cbo_birth_month->setData($rs_months);