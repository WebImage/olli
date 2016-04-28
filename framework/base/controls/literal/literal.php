<?php

class LiteralControl extends WebControl {
	var $m_text;
	var $m_for; // render as label instead of text, i.e. <label for="firstname">First Name</label>
	var $m_processInternal = false;
	var $m_wrapOutput = '';
	
	var $m_struct; // Only used if used in form - uses content from Page::getStruct
	var $m_structKey; // for use with forms and if m_struct is set
	var $m_htmlTag; // Only used if m_struct is defined;
	
	function LiteralControl($init_array=array()) {
		WebControl::WebControl($init_array);
		$this->addPassThru('for');
	}

	function prepareContent() {
		$output = '';
		if ($this->getFor()) $this->m_wrapOutput = '<label%s>%s</label>';
		if ($this->getInnerCode()) $output = $this->getInnerCode();
		if ($this->getStruct()) $output = $this->getProcessStructOutput();
		if (strlen($this->m_text) > 0) $output = $this->m_text;
		$this->setRenderedContent($output);
	}
			
	function getFor() { if (!empty($this->m_for)) return $this->m_for; else return false; }
	function getStruct() { if (!empty($this->m_struct)) return $this->m_struct; else return false; }
		function getStructKey() {
		if (empty($this->m_structKey)) {
			return $this->getId();
		} else {
			return $this->m_structKey;
		}
	}
	function getText() { return $this->m_text; }
	function setFor($control_id) { $this->m_for = $control_id; }
	function setText($text) { $this->m_text = $text; }
	function setStruct($struct) { $this->m_struct = $struct; }
	
	function getProcessStructOutput() {
		if (!empty($this->m_htmlTag)) {
			$this->resetPassThrus();
			$this->setWrapOutput('<h1%s>%s</h1>');
		}
		
		if ($struct = $this->getStruct()) {
			$name = $this->getStructKey();
			if ($var_struct = Page::getStruct($struct)) {
				if (property_exists($var_struct, $name)) {
					return $var_struct->$name;
				}
			}
		}
	}
}

?>