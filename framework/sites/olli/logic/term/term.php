<?php

FrameworkManager::loadDAO('term');
class TermLogic {

	function getAllTerms() {
		$term_dao = new TermDAO();
		return $term_dao->loadAll();
	}
	
	function getTermsByAcademicYear($academic_year) {
		$term_dao = new TermDAO();
		return $term_dao->getTermsByAcademicYear($academic_year);
	}
	
	function getTermById($id) {
		$term_dao = new TermDAO();
		return $term_dao->load($id);
	}
	
	function save($term_struct) {
		$term_dao = new TermDAO();
		return $term_dao->save($term_struct);
	}
	
	function delete($term_id) {
		$term_dao = new TermDAO();
		return $term_dao->delete($term_id);
	}
	
	function getCurrentAndPreviousRegistrationTerms() {
		$term_dao = new TermDAO();
		return $term_dao->getCurrentAndPreviousRegistrationTerms();
	}
	
	function getActiveTerm() {
		$term_dao = new TermDAO();
		return $term_dao->getActiveTerm();
	}
	function getActiveRegistrationTerm() {
		$term_dao = new TermDAO();
		return $term_dao->getActiveRegistrationTerm();
	}
	
	function getNextActiveTerm() {
		$term_dao = new TermDAO();
		return $term_dao->getNextActiveTerm();
	}
	
	function getNextActiveTermInAcademicYear() {
		$term_dao = new TermDAO();
		return $term_dao->getNextActiveTermInAcademicYear();
	}
	
	function getNextActiveRegistrationTerm() {
		$term_dao = new TermDAO();
		return $term_dao->getNextActiveRegistrationTerm();
	}
	
	function getNextNActiveRegistrationTerms($num_terms) {
		if (is_numeric($num_terms)) {
			$term_dao = new TermDAO();
			return $term_dao->getNextNActiveRegistrationTerms($num_terms);
		} else {
			return new ResultSet();
		}
	}
	
	function getRemainingActiveRegistrationTerms() {
		$term_dao = new TermDAO();
		return $term_dao->getRemainingActiveRegistrationTerms();
	}
}

?>