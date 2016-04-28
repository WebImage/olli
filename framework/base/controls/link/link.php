<?php

FrameworkManager::loadControl('html');

class LinkControl extends WebControl {
	var $m_wrapOutput = '<a%s>%s</a>';
	var $m_href;
	function LinkControl($init=array()) {
		WebControl::WebControl($init);
		$this->addPassThru('href');
		
		if (substr($this->m_href, 0, 2) == '~/') {
			if (Page::isAdminRequest()) {
				$this->m_href = ConfigurationManager::get('DIR_WS_ADMIN_CONTENT') . substr($this->m_href, 2);
			} else {
				$this->m_href = ConfigurationManager::get('DIR_WS_HOME') . substr($this->m_href, 2);
			}
		}
	}
	function getHref() { return $this->m_href; }
	function setHref($href) { $this->m_href = $href; }
}

?>