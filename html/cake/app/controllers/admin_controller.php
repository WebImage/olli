<?php

class AdminController extends AppController {
	var $name = 'Admin';
	var $uses = array();
	/**
	 * No reason to ever see index
	 */
	function index() { $this->redirect(DIR_WS_HOME . 'admin/login'); }
	
	function login() {
		if (isset($this->params['url']['logoff'])) $this->admin_user->destroy();
	
		// Setup error container
		$errors = array();
		
		// Process Form
		if (isset($this->data)) {
			if ($this->admin_user->validate($this->data['User']['username'], $this->data['User']['password'])) {
				$this->flash('You are not being logged in.  If you are not automatically forward, click here.', DIR_WS_HOME . 'admin/members/');
			} else {
				$errors[] = 'The username/password combination you entered was invalid.';
			}
		}
		$this->set('errors', $errors);
	}
}

?>