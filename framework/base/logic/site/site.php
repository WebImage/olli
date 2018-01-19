<?php
FrameworkManager::loadDAO('site');

class SiteLogic {
	public static function getSiteByDomain($domain_name) {
		$site_dao = new SiteDAO();
		return $site_dao->getSiteByDomain($domain_name);
	}
	public static function getAllSites() {
		$site_dao = new SiteDAO();
		$sites = $site_dao->loadAll();
		return $site_dao->getAllSites();
	}
	public static function getSiteById($site_id) {
		$site_dao = new SiteDAO();
		return $site_dao->load($site_id);
	}
	public static function save($site_struct) {
		$site_dao = new SiteDAO();
		return $site_dao->save($site_struct);
	}
}

?>