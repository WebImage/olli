<?php

FrameworkManager::loadDAO('country');
class CountryLogic {

	public static function getCountryById($id) {
		$country_dao = new CountryDAO();
		return $country_dao->load($id);
	}
	
	public static function getCountries() {
		$country_dao = new CountryDAO();
		return $country_dao->getCountries();
	}
	
	public static function getAllCountries() {
		$country_dao = new CountryDAO();
		return $country_dao->getAllCountries();
	}
}

?>