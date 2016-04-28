<?php

FrameworkManager::loadLibrary('formbuilder');

class FormControl extends WebControl {
	#var $m_id, $m_text, $m_placeHolderId;
	#var $renderOnRoot = false;
	#var $elements = array();
	private $formFieldContainer;
	function FormControl($init_array=array()) {
		WebControl::WebControl($init_array);
		$this->formFieldContainer = new FormElementContainer();
		$this->formFieldContainer->setOption('labelPosition', LABEL_POS_TABLE);
		$this->formFieldContainer->setOption('tableCellPadding', 5);
	}
	
	function prepareContent() {
		$form_builder = new FormBuilder();
		$form_builder->addElement($this->formFieldContainer);
		$this->setRenderedContent($form_builder->render());
	}
	
	function addElement($element) {
		$this->formFieldContainer->addElement($element);
	}
}

?>