<?php
FrameworkManager::loadDAO('site');

class SiteLogic {
	function getSiteByDomain($domain_name) {
		$site_dao = new SiteDAO();
		return $site_dao->getSiteByDomain($domain_name);
	}
	function getAllSites() {
		$site_dao = new SiteDAO();
		$sites = $site_dao->loadAll();
		return $site_dao->getAllSites();
	}
	function getSiteById($site_id) {
		$site_dao = new SiteDAO();
		return $site_dao->load($site_id);
	}
	function save($site_struct) {
		$site_dao = new SiteDAO();
		return $site_dao->save($site_struct);
	}
}

?>