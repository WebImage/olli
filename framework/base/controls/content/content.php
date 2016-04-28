<?php

class ContentControl extends WebControl {
	var $m_id, $m_text, $m_placeHolderId;
	var $renderOnRoot = false;
	function ContentControl($init_array=array()) {
		WebControl::WebControl($init_array);
	}
	function getInitCode() { 
		WebControl::getInitCode();
	}
}

?>