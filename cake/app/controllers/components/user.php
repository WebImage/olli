<?php
class UserComponent extends Object {
	var $retrieved_user = false;
	var $user_data = null;

	var $permissions = array();
	var $retrieved_permissions = false;
	
	// Cart loaded state
	var $cart_loaded = false;

	/**
	 * User ID
	 */
	var $uid = null;

	/**
	 * Group ID
	 */
	var $gid;
	
	function startup(&$controller) {
		/* Make Controller Available */

		$this->controller = $controller;

		/* Load Required Models */
		loadModel('Member');
		
		/* Setup Required Models */
		$this->Member = new Member();

		/* Setup Session */
		loadComponent('Session');
		$this->Session = new SessionComponent();
	}
	
	function logInById($id) {
		if ($this->user_data = $this->Member->query(
			"SELECT *
			FROM " . $this->Member->tablePrefix .  $this->Member->table . " Member
			WHERE 
				Member.id = '" . strip_tags(str_replace("'", "\'", $id)) . "' AND
				Member.enable = 1"
		)) {
			/* Only need first record */
			$this->user_data = $this->user_data[0];
			
			/* Setup Object Vars */
			$this->uid = $this->user_data['Member']['id'];

			/* Setup Session Vars */
			$this->Session->write('uid', $this->uid);
			$this->Session->write('activity', date("Y-m-d H:i:s"));
			
			/* Set last login and last activity */
			$this->user_data['Member']['last_login'] = date("Y-m-d H:i:s");
			$this->user_data['Member']['last_activity'] = date("Y-m-d H:i:s");
			
			/* Save Changes */
			$this->Member->save($this->user_data['Member']);
			
			// If cart loaded, move session cart items over to user's ID
			if ($this->cart_loaded) {
				$this->cart->changeUser('Member', $this->uid);
			}
			return true;
		} else return false;
	}
	
	function validate($username, $password) {

		/* No point in continuing if username/password aren't set */
		if (!empty($username) && !empty($password)) {

			/* Check User */
			
			if ($this->user_data = $this->Member->query(
				"SELECT *
				FROM " . $this->Member->tablePrefix .  $this->Member->table . " Member
				WHERE 
					Member.enable = 1 AND
					(
						Member.email = '" . strip_tags(str_replace("'", "\'", $username)) . "' OR
						Member.username = '" . strip_tags(str_replace("'", "\'", $username)) . "'
					) AND
					Member.password = '" . strip_tags(str_replace("'", "\'", $password)) . "'"
			)) {
				/* Only need first record */
				$this->user_data = $this->user_data[0];
				
				/* Setup Object Vars */
				$this->uid = $this->user_data['Member']['id'];

				/* Setup Session Vars */
				$this->Session->write('uid', $this->uid);
				$this->Session->write('activity', date("Y-m-d H:i:s"));
				
				/* Set last login and last activity */
				$this->user_data['Member']['last_login'] = date("Y-m-d H:i:s");
				$this->user_data['Member']['last_activity'] = date("Y-m-d H:i:s");
				
				/* Save Changes */
				$this->Member->save($this->user_data['Member']);
				
				// If cart loaded, move session cart items over to user's ID
				if ($this->cart_loaded) {
					$this->cart->changeUser('Member', $this->uid);
				}
				
				return true;
			} else return false;
		} else return false;

		return false;
	}
	
	function isLoggedIn() {
		if ($this->Session->check('uid')) {

			$this->uid = $this->Session->read('uid');
			
			if ($this->user_data = $this->Member->query(
				"SELECT *
				FROM " . $this->Member->tablePrefix .  $this->Member->table . " User
				WHERE 
					User.enable = 1 AND
					User.id = '" . $this->getUserId() . "'"
			)) {
				$this->user_data = $this->user_data[0];
				return true;
			} else {
				return false;
			}
		} else return false;

		return false;
	}
	
	/**
	 * Log user out
	 */
	function destroy() {
		$this->Session->del('uid');
		$this->user_data = null;
		$this->initCart(); // Clear cart
	}
	
	function getUserId() { return $this->uid; }
	
	/*
	function isActive() {
		if ($this->isLoggedIn()) {
			
		} else return false;
	}
	*/
	
	function getData($field) {
		if (isset($this->user_data['User'][$field])) {
			return $this->user_data['User'][$field];
		} else return false;
	}
	
	/* Cart Functions */
	function initCart() {
		// Load Cart component
		loadComponent('Cart');

		// Setup user type & id
		$user_type = $this->isLoggedIn() ? 'Member':'Session';
		$user_id = $this->isLoggedIn() ? $this->getUserId() : session_id();
		
		// Initialize cart object
		$this->cart = new OlliCartComponent($user_type, $user_id);
		$this->cart->setUser($this);
		$this->cart_loaded = true;
	}

}

class OlliUserComponent extends UserComponent {
	/**
	 * @returns boolean
	 * BEWARE: Thiis function does not check for active member status
	 * It ONLY checks whether a person has started the OLLI membership process.  This function will return true if the person is an active member, was a member in the past, or started the membership process
	 */
	function isOlliMember() {
		if ($this->isLoggedIn()) {
			return ($this->getData('olli_member') == 1);
		} else return false;
	}
	
	/**
	 * @returns boolean
	 * Checks whether this is an active OLLI membership
	 */
	function isActiveOlliMember() {
		if ($this->isLoggedIn()) {
			// Check whether the member appears to be an active member, and then investigates start and end dates
			if ($this->getData('olli_member') == 1 && $this->getData('olli_member_active') == 1) {
				//$start = cwi_db_to_timestamp($this->getOlliStartDate());
				$end = cwi_db_to_timestamp($this->getOlliEndDate());
				if ($end >= mktime()) return true;
				return false;
			} else return false;
		} else return false;
	}
	function getOlliStartDate() { return $this->getData('olli_member_startdate'); }
	function getOlliEndDate() { return $this->getData('olli_member_enddate'); }
	
	/**
	 * @return INT number of classes in the current registration term the user is in
	 */
	function getNumActiveRegistrationClasses() {
		loadModel('Term');
		loadModel('MembersCourses');
		
		$this->Term = new Term();
		$this->MembersCourses = new MembersCourses();
		
		$term = $this->Term->findActiveRegistrationTerm();
		
		$sql_where = "MembersCourses.member_id='" . $this->getUserId() . "' AND 
			MembersCourses.term_id='" . $term['Term']['id'] . "'";
			
		if ($this->isActiveOlliMember()) {
			$sql_where .= " AND Course.members_free = 0 ";
		}
		$members_courses = $this->MembersCourses->findAll($sql_where);
		return count($members_courses);
	}
	
	/** 
	 * @return INT
	 * Gets the number of free classes an OLLI member is allowed to register for in a single term
	 */
	function getAllowedOlliMemberFreeClassPerTerm() { return 3; }
	
	/**
	 * @return INT
	 * Returns the number of classes this user is allowed 
	 */
	function getNumFreeClassesLeft($include_cart_in_count=false) {
		if ($this->isActiveOlliMember()) {
			$num_left = ($this->getAllowedOlliMemberFreeClassPerTerm() - $this->getNumActiveRegistrationClasses());
			if ($include_cart_in_count) {
				$courses = $this->cart->getItems(1);
				$num_left -= count($courses);
			}
			return $num_left;
		} else {
			// Not an active OLLI member so they will not receive any free classes
			return 0;
		}
	}
		
}

?>