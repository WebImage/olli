<?php
FrameworkManager::loadControl('html');
class HtmlDataControl extends HtmlControl {
	/**
	 * Half of this stuff should be down in SelectControl... 
	 */
	var $m_data;
	var $m_dataSource;
	var $_dataSourceType = 'Logic';
	
	var $m_defaultKey = '';
	var $m_defaultText = '';
	
	var $m_multiple;
	var $m_size;
	
	var $m_htmlBetweenRows = ''; // i.e. <br />
	
	function HtmlDataControl($init=array()) {
		HtmlControl::HtmlControl($init);
		$this->setData(new Collection());
	}
	
	function prepareHtmlTagFormat() {
		#$this->setWrapOutput('<select%s>%s</select>');
	}
	function prepareHtmlTagAttributes() {
		#if (!empty($this->m_multiple)) {
		#	$this->setName($this->getName() . '[]');
		#}
	}
	
	function getDataSource() { return $this->m_dataSource; } 
	function setDataSource($str_source) {
		$this->m_dataSource = $str_source;
	}
	function getData() {
		return $this->m_data;
	}
	function setData($ilist_object) { 
		$this->m_data = $ilist_object;
		$this->m_data->resetIndex(); // In case of reuse, make sure index is reset
	}
	
	function bindData() {
		list($class_name, $method_name) = explode('::', $this->getDataSource());
		$logic = strtolower(str_replace('Logic', '', $class_name));
		FrameworkManager::loadLogic($logic);
		$data = eval('return ' . $this->getDataSource() . ';');

		if (isset($data)) {
			$this->setData($data);
		}
	}
	
	function prepareHtmlTagContent() {
		#
	}
	/*
	if ($struct = $this->getStruct()) {
	if ($var_struct = Page::getStruct($struct)) {
		$load_defaults = false;
		$name = $this->getId();
		if (property_exists($var_struct, $name)) {
			$this->setValue($var_struct->$name);
	$page->template_id = 1;
	*/
	function getDataSourceType() { return $this->_dataSourceType; }
	function setDataSourceType($type) { $this->_dataSourceType = $type; }
}

class MultipleChoiceControl extends DataWebControl { // Not yet fully integrated with type=select or with autoStruct
	var $_displayType = 'radio'; // {select,checkbox,radio}
	var $m_name;
	var $m_selected = array();
	var $_betweenTemplate = '';
	
	function MultipleChoiceControl($init_array=array()) {
		DataWebControl::DataWebControl($init_array);
		
		$this->addPassThru('multiple');
		$this->addPassThru('size');
		$this->addPassThru('name');
		$this->addPassThru('onchange');
	}
	
	function getDisplayType() { return strtolower($this->_displayType); }
	function setDisplayType($type) { $this->_displayType = $type; }
	
	function setValue($value) {
		if (!is_array($value)) $value = array($value);
		$this->m_selected = $value;
	}
	function setValues($value_array) {
		$this->m_selected = $value_array;
	}
	
	function getSelected() {
		if ($post_val = Page::get($this->getId())) {
			if (!is_array($post_val)) $post_val = array($post_val);
			return $post_val;
		} else {
			return $this->m_selected;
		}
	}
	
	function getName() {
		$name = $this->m_name;
		if (empty($name)) $name = $this->getId();
		return $name;
	}
	function setName($name) { $this->m_name = $name; }
	
	function prepareContent() {
		$display_type = $this->getDisplayType();
		$data = $this->getData();
		$id = $this->getId();
		$output = '';
		if ($display_type == 'select') {
			$this->setWrapOutput('<select%s>%s</select>');
		} else {
			$this->setWrapOutput('');
		}
		
		$selected_values = $this->getSelected();
		
		$row_index = -1;
		while ($row = $data->getNext()) {
			$row_index++;
			$row_id = $id . '_' . $row_index;
			$row_name = $id;
			if ($display_type == 'checkbox') $row_name .= '[]';
			$key = $row->id;
			$text = $row->name;
			
			switch ($display_type) {
				case 'checkbox':
				case 'radio':
					$output .= '<input type="' . $display_type . '" name=""';
					if (in_array($key, $selected_values)) $output .= ' checked="true"';
					$output .= ' /> <label for="' . $row_id . '">' . $text . '</label>';
					if ($data->getCurrentIndex() < ($data->getCount() -1)) $output .= $this->getBetweenTemplate();
					break;
				case 'select':
					$output .= '<option value="' . $key . '"';
					if (strlen($key) > 0 && in_array($key, $selected_values)) $output .= ' selected="true"';
					$output .= '>' . $text . '</option>';
					break;
			}
		}
		$this->setRenderedContent($output);
	}
	function getBetweenTemplate() { return $this->_betweenTemplate; }
	function setBetweenTemplate($between_template) { $this->_betweenTemplate = $between_template; }
}
class RadioControl extends MultipleChoiceControl {
	var $_displayType = 'radio';
	var $_betweenTemplate = '<br />';
}
class CheckboxControl extends MultipleChoiceControl {
	var $_displayType = 'checkbox';
	var $_betweenTemplate = '<br />';
}

class SelectControl extends HtmlDataControl {
	var $m_selected = array();
	var $m_keyField = 'id';
	var $m_textField = 'name';
	
	function SelectControl($init=array()) {
		HtmlDataControl::HtmlDataControl($init);
		$this->addPassThru('multiple');
		$this->addPassThru('size');
		$this->addPassThru('onchange');
	}
	
	function prepareHtmlTagFormat() {
		$this->setWrapOutput('<select%s>%s</select>');
	}
	
	function prepareHtmlTagAttributes() {
		if (!empty($this->m_multiple)) {
			$this->setName($this->getName() . '[]');
		}
	}
	
	function prepareHtmlTagContent() {
		$selected_values = $this->getSelected();
		
		if (strlen($this->getDataSource()) > 0) {
			$this->bindData();
		}
		
		$output = '';
		if (strlen($this->m_defaultText) > 0) {
			$output .= '<option value="' . htmlentities($this->m_defaultKey) . '"';
			if (in_array($this->m_defaultKey, $selected_values)) {
				$output .= ' selected="true"';
			}
			$output .= '>' . $this->m_defaultText . '</option>';
		}
		
		$data = $this->getData();
	
		$key_field = $this->m_keyField;
		$text_field = $this->m_textField;

		while ($row = $data->getNext()) {
			$key = $row->$key_field;
			$output .= '<option value="'.$key.'"';
			if (in_array($key, $selected_values)) {
				$output .= ' selected="true"';
			}
			$output .= '>' . $row->$text_field . '</option>';
		}
		
		$this->setRenderedContent($output);
	}
	
	function setValue($value) {
		$this->m_selected = array($value);
	}
	
	function setValues($values_array) {
		$this->m_selected = $values_array;
	}
	
	function getSelected() {
		$selected_values = array();
		if ($struct = $this->getStruct()) {
			if ($var_struct = Page::getStruct($struct)) {
				$name = $this->getStructKey();

				if (property_exists($var_struct, $name)) {
					if (is_array($var_struct->$name)) {
						$selected_values = array_merge($selected_values, $var_struct->$name);
					} else {
						$selected_values[] = $var_struct->$name;
					}
				}
			}
		} else {
			if (!empty($this->m_selected)) {
				if (!is_array($this->m_selected)) $this->m_selected = array($this->m_selected); // Make sure this is an array
				$selected_values = $this->m_selected;
			} else {
				$selected_values[] = Page::get($this->getId());
			}
		}

		return $selected_values;
	}
}

?>