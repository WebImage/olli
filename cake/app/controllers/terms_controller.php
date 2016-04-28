<?php

class TermsController extends AppController {
	var $name = 'Terms';
	var $uses = array('AcademicYear', 'Term');
	function index() {
		$active_term		= $this->Term->findActiveTerm();
		$registration_term	= $this->Term->findActiveRegistrationTerm();
		$terms			= $this->Term->findAllActive();
		$next_term		= $this->Term->findNextActiveTerm();
		$next_registration_term	= $this->Term->findNextActiveRegistrationTerm();
		
		$this->set('terms', $terms);
		$this->set('active_term', $active_term);
		$this->set('registration_term', $registration_term);
		$this->set('next_active_term', $next_term);
		$this->set('next_registration_term', $next_registration_term);
		
	}
	
	function admin_index() {
		$this->index();
	}
	
	function admin_edit($academic_year=null) {
	}

}

?>