<?php

class ConfigValueControl extends WebControl {
	var $m_name;
	var $m_wrapOutput = false;
	public function prepareContent() {
		if (!empty($this->m_name)) {
			$value = ConfigurationManager::get($this->m_name);
			$this->setRenderedContent( ConfigurationManager::get($this->m_name) );
		}
	}
}

?>