<?php

class PageHeaderControl extends WebControl {
	var $m_wrapOutput = false;
	var $m_debug = false;
	public function __construct($init_array=array()) {
		if (isset($init_array['debug'])) { // Convert string to boolean
			if ($init_array['debug'] == 'true') $init_array['debug'] = true;
			else $init_array['debug'] = false;
		}
		parent::__construct($init_array);
	}
	public function prepareContent() {
		$output = Page::renderHeader($this->isDebugMode());
		if ($this->isDebugMode()) $output = '<!-- // Begin Header // -->' . "\r\n" . $output .= '<!-- // End Header // -->' . "\r\n";
		$this->setRenderedContent($output);
	}
	
	private function isDebugMode() { return $this->m_debug; }
}

?>