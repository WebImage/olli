<?php

FrameworkManager::loadDAO('term');
class TermLogic {

    public static function getToday() {
        $today = date('Y-m-d H:i:s');
//        if (Roles::isUserInRole('AdmBase')) {
            $override_today = SessionManager::get('overridetoday');
            if (!empty($override_today)) $today = $override_today;
//        }
        return $today;
    }
	public static function getAllTerms() {
		$term_dao = new TermDAO();
		return $term_dao->loadAll();
	}

	public static function getTerms($oldest_first=true) {
		$term_dao = new TermDAO();
		return $term_dao->getTerms($oldest_first);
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
		return $term_dao->getCurrentAndPreviousRegistrationTerms(static::getToday());
	}

	/**
	 * @return TermStruct|bool
	 */
	public static function getActiveTerm() {
		$term_dao = new TermDAO();
		return $term_dao->getActiveTerm(static::getToday());
	}
	/**
	 * Returns the active registration term for the current date.
	 * @return TermStruct|bool
	 */
	public static function getActiveRegistrationTerm() {
		$term_dao = new TermDAO();
		return $term_dao->getActiveRegistrationTerm(static::getToday());
	}

	public static function getNextActiveTerm() {
		$term_dao = new TermDAO();
		return $term_dao->getNextActiveTerm(static::getToday());
	}

	public static function getNextActiveTermInAcademicYear() {
		$term_dao = new TermDAO();
		return $term_dao->getNextActiveTermInAcademicYear(static::getToday());
	}

	public static function getNextActiveRegistrationTerm() {
		$term_dao = new TermDAO();
		return $term_dao->getNextActiveRegistrationTerm(static::getToday());
	}

	public static function getNextNActiveRegistrationTerms($num_terms) {
		if (is_numeric($num_terms)) {
			$term_dao = new TermDAO();
			return $term_dao->getNextNActiveRegistrationTerms($num_terms, static::getToday());
		} else {
			return new ResultSet();
		}
	}

	public static function getRemainingActiveRegistrationTerms() {
		$term_dao = new TermDAO();
		return $term_dao->getRemainingActiveRegistrationTerms(static::getToday());
	}
}