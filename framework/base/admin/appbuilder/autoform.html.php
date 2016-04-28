<?php

FrameworkManager::loadLibrary('formbuilder');
FrameworkManager::loadLogic('pvttable');
FrameworkManager::loadLogic('pvtform');

$form_builder = new FormBuilder();

$email = Page::get('email', 'luciajortiz@yahoo.com');
$dao = new DataAccessObject();
$rows = $dao->selectQuery("SELECT * FROM pvt_x_contacts WHERE email = '" . $dao->safeString($email) . "'");
if ($row = $rows->getAt(0)) {
	$contact_id = $row->id;
	
	$relationships = PvtTableLogic::getTableRelationshipsByTable('pvt_x_contacts', 'pvt_x_donor_profiles');
	
	if ($relationship = $relationships->getAt(0)) {
#		$sql_select = "
#			SELECT *
#			FROM 
#		echo '<pre>';
#		print_r($relationship);
#		echo '</pre>';
		#PvtTableLogic::getTableFieldsByTable
		
	}
	
	
	$forms = PvtFormLogic::getFormsByTable('pvt_x_donor_profiles');
	while ($form = $forms->getNext()) {
		echo '<a href="autoform.html?email='.$email.'&formid=' . $form->id . '">' . $form->name . '</a><br />';
	}
	$form_builder->addElement( new HiddenElement('email', $email) );
	
	if ($form_id = Page::get('formid')) {
		$form = PvtFormLogic::getFormById($form_id);
		$form_fields = PvtFormLogic::getFormFieldsByFormId($form_id);
		
		$dao_instance = new DataAccessObject();
		$query = $dao_instance->selectQuery("SELECT * FROM " . $form->table . " WHERE pvt_x_contacts_id = '" . $contact_id . "'");
		if ($data_instance = $query->getAt(0)) {
	
			echo '<h1>' . $form->name . '</h1>';
			echo '<p>You can save this form at any time and continue later where you left off.</p>';
			while ($form_field = $form_fields->getNext()) {
	/*
			    [field_name] => first_period_age
			    [form_id] => 5
			    [label] => 
			    [sortorder] => 1
			    [table_field_choice_type] => N
			    [table_field_choices] => 
			    [table_field_label] => First Period Age
			    [field_type_element_class] => TextInputElement
	*/
				$element_class = $form_field->field_type_element_class;
				$field_name = $form_field->field_name;
				if (!empty($form_field->label)) $label = $form_field->label; 
				else $label = $form_field->table_field_label;
				
				$value = '';
				
				$element = new $element_class($label, $field_name);
				$element->setValue($data_instance->$field_name);
				
				if (is_a($element, 'MultipleChoiceInputElement')) {
					$table_choices = explode("\n", $form_field->table_field_choices);
					$choices = new MultipleChoiceOptionCollection();
					$choices->addChoice('', '-- Select --');
					foreach($table_choices as $table_choice) {
						$text_choice = trim($table_choice);
						$choices->addChoice($text_choice, $text_choice);
					}
					$element->setChoices($choices);
				} else if (is_a($element, 'TextInputElement')) {
					$element_size = $element->getOption('size');
					if (empty($element_size)) $element->setOption('size', 40);
				}
				#if (isset($data_instance->$field_name)) {
				#	$value = $data_instance->$field_name;
				#}
				$form_builder->addElement($element);
	#			echo '<pre>';
	#			print_r($form_fields);
	#			echo '</pre>';
			}
			
			
			$form_builder->addElement( new SubmitActionElement('Save Answers') );
			
			if (Page::isPostBack()) {
				$form_fields = $form_builder->getInputElements();
				foreach($form_fields as $field) {
					$field_name = $field->getFieldName();
					if (property_exists($data_instance, $field_name)) {
						$data_instance->$field_name = $field->getPostedValue();
					}
				}
	
				if ($form_builder->validate()) {
					$data_instance_vars = get_object_vars($data_instance);
		
					$update_vars = array();
					foreach($data_instance_vars as $var=>$value) {
						if (!in_array($var, array('id', 'pvt_x_contacts_id'))) 
							array_push($update_vars, "`" . $var . "` = '" . $dao->safeString($value). "'");
					}
					
					$sql_update = "UPDATE pvt_x_donor_profiles SET " . implode(', ', $update_vars) . " WHERE id = '" . $data_instance->id . "' AND pvt_x_contacts_id = '" . $data_instance->pvt_x_contacts_id . "'";
	
					$dao->commandQuery($sql_update);
				} else {
					$errors = $form_builder->getErrors();
					foreach($errors as $error) {
						ErrorManager::addError($error);
					}
				}
			}
			echo $form_builder->render();
		} else {
			ErrorManager::addError('Unable to locate a profile.  Please contact us right away so that we can get this fixed for you.');
		}
	}
		
} else {
	die("PROFILE DOES NOT EXIST");
}


?>