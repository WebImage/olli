<?php

FrameworkManager::loadDAO('term');
class TermLogic {

	public static function getAllTerms() {
		$term_dao = new TermDAO();
		return $term_dao->loadAll();
	}
	
	public static function getTermsByAcademicYear($academic_year) {
		$term_dao = new TermDAO();
		return $term_dao->getTermsByAcademicYear($academic_year);
	}
	
	public static function getTermById($id) {
		$term_dao = new TermDAO();
		return $term_dao->load($id);
	}
	
	public static function save($term_struct) {
		$term_dao = new TermDAO();
		return $term_dao->save($term_struct);
	}
	
	public static function delete($term_id) {
		$term_dao = new TermDAO();
		return $term_dao->delete($term_id);
	}
	
	public static function getCurrentAndPreviousRegistrationTerms() {
		$term_dao = new TermDAO();
		return $term_dao->getCurrentAndPreviousRegistrationTerms();
	}
	
	public static function getActiveTerm() {
		$term_dao = new TermDAO();
		return $term_dao->getActiveTerm();
	}
	public static function getActiveRegistrationTerm() {
		$term_dao = new TermDAO();
		return $term_dao->getActiveRegistrationTerm();
	}
	
	public static function getNextActiveTerm() {
		$term_dao = new TermDAO();
		return $term_dao->getNextActiveTerm();
	}
	
	public static function getNextActiveTermInAcademicYear() {
		$term_dao = new TermDAO();
		return $term_dao->getNextActiveTermInAcademicYear();
	}
	
	public static function getNextActiveRegistrationTerm() {
		$term_dao = new TermDAO();
		return $term_dao->getNextActiveRegistrationTerm();
	}
	
	public static function getNextNActiveRegistrationTerms($num_terms) {
		if (is_numeric($num_terms)) {
			$term_dao = new TermDAO();
			return $term_dao->getNextNActiveRegistrationTerms($num_terms);
		} else {
			return new ResultSet();
		}
	}
	
	public static function getRemainingActiveRegistrationTerms() {
		$term_dao = new TermDAO();
		return $term_dao->getRemainingActiveRegistrationTerms();
	}
}