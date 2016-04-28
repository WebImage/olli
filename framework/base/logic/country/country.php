<?php

FrameworkManager::loadDAO('country');
class CountryLogic {

	function getCountryById($id) {
		$country_dao = new CountryDAO();
		return $country_dao->load($id);
	}
	
	function getCountries() {
		$country_dao = new CountryDAO();
		return $country_dao->getCountries();
	}
	
	function getAllCountries() {
		$country_dao = new CountryDAO();
		return $country_dao->getAllCountries();
	}
}

?>