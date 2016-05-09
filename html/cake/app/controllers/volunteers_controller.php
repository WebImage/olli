<?php

class VolunteersController extends AppController {
	var $name = 'Volunteers';
	var $uses = array();
	var $errors = array();
	
	function advisory() {
		$errors = array();
		if (isset($this->params['form']['name'])) {
			// Error Checking
			if (empty($this->params['form']['name'])) $errors[] = 'Please enter your name.';
			if (empty($this->params['form']['phone'])) $errors[] = 'Please enter a phone number where we can reach you.';
			if (empty($this->params['form']['email'])) $errors[] = 'Please enter an email address where we can reach you.';
			
			// Send Email
			$fields = array(
				'name' => 'Name',
				'phone' => 'Phone',
				'email' => 'Email',
				'experience' => 'Experience');
			
			$this->sendApplication('Advisory Committee', $fields);
			$this->redirect(DIR_WS_HOME . 'pages/volunteers/volunteerthankyou');
		}
		
		$this->set('errors', $errors);
	}
	
	function assistant() {
		$errors = array();
		if (isset($this->params['form']['name'])) {
			// Error Checking
			if (empty($this->params['form']['name'])) $errors[] = 'Please enter your name.';
			if (empty($this->params['form']['class'])) $errors[] = 'Please enter the class you are planning on attending.';
			if (empty($this->params['form']['phone'])) $errors[] = 'Please enter a phone number where we can reach you.';
			if (empty($this->params['form']['email'])) $errors[] = 'Please enter an email address where we can reach you.';
			
			if (count($errors) == 0) {
				// Send Email
				$fields = array(
					'name' => 'Name',
					'phone' => 'Phone',
					'email' => 'Email',
					'class' => 'Class Attending');
				
				$this->sendApplication('Assistant Professor', $fields);
				$this->redirect(DIR_WS_HOME . 'pages/volunteers/volunteerthankyou');
			}
		}
		
		$this->set('errors', $errors);
	}
	
	function curriculum() {
		$errors = array();
		if (isset($this->params['form']['name'])) {
			// Error Checking
			if (empty($this->params['form']['name'])) $errors[] = 'Please enter your name.';
			if (empty($this->params['form']['phone'])) $errors[] = 'Please enter a phone number where we can reach you.';
			if (empty($this->params['form']['email'])) $errors[] = 'Please enter an email address where we can reach you.';
			
			// Send Email
			if (count($errors) == 0) {
				$fields = array(
					'name' => 'Name',
					'phone' => 'Phone',
					'email' => 'Email',
					'experience' => 'Experience');
				
				$this->sendApplication('Curriculum Committee', $fields);
				$this->redirect(DIR_WS_HOME . 'pages/volunteers/volunteerthankyou');
			}
		}
		
		$this->set('errors', $errors);
	}
	
	function social() {
		$errors = array();
		if (isset($this->params['form']['name'])) {
			// Error Checking
			if (empty($this->params['form']['name'])) $errors[] = 'Please enter your name.';
			if (empty($this->params['form']['phone'])) $errors[] = 'Please enter a phone number where we can reach you.';
			if (empty($this->params['form']['email'])) $errors[] = 'Please enter an email address where we can reach you.';
			
			// Send Email
			if (count($errors) == 0) {
				$fields = array(
					'name' => 'Name',
					'phone' => 'Phone',
					'email' => 'Email',
					'experience' => 'Experience');
				
				$this->sendApplication('Social Event and Member Committee', $fields);
				$this->redirect(DIR_WS_HOME . 'pages/volunteers/volunteerthankyou');
			}
		}
		
		$this->set('errors', $errors);
	}
	
	// Send application
	function sendApplication($application_name, $fields=array()) {
		$message = 'Application Name: ' . $application_name . "\r\n";
		foreach($fields as $field_key=>$field_name) {
			if (isset($this->params['form'][$field_key])) {
				$message .= "\r\n" . $field_name . ': ' . $this->params['form'][$field_key];
			}
		}
		mail(EMAIL_VOLUNTEERS, 'Application Notification: ' . $application_name, $message, 'From:'.EMAIL_FROM);
	}
}

?>