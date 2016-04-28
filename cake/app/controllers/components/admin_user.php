<?php
class AdminUserComponent extends Object {
	var $retrieved_user = false;
	var $user_data = null;
	
	var $permissions = array();
	var $retrieved_permissions = false;

	/**
	 * User ID
	 */
	var $admin_uid = null;

	/**
	 * Group ID
	 */
	var $gid;
	
	function startup(&$controller) {
		/* Make Controller Available */

		$this->controller = $controller;
		
		/* Load Required Models */
		loadModel('AdminUser');
		
		/* Setup Required Models */
		$this->AdminUser = new AdminUser();
		
		/* Setup Session */
		loadComponent('Session');
		$this->Session = new SessionComponent();
		
		
	}
	
	function validate($username, $password) {

		/* No point in continuing if username/password aren't set */
		if (!empty($username) && !empty($password)) {

			/* Check User */
			
			if ($user = $this->AdminUser->query(
				"SELECT *
				FROM " . $this->AdminUser->tablePrefix .  $this->AdminUser->table . " AdminUser
				WHERE 
					AdminUser.enable = 1 AND
					AdminUser.username = '" . strip_tags(str_replace("'", "\'", $username)) . "' AND
					AdminUser.password = '" . strip_tags(str_replace("'", "\'", $password)) . "'"
			)) {
				/* Only need first record */
				$user = $user[0];
				
				/* Setup Object Vars */
				$this->admin_uid = $user['AdminUser']['id'];

				/* Setup Session Vars */
				$this->Session->write('admin_uid', $this->admin_uid);
				$this->Session->write('admin_activity', date("Y-m-d H:i:s"));
				
				/* Set last login and last activity */
				$user['AdminUser']['last_login'] = date("Y-m-d H:i:s");
				$user['AdminUser']['last_activity'] = date("Y-m-d H:i:s");
				
				/* Save Changes */
				$this->AdminUser->save($user['AdminUser']);

				return true;
			} else return false;
		} else return false;

		return false;
	}
	
	function isLoggedIn() {
		/*
		if ($this->Session->check('admin_uid')) {
		*/
			$this->admin_uid = $this->Session->read('admin_uid');
			
			if ($user = $this->AdminUser->query(
				"SELECT *
				FROM " . $this->AdminUser->tablePrefix .  $this->AdminUser->table . " AdminUser
				WHERE 
					AdminUser.enable = 1 AND
					AdminUser.id = '" . $this->getUserId() . "'"
			)) {
				$this->user_data = $user[0];
				return true;
			} else {
				return false;
			}
		/*
		} else return false;
		*/
	}
	
	/**
	 * Log user out
	 */
	function destroy() {
		$this->Session->del('admin_uid');
		$this->user_data = null;
	}
	
	function getUserId() { return $this->admin_uid; }
	
	function isActive() {
		if ($this->isLoggedIn()) {
			
		} else return false;
	}

}

?>