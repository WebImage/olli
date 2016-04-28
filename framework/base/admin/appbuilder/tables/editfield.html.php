<?php

/**
 * 01/27/2010	(Robert Jones) Modified file to take advantage of the fact that CWI_XML_Compile::compile() now throws errors
 */
 
FrameworkManager::loadLibrary('formbuilder');
FrameworkManager::loadLibrary('tablebuilder');

FrameworkManager::loadLogic('pvttable');

$table = Page::get('table');
$field = Page::get('f');

$field_struct = PvtTableLogic::getTableFieldByTableField($table, $field);
$table_struct = PvtTableLogic::getTableByName($table);

// $field_struct->data_field_class

/**
 * Config
 */

$configuration_settings = array();

FrameworkManager::loadLibrary('xml.compile');

if (!empty($field_struct->config)) {
	$config = CWI_XML_Compile::compile($field_struct->config);
	if ($vars = $config->getPath('/config/var')) {
		foreach($vars as $var) {
			$var_name = $var->getData('name');
			$var_value = html_entity_decode($var->getData('value'));
			$configuration_settings[$var_name] = $var_value;
		}
	}
	/*
	config/var/name[value]
	*/
}

/*
$configuration_settings = array(
	'input_type' => 'sf',
	'display_format' => 'mm/dd/yyyy'
	);
*/

$element_class = $field_struct->element_class;
$data_field_class = $field_struct->data_field_class;

$config_container = new FormElementContainer();
$config_container->setOption('labelPosition', LABEL_POS_TABLEROW);
if (class_exists($element_class)) {
	$config = new $element_class();
	if ($config_options = $config->getConfigOptions()) {
		foreach($config_options as $field_name=>$field_element) {
			$field_element->setName($field_name);
			$field_element->setFormNameFormat('options[%s]');
			if (isset($configuration_settings[$field_name])) { $field_element->setValue($configuration_settings[$field_name]); }
			$field_element->setLabel($field_element->getLabel() . ':');
			$field_element->setLabelClass('field');
			$field_element->setElementClass('value');
			$config_container->addElement($field_element);
		}
	}
}

if (class_exists($data_field_class)) {
	$data_field = new $data_field_class();

	if ($data_field->hasOptionChoices()) {
		$content_choices = &Page::getControlById('content_choices');
		$content_choices->visible(true);
	}
	
	if ($data_field->hasOptionDefault()) {
		$content_default = &Page::getControlById('content_default');
		$content_default->visible(true);
	}
	
	if ($data_field->hasOptionRequired()) {
		$content_required = &Page::getControlById('content_required');
		$content_required->visible(true);
	}
} else {
	ErrorManager::addError('Could not find object class ' . $data_field_class);
}

if (Page::isPostBack()) {
	if ($config_container->validate()) {
		$config_fields = $config_container->getInputElements();
		$config_xml = '<config>';
		$config_xml_vars = '';
		foreach($config_fields as $config_field) {
			$config_field_name = htmlentities( $config_field->getName() );
			$config_field_value = htmlentities( $config_field->getPostedValue() );
			if (strlen($config_field_value) > 0) {
				$config_xml_vars .= '<var><name>' . $config_field_name . '</name><value>' . $config_field_value . '</value></var>';
			}

		}
		$config_xml .= $config_xml_vars;
		$config_xml .= '</config>';
		
		if (empty($config_xml_vars)) $config_xml = '';
		
		$posted_field_struct = Page::getStruct('pvttablefield');
		$field_struct->choice_type = $posted_field_struct->choice_type;
		$field_struct->choices = $posted_field_struct->choices;
		$field_struct->label = $posted_field_struct->label;
		$field_struct->required = $posted_field_struct->required;
		$field_struct->default_value = $posted_field_struct->default_value;
		$field_struct->config = $config_xml;
		
		if (!ErrorManager::anyDisplayErrors()) {
			$field_struct = PvtTableLogic::saveTableField($field_struct);
		}
		
		Page::redirect('fields.html?aid=' . $table_struct->app_id . '&table=' . $table);

	} else {
		echo '<p>Config Does Not Validate</p>';
	}
}

$literal_config = &Page::getControlById('literal_config');
$literal_config->setText($config_container->render());

Page::setStruct('pvttablefield', $field_struct);

?>