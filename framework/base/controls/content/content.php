<?php

class ContentControl extends WebControl {
	var $m_id, $m_text, $m_placeHolderId;
	var $renderOnRoot = false;
	function __construct($init_array=array()) {
		parent::__construct($init_array);
	}
	function getInitCode() { 
		parent::getInitCode();
	}
}

?>