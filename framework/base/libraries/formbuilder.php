<?php

define('LABEL_POS_LEFT', 'left'); // Container or Input
define('LABEL_POS_TOP', 'top'); // Container or Input
define('LABEL_POS_BOTTOM', 'bottom'); // Container or Input
define('LABEL_POS_TABLE', 'table'); // Container or Input
define('LABEL_POS_TABLEROW', 'tablerow'); // Input

FrameworkManager::loadControl('input');
FrameworkManager::loadControl('select');

interface IHtmlElement {
	public function render();
}
interface IFormElement extends IHtmlElement {
	public function getLabel();
	public function setLabel($label);
	public function getConfigOptions();
	public function getFormOptions();
}

class LabelElement implements IFormElement{
	private $label;
	private $options;
	private $labelClass;
	
	public function __construct($label=null, $options_dictionary=null) {
		$this->setLabel($label);
		// Instantiate options as Dictionary
		$this->options = new Dictionary();
		// Merge any passed options into option set
		$this->initOptions();
		$this->setOptions($options_dictionary);
	}
	
	// Can be used by each extending object to initialize default options
	protected function initOptions() { return true; }
		
	public function renderLabel() {
		$control = new LiteralControl();
		$control->setText($this->getLabel());
		if ($this->hasLabelClass()) $control->setClass($this->getLabelClass());
		return $control->render();
	}
		
	public function render() {
		return $this->renderLabel();
	}
	public function getLabel() { return $this->label; }
	public function getLabelClass() { return $this->labelClass; }
	public function getConfigOptions() { return false; }
	public function getFormOptions() { return false; }
	
	protected function hasLabelClass() {
		$label_class = $this->getLabelClass();
		return (!empty($label_class));
	}
	
	public function getOption($name) { return $this->options->get($name); }

	public function setLabel($label) { $this->label = $label; }
	public function setLabelClass($label_class) { $this->labelClass = $label_class; }
	public function setOption($name, $value) { $this->options->set($name, $value); }
	public function setOptions($values_array) {
		$this->options->mergeDictionary($values_array);
	}	
}

class InputElement extends LabelElement {
	private $name, $value, $defaultValue;
	private $required = false;
	private $formNameFormat = '%s';
	private $errors = array();
	private $elementClass;
	
	public function __construct($label=null, $name=null, $value=null, $options_dictionary=null) {
		parent::__construct($label, $options_dictionary);
		$this->setName($name);
		$this->setValue($value);
	}
	
	public function renderLabel() {
		$control = new LiteralControl();
		$control->setText($this->getLabel());
		$control->setFor($this->getName());
		return $control->render();
	}
	
	protected function initOptions() {
		parent::initOptions();
	}
	
	public function getElementClass() { return $this->elementClass; }
	public function setElementClass($element_class) { $this->elementClass = $element_class; }
	
	public function hasElementClass() {
		$element_class = $this->getElementClass();
		return (!empty($element_class));
	}
	
	public function renderInputControl() {}
	
	public function render() {
		$label = $this->renderLabel();
		$input = $this->renderInputControl();
		
		if (!empty($label)) {
			switch ($this->getOption('labelPosition')) {
				case LABEL_POS_BOTTOM:
					$format = '%2$s<br />%1$s';
					break;
				case LABEL_POS_TABLE:
				case LABEL_POS_TABLEROW:
					
					$label_class_html = '';
					$element_class_html = '';
					if ($this->hasLabelClass()) $label_class_html = ' class="' . $this->getLabelClass() . '"';
					if ($this->hasElementClass()) $element_class_html = ' class="' . $this->getElementClass() . '"';
					
					$format = '<tr><td' . $label_class_html . '>%s</td><td' . $element_class_html . '>%s</td></tr>';
					
					break;
				case LABEL_POS_LEFT:
					$format = '%s %s';
					break;
				case LABEL_POS_TOP:
				default:
					$format = '%s<br />%s';
					break;
			}
		} else {
			switch ($this->getOption('labelPosition')) {
				case LABEL_POS_TABLE:
				case LABEL_POS_TABLEROW:
					$format = '<tr><td colspan="2">%2$s</td></tr>';
					break;
				default:
					$format = '%2$s';
			}
		}
		return sprintf($format, $label, $input);
	}
	
	public function isRequired($require=null) {
		if (!is_null($require)) { // Setter
			$this->required = $require;
			return $require;
		} else { // Getter
			return $this->required;
		}
	}
	
	protected function validateValue() { return true; }
	
	public function validate() {
		$value = $this->getPostedValue();
		if (is_array($value)) { // Would be an array if this were a MultipleChoiceInputElement
			$value_len = count($value);
		} else {
			$value_len = strlen($value);
		}
		
		// Check if required
		if ($this->isRequired()) {
			if ($value_len == 0) {
				$this->addError($this->getLabel() . ' is required.');
			}
		}
		
		if ($value_len > 0) {
			$this->validateValue();
		}

		return (!$this->anyErrors());
	}
	
	public function getName() { return $this->name; }

	public function getPostedValue() { 
		if (Page::isPostBack()) {
			$field_name = $this->getFieldName();
			
			if ($start_pos = strpos($field_name, '[')) {
				if (preg_match_all('/\[(.+?)\]/', $field_name, $matches)) {
					$var_name = substr($field_name, 0, $start_pos);
					$var = Page::get($var_name);

					foreach($matches[1] as $sub_field) {

						if (isset($var[$sub_field])) 
							$var = $var[$sub_field];
						else
							return false;
					}
					return $var;
				}
			} else return Page::get($this->getFieldName());
		
		} else {
			return $this->getValue();
		}
	}
	
	public function getValue() { return $this->value; }
	
	public function getDefaultValue() { return $this->defaultValue; }
	
	public function getFormNameFormat() { return $this->formNameFormat; }
	
	public function getFieldName() { return sprintf($this->getFormNameFormat(), $this->getName()); }
	#public function getFieldValue() { return 
	
	#public function getValueForDB() { return $this->getValue(); }
	
	public function setName($name) { $this->name = $name; }
	public function setValue($value) { $this->value = $value; }
	public function setDefaultValue($value) { $this->defaultValue = $value; }
	public function setFormNameFormat($format_name_format) { $this->formNameFormat = $format_name_format; }
	
	public function getErrors() { return $this->errors; }
	private function anyErrors() { 
		return (count($this->errors) > 0);
	}
	protected function addError($error_msg) {
		array_push($this->errors, $error_msg);
	}
	
}

/*
Button
Image
Submit
<input type="submit" value="" />
<input type="image" src="" name=" />
<button type="submit" name="" />
<a href="#" 
*/
class ActionElement extends InputElement {
	public function renderLabel() { return false; }
	public function renderInputControl() {
		$input_control = new InputControl();
		$input_control->setType('submit');
		$input_control->setId($this->getName());
		$input_control->setValue($this->getLabel());
		return $input_control->render();
	}
	
}
class ButtonActionElement extends ActionElement {}
class ImageActionElement extends ActionElement {}
class SubmitActionElement extends ActionElement {}
class LinkActionElement extends ActionElement {}

class TextInputElement extends InputElement{
	// Options: size, minLength, maxLength, readOnly
	
	public function renderInputControl() {
		$size = $this->getOption('size');
		$max_length = $this->getOption('maxLength');
		$init_array = array();
		if (!empty($size)) $init_array['size'] = $size;
		if (!empty($max_length)) $init_array['maxlength'] = $max_length;
		
		if ($this->getOption('readOnly') == 'y' || $this->getOption('readOnly') === true || $this->getOption('readOnly') == 1 || $this->getOption('readOnly') == 'yes') {
			$control = new LiteralControl();
			$control->setText($this->getValue());
			$control->setId($this->getName());
			return $control->render();
		} else {
			$control = new InputControl($init_array);
			$control->setType('text');
			$control->setId($this->getName());
			$control->setName($this->getFieldName());
			$control->setValue($this->getPostedValue());
			if ($this->hasElementClass()) $control->setClass($this->getElementClass());
			return $control->render();
		}
	}
}

/*
class HeightInputElement extends InputElement {
	public function renderInputControl {
		switch ($this->getOption('units')) {
			case 'meters':
				break;
			case 'feet':
			default:
				$pounds = 
				break;
		}
	}
	public function getNormalizedValue() {
		switch ($this->getOption('units')) {
			case
		}
	}
}
 5' 6" lbs
*/

class HiddenElement {
	private $name, $value;
	
	public function __construct($name, $value=null) {
		$this->setName($name);
		$this->setValue($value);
	}
	
	public function getName() { return $this->name; }
	public function getValue() { return $this->value; }
	
	public function setName($name) { $this->name = $name; }
	public function setValue($value) { $this->value = $value; }
	
	public function render() {
		$control = new InputControl();
		$control->setType('hidden');
		$control->setValue($this->getValue());
		$control->setId($this->getName());
		return $control->render();
	}
}

class ReadOnlyElement extends TextInputElement {
	public function __construct($label, $value, $option_dictionary=null) {
		parent::__construct($label, null, $value, $option_dictionary);
	}
	protected function initOptions() {
		$this->setOption('readOnly', 'y');
	}
}

class NumericInputElement extends TextInputElement {
	
	protected function initOptions() {
		parent::initOptions();
		$this->setOptions(array(
			'displayAs'	=> 'i',
			'precision'	=> '',
			'treatAs'	=> 'sn',
			'size'		=> 7,
			'minValue'	=> '',
			'maxValue'	=> ''
		));
	}
	
	protected function validateValue() {
		#echo 'Validating value on ' . $this->getLabel() . '<br />';
		$value = $this->getPostedValue();
		$test_value = $value;
		if (substr($test_value, 0, 1) == '-') $test_value = substr($test_value, 1); // Allow negative
		if (preg_match('/[^0-9\.]+/', $test_value)) {
			$this->addError($this->getLabel() . ' is not a valid number.');
		} else {
			$min_value = $this->getOption('minValue');
			$max_value = $this->getOption('maxValue');
			
			if (strlen($min_value) > 0 && $value < $min_value) $this->addError($this->getLabel() .' cannot be less than ' . $min_value . '.');
			if (strlen($max_value) > 0 && $value > $max_value) $this->addError($this->getLabel() .' cannot be more than ' . $max_value . '.');
			
			// Check decimal places
			$precision = $this->getOption('precision');
			if (strlen($precision) > 0) {
				$decimal_point = '.';
				$num_dec = explode($decimal_point, $value);
				if (isset($num_dec[1])) {
					$decimal = $num_dec[1];
					if ($precision == 0) {
						$this->addError($this->getLabel() . ' should not contain decimal places.');
					} else if (strlen($decimal) > $precision) {
						$this->addError($this->getLabel() . ' should only contain ' . $precision . ' decimal places.');
					}
				}
			}
		}
	}
	
	public function getConfigOptions() {
		
		$display_as = new SelectInputElement('Display As');
		#$display_as->setOptions(array('i'=>'Integer','d'=>'Decimal'));
		$display_as->addChoice('i', 'Integer');
		$display_as->addChoice('d', 'Decimal');
		$display_as->setDefaultValue('i');
		
		$treat_as = new SelectInputElement('Treat As');
		$treat_as->setOptions(array(
			'sn' => 'Simple Number',
			'pct' => 'Percent',
			'cur' => 'Currency'
		));
		$treat_as->setDefaultValue('sn');
		
		return array(
			'displayAs' => $display_as,
			'decimalPlaces' => new NumericInputElement('Decimal Places'),
			'treatAs' => $treat_as,
			'minValue' => new NumericInputElement('Min. Value'),
			'maxValue' => new NumericInputElement('Max. Value')
		);
	}
}

class DateInputElement extends TextInputElement{
	public function getConfigOptions() {
		$field_type = new SelectInputElement('Input Type', 'input_type');
		$field_type->setChoices(array('sf'=>'Single Field', 'mf'=>'Multiple Fields'));
		$field_type->setDefaultValue('sf');
		
		return array(
			'input_type' => $field_type,
			'display_format' => new TextInputElement('Display Format')
		);
	}
}

class TimeInputElement extends TextInputElement {}

class DateTimeInputElement extends TextInputElement {}

class PasswordInputElement extends TextInputElement{
	public function renderInputControl() {
		$control = new InputControl();
		$control->setType('password');
		$control->setId($this->getName());
		$control->setName($this->getFieldName());
		$control->setValue($this->getPostedValue());
		#if ($this->hasElementClass()) $control->setClass($this->getElementClass());
		return $control->render();
	}
}
class TextAreaInputElement extends TextInputElement{
	private $length, $maxLength;

	protected function initOptions() {
		parent::initOptions();
		$this->setOption('labelPosition', LABEL_POS_TOP);
	}
	public function renderInputControl() {
		$control = new InputControl();
		$control->setType('textarea');
		$control->setId($this->getName());
		$control->setName($this->getFieldName());
		$control->setValue($this->getPostedValue());
		#if ($this->hasElementClass()) $control->setClass($this->getElementClass());
		return $control->render();
	}
}

class MultipleChoiceOption {
	public $id, $name;
	function __construct($key, $text) {
		$this->id = $key;
		$this->name = $text;
	}
}

class MultipleChoiceOptionCollection extends Collection {
	public function add($multiple_choice_option) {
		if (is_a($multiple_choice_option, 'MultipleChoiceOption')) {
			parent::add($multiple_choice_option);
		}
	}
	public function addChoice($key, $text) {
		$choice = new MultipleChoiceOption($key, $text);
		$this->add($choice);
	}
}

class MultipleChoiceInputElement extends InputElement {
	#private $choices = array();
	private $choices;
	
	public function __construct($label=null, $name=null, $value=null, $options_dictionary=null, $choices=null) {
		parent::__construct($label, $name, $value, $options_dictionary);
		$this->choices = new MultipleChoiceOptionCollection();
		#if (!is_null($choices) && is_array($choices)) $this->setChoices($choices);
	}
	
	public function getChoices() {
		return $this->choices;
	}
	public function setChoices($multiple_choice_option_collection) {
		if (is_array($multiple_choice_option_collection)) { // Should be MultipleChoiceOptionCollection, convert
			$choices = new MultipleChoiceOptionCollection();
			foreach($multiple_choice_option_collection as $key=>$text) {
				$choices->addChoice($key, $text);
			}
			$multiple_choice_option_collection = $choices;
		}
		$this->choices = $multiple_choice_option_collection;
	}
	public function addChoice($key, $text=null) {
		if (is_null($text)) $text = $key;
		$this->choices->addChoice($key, $text);
	}
	public function getFormOptions() {
		$field_type = new SelectInputElement('Input Type', 'input_type');
		$field_type->setChoices(array('c'=>'Checkbox', 'r'=>'Radio', 's'=>'Dropdown'));
		$field_type->isRequired(true);
		$field_type->setDefaultValue('s');
		
		return array('input_type' => $field_type);
	}
	public function renderInputControl() {
		$temp = new SelectInputElement();
		$temp->setName($this->getName());
		$temp->setChoices($this->getChoices());
		$temp->setValue($this->getValue());
		#if ($this->hasElementClass()) $control->setClass($this->getElementClass());
		return $temp->render();
	}
}
class CheckboxInputElement extends MultipleChoiceInputElement {
	public function renderInputControl() {
		$control = new CheckboxControl();
		$control->setId($this->getName());
		$control->setName($this->getFieldName());
		$control->setData($this->getChoices());
		$control->setValue($this->getPostedValue());
		#if ($this->hasElementClass()) $control->setClass($this->getElementClass());
		return $control->render();
	}
}
class RadioInputElement extends MultipleChoiceInputElement {
	public function renderInputControl() {
		$control = new RadioControl();
		$control->setId($this->getName());
		$control->setName($this->getFieldName());
		$control->setData($this->getChoices());
		$control->setValue($this->getPostedValue());
		#if ($this->hasElementClass()) $control->setClass($this->getElementClass());
		return $control->render();
	}
}
class SelectInputElement extends MultipleChoiceInputElement {
	public function renderInputControl() {
		$control = new MultipleChoiceControl();
		$control->setId($this->getName());
		$control->setName($this->getFieldName());
		$control->setDisplayType('select');
		$control->setData($this->getChoices());
		$control->setValue($this->getPostedValue());
		#if ($this->hasElementClass()) $control->setClass($this->getElementClass());
		return $control->render();
	}
}

class TrueFalseInputElement extends MultipleChoiceInputElement {
	public function renderInputControl() {
		$control = new SelectInputElement();
		$control->addChoice(1, 'True');
		$control->addChoice(0, 'False');
		#if ($this->hasElementClass()) $control->setClass($this->getElementClass());
		return $control->render();
	}
}

function t($phrase) {
	$language = 'es';
	
	$words = array();
	$words['en'] = array(
		'Country' => 'Country',
		'Phone Number' => 'Phone Number',
		'Extension' => 'Ext.'
		);
	/*$words['es'] = array(
		'Country' => 'Pais',
		'Phone Number' => 'Numero de Telephone',
		'Extension' => 'x'
		);*/
	if (isset($words[$language][$phrase])) return $words[$language][$phrase];
	else return $phrase;

}


class PhoneInputElement extends TextInputElement{

	public function renderInputControl() {
		#return parent::renderInputControl();
#		$country = new InputControl(array('size'=>3, 'maxlength'=>3);
#		$country->setType('text');
#		$country->setValue($this->getValue());
#		$country->setId($this->getName());
#		return $control->render();
		$container = new FormElementContainer();
		$container->setOption('labelPosition', LABEL_POS_BOTTOM);
		$container->setOption('layout', 'horizontal');
		
		$container->addElement( new TextInputElement( t('Country'),		$this->getName() . '_country', null, array('size'=>3,'maxLength'=>3)) );
		$container->addElement( new TextInputElement( t('Phone Number'),	$this->getName() . '_main', null, array('size'=>12, 'maxLength'=>12)) );
		$container->addElement( new TextInputElement( t('Extension'),		$this->getName() . '_ext', null, array('size'=>5, 'maxLength'=>5)) );
		
		return $container->render();
	}
	
	public function getConfigOptions() {
		
		$format = new SelectInputElement('Display Format');
		$format->setOptions(array(
			'single' => 'Single Field',
			'separate' => 'Separate Fields'
		));
		$format->setDefaultValue('single');
		
		return array(
			'inputFormat' => $format
		);
	}
}
/*
	
*/
class RatingInputElement extends InputElement {
	function renderInputControl() {
		// Path: ConfigurationManager::get('DIR_WS_GASSETS_IMG') . 'formbuilder/elements/rating/star1.gif'
		$select = '<select><option>5 Stars</option><option>4 Stars</option><option>3 Stars</option><option>2 Stars</option><option>1 Star</option></select>';
		$render = '<script>document.write("* * * * *' . $select . '");</script>';
		$render .= '<noscript>' . $select . '</noscript>';
		return $render;
	}
}

class FormElementContainer extends LabelElement {
	private $label;
	private $elements = array();
	private $mode = 'standard'; // {Standard,Configure}
	private $options;
	private $errors = array();
	private $formNameFormat; // Allows form names to be modified by container
	
	public function getInputElements() {
		$elements = $this->getElements();
		$fields = array();
		foreach($elements as &$element) {
			if (is_a($element, 'InputElement')) {
				array_push($fields, $element);
			}
		}
		return $fields;
	}
	
	public function validate() { 

		$elements = $this->getElements();
		
		foreach ($elements as $element) {
			if (is_a($element, 'InputElement') || is_a($element, 'FormElementContainer')) {
				
				if (!$element->validate()) {
					$this->addErrors($element->getErrors());
				}
			}
		}
		return (!$this->anyErrors());
	}
	
	protected function wrapOutput($output) {
		if ($this->getOption('labelPosition') == LABEL_POS_TABLE) {
			
			$table_cell_spacing = $this->getOption('tableCellSpacing');
			if (empty($table_cell_spacing)) $table_cell_spacing = 0;
			
			$table_cell_padding = $this->getOption('tableCellPadding');
			if (empty($table_cell_padding)) $table_cell_padding = 0;
			
			$table_border = $this->getOption('tableBorder');
			if (empty($table_border)) $table_border = 0;
			
			return sprintf('<table cellspacing="' . $table_cell_spacing . '" cellpadding="' . $table_cell_padding . '" border="' . $table_border . '" class="fieldtable">%s</table>', $output);
		} else {
			switch ($this->getOption('layout')) {
				case 'horizontal':
					return $output . '<br class="clear" />';
					break;
				case 'vertical':
				default:
					return $output;
			}
		}
	}
	protected function wrapField($element) { 
		if (is_a($element, 'InputElement') && $this->getOption('labelPosition') != LABEL_POS_TABLE && $this->getOption('labelPosition') != LABEL_POS_TABLEROW) {
			switch ($this->getOption('layout')) {
				case 'horizontal':
					return sprintf('<div class="field">%s</div> ', $element->render());
				case 'vertifical':
				default:
					return sprintf('<div class="field">%s</div><br class="clear" />', $element->render());
					break;
			}
		} else return $element->render();
			
	}
	
	public function render() {
		$elements = $this->getElements();
		$output = '';
		foreach($elements as $element) {
			if (!is_a($element, 'HiddenElement')) {
				$container_label_position = $this->getOption('labelPosition');
				$element_label_position = $element->getOption('labelPosition');
				
				// Set element label position if the container element is set, but not a child element
				if (empty($element_label_position) && !empty($container_label_position)) $element->setOption('labelPosition', $container_label_position);
				$output .= $this->wrapField($element);
			} else {
				$output .= $element->render();
			}
		}
		$output = $this->wrapOutput($output);
		
		return $output;
	}
	
	public function addElement($element) {
		if (is_a($element, 'FormPage') && !is_a($this, 'FormPages')) die("FormPage can only be added via FormPages->addPage()");
		array_push($this->elements, $element);
	}
	
	private function addErrors($errors_array) {
		$this->errors = array_merge($this->errors, $errors_array);
	}
	
	private function anyErrors() { 
		return (count($this->errors) > 0);
	}
	
	public function getElements() { return $this->elements; }
	public function getFormNameFormat() { return $this->formNameFormat; }
	public function getErrors() { return $this->errors; }
	
	public function setFormNameFormat($format_name_format) { $this->formNameFormat = $form_name_format; }
	
}
class FormSection extends FormElementContainer {
	protected function wrapOutput($output) {
		$output = parent::wrapOutput($output);
		$format = '<fieldset><legend>'.$this->getLabel() . '</legend>%s</fieldset>';
		return sprintf($format, $output);
	}
}

class FormPages extends FormElementContainer{
	// Alias for addElement
	public function addPage($form_page) {
		$this->addElement($form_page);
	}
}

class FormPage extends FormElementContainer {}

class FormBuilder extends FormElementContainer {
	protected function wrapOutput($output) {
		$output = parent::wrapOutput($output);
		$format = '<form method="post">%s</form>';
		return sprintf($format, $output);
	}
}

?>