<?php

/**
 * Extends DataWebControl (Control -> WebControl -> DataWebControl -> EditableControl).
 * Generally should be used with PageControls to provide dynamic controls - which in turn are associated with EditableRegions
 */
/**
 * 01/27/2010	(Robert Jones) Modified class to take advantage of the fact that CWI_XML_Compile::compile() now throws errors
 * 02/11/2010	(Robert Jones) Added displayAdminControls() to disable admin controls
 */
class EditableControl extends CWI_CONTROLS_AbstractPageControl {
	/**
	 * Configuration variables, used by PageControls to automatically construct/initialize object
	 */ 
	var $configChanged = false;
	/**
	 * @var ControlManager
	 */
	protected $controlManager;
	protected $pageControl;

	public function __construct($init=array()) {
		parent::__construct($init);

		$this->controlManager = new ControlManager();
	}

	protected function init()
	{
		parent::init();

		$this->setInitParam('formatTitleTag', 'h1');
		$this->setInitParam('pageControl', '');
		$this->setInitParam('displayMessage', ''); // Message to be displayed with output (used for admin only, will not display in default)

		/**
		 * Configuration variables, used by PageControls to display control/window
		 */
		$this->setInitParam('editMode', 'Default'); // Default | Admin
		$this->setInitParam('windowMode', 'Internal'); // Internal | Standalone | Full | Admin
		$this->setInitParam('hiddenFields', array());
		$this->setInitParam('displayAdminControls', true);

		/**
		 * Config params to pass to hidden form fields (set in PageControlLogic)
		 */
		$this->setInitParam('pageControlId', '');
		$this->setInitParam('pageId', '');
		$this->setInitParam('controlId', '');
		$this->setInitParam('placeholder', '');
		$this->setInitParam('sortorder', '');
	}

	public function getEditMode() {
		$edit_mode = $this->getRawEditMode();
		if (empty($edit_mode)) {
			$edit_mode = EDITABLE_EDITMODE_DEFAULT;
		}
		return $edit_mode;
	}

	/**
	 *	Calls a customer function ($this->$screen_function) that corresponds to the edit mode
	 *	then calls the template file to display rendered data
	 */
	public function prepareContent() {
		$this->loadPageControl();
		
		$screen_function = 'screen'.$this->getEditMode();

		$template = strtolower($this->getEditMode());
		
		$template_file = $template . '.html';
		$this->setTemplateFile($template_file);

		// Template
		$full_template_path = PathManager::translate($this->getTemplatePath() . $this->getTemplateFile());

		$control_contents = file_get_contents($full_template_path);

		$this->controlManager->loadControlsFromText($control_contents);
		$this->controlManager->initialize();

		// Call the corresponding function to the mod ewe are in
		if (method_exists($this, $screen_function)) {
			$this->$screen_function();
		}

		$processor_path = $this->getTemplatePath() . $this->getTemplateFile() . '.php';

		if ($full_processor_path = PathManager::translate($processor_path)) {
			include($full_processor_path);
		}

		$this->setRenderedContent($this->controlManager->render());
		
		$this->alterWrapOutput();
	}

	public function loadPageControl() {

		FrameworkManager::loadLogic('pagecontrol');
		$page_control_id = $this->getPageControlId();

		if (empty($page_control_id)) { // New control
			$this->pageControl            = new PageControlStruct();
			$this->pageControl->sortorder = PageControlLogic::getNextSortOrder(Page::get('pageid'), Page::get('placeholder'));
			//$this->pageControl->config		= 'contentId=' . $content->id;
			$this->pageControl->page_id     = Page::get('pageid');
			$this->pageControl->placeholder = Page::get('placeholder');
			$this->pageControl->control_id  = Page::get('controltype');
			//$this->pageControl = PageControlLogic::save($page_control);
		} else {
			$this->pageControl = PageControlLogic::getPageControlById($page_control_id);
		}

		$this->setConfig(ConfigDictionary::createFromString($this->pageControl->config));
	}
	
	public function alterWrapOutput() {
		$this->addHidden('pagecontrol', $this->getPageControlId());
		$this->addHidden('pageid', $this->getPageId());
		$this->addHidden('placeholder', $this->getPlaceholder());
		$this->addHidden('controltype', $this->getControlId());
		$this->addHidden('editmode', $this->getEditMode());
		$this->addHidden('windowmode', $this->getWindowMode());

		if (Page::get('controlid')) {
			$this->addHidden('controlid', Page::get('controlid'));
		}

		if ($this->displayAdminControls() && Page::isAdminRequest() && Roles::isUserInRole('AdmBase')) {

			$form_id = $this->getOuterId() . 'form';
			$options_view_id = 'controloptionsview_' . $this->getOuterId();
			$output = '';

			$output .= '<div class="editablecontrol" id="' . $this->getOuterId() . '">';
			//$output .= '<div class="editablecontrolbar"><!--Content Section -->';

			if ($this->getWindowMode() == EDITABLE_WINDOWMODE_INLINE) {
				$output .= '<div class="editablecontrolbar"><!--Content Section -->';

					$output .= '<nobr>';
					if ($this->getEditMode() == 'Default') {
						//Inline editing = $output .= '<a href="#" onclick="'.$this->getOuterId().'.changeEditMode(\'Admin\');return false;"><img src="' . ConfigurationManager::get('DIR_WS_ADMIN_ASSETS_IMG') . 'b_edit.gif" width="47" height="16" border="0" alt="Edit" /></a>';
						$output .= '<a href="' . ConfigurationManager::get('DIR_WS_ADMIN') .'pagecontrols/edit.html?pagecontrolid=' . $this->getPageControlId() . '" class="button"><span>Edit Content</span></a>';
						$output .= '<a href="#" onclick="' . $this->getOuterId().'.removePageControl();return false;"><img src="' . ConfigurationManager::get('DIR_WS_ADMIN_ASSETS_IMG') . 'icons/i_delete.gif" width="16" height="16" border="0" alt="Delete" /></a>';
#						$output .= '<div style="background-color:#000;width:20px;height:20px;" class="handle">x</div>';
						#drop down$output .= '<a _href="' . ConfigurationManager::get('DIR_WS_ADMIN') .'pagecontrols/edit.html?pagecontrolid=' . $this->getPageControlId() . '" class="tab" onclick="$(\'#' . $options_view_id . '\').toggle(\'fast\');"><span><img src="' . ConfigurationManager::get('DIR_WS_ADMIN_ASSETS_IMG') . 'icons/i_pencil.gif" width="15" height="14" border="0" align="absmiddle" /> Actions</span></a>';
					} else {
						#$output .= '<a href="#" onclick="'.$this->getOuterId().'.changeEditMode(\'Default\');return false;"><img src="' . ConfigurationManager::get('DIR_WS_ADMIN_ASSETS_IMG') . 'b_cancel.gif" width="55" height="16" border="0" alt="Cancel" /></a>';
						#$output .= '<img src="' . ConfigurationManager::get('DIR_WS_ADMIN_ASSETS_IMG') . 'divider.gif" width="1" height="16" border="0" style="margin:0 5px 0 12px;" />';
					}

					#$output .= '<a href="#" id="' . $this->getOuterId() . '_linkmoveup"  onclick="' . $this->getOuterId() . '.moveUp();return false"><img src="' . ConfigurationManager::get('DIR_WS_ADMIN_ASSETS_IMG') . 'icons/i_pageup.gif" width="16" height="16" border="0" alt="Move Up" /></a>';
					#$output .= '<img src="' . ConfigurationManager::get('DIR_WS_ADMIN_ASSETS_IMG') . 'divider.gif" width="1" height="16" border="0" style="margin:0 5px;" />';
					#$output .= '<a href="#" id="' . $this->getOuterId() . '_linkmoveup"  onclick="' . $this->getOuterId() . '.moveDown();return false"><img src="' . ConfigurationManager::get('DIR_WS_ADMIN_ASSETS_IMG') . 'icons/i_pagedown.gif" width="16" height="16" border="0" alt="Move Down" /></a>';
					
					if ($this->getEditMode() == 'Default') {
						// $output .= '<a href="#" onclick="editControl(\''. $this->getOuterId() .'\', \'' . $this->getPageControlId() . '\', \'Admin\');return false;">Edit</a>';
						// $output .= ' | <a href="#" onclick="window.open(\''.ConfigurationManager::get('DIR_WS_ADMIN') . 'getcontrolmode.html?pagecontrol=' . $this->getPageControlId() . '&editmode=Admin&windowmode=Full&htmlouterid=' . $this->getOuterId() . '&xcontrolid=' . $this->getOuterId() . '\', \'editControl\', \'status=0,toolbar=0,menubar=0,resizable=1,width=800,height=480,location=0,titlebar=0,scrollbars=1\');return false;"><img src="' . ConfigurationManager::get('DIR_WS_ADMIN_ASSETS_IMG') . 'icons/i_openwindow.gif" width="16" height="16" border="0" alt="Edit in Window" /></a>';
						#$output .= '<img src="' . ConfigurationManager::get('DIR_WS_ADMIN_ASSETS_IMG') . 'divider.gif" width="1" height="16" border="0" style="margin:0 5px;" />';
						// $output .= '<a href="#" onclick="'.$this->getOuterId().'.openEditWindow();return false;"><img src="' . ConfigurationManager::get('DIR_WS_ADMIN_ASSETS_IMG') . 'icons/i_openwindow.gif" width="16" height="16" border="0" alt="Edit in Window" /></a>';
						// $output .= '<a href="#" onclick="'.$this->getOuterId().'.copyControl();return false;"><img src="' . ConfigurationManager::get('DIR_WS_ADMIN_ASSETS_IMG') . 'icons/i_openwindow.gif" width="16" height="16" border="0" alt="Copy Control" /></a>';
						// $output .= '<img src="' . ConfigurationManager::get('DIR_WS_ADMIN_ASSETS_IMG') . 'divider.gif" width="1" height="16" border="0" style="margin:0 5px;" />';
						#$output .= '<a href="#" onclick="' . $this->getOuterId().'.removePageControl();return false;"><img src="' . ConfigurationManager::get('DIR_WS_ADMIN_ASSETS_IMG') . 'icons/i_delete.gif" width="16" height="16" border="0" alt="Delete" /></a>';
					} else {
						#$output .= '<img src="' . ConfigurationManager::get('DIR_WS_ADMIN_ASSETS_IMG') . 'divider.gif" width="1" height="16" border="0" style="margin:0 5px;" />';
						#$output .= '<a href="#" onclick="' . $this->getOuterId() . '.changeEditMode(\'Default\');return false;"><img src="' . ConfigurationManager::get('DIR_WS_ADMIN_ASSETS_IMG') . 'icons/i_pagedeny.gif" width="16" height="16" border="0" alt="Cancel" /></a>';
					}
					$output .= '</nobr>';
					// $output .= '<img src="' . ConfigurationManager::get('DIR_WS_ADMIN_ASSETS_IMG') . 'divider.gif" width="1" height="16" border="0" style="margin:0 5px;" /> <label title="Control Type: ' . $this->getControlId() . '; Edit Mode: ' . $this->getEditMode(). 'Window Mode: ' . $this->getWindowMode() . '">?</label>';
					/* DROP DOWN MENU
					$output .= '<div class="editablecontroloptions" id="' . $options_view_id . '">
					<ul>
					<li><a href="' . ConfigurationManager::get('DIR_WS_ADMIN') .'pagecontrols/edit.html?pagecontrolid=' . $this->getPageControlId() . '"><img src="' . ConfigurationManager::get('DIR_WS_ADMIN_ASSETS_IMG') . 'icons/i_pencil.gif" width="15" height="14" border="0" align="absmiddle" /> Edit</a></li>
					<li class="hr"><img src="' . ConfigurationManager::get('DIR_WS_ADMIN_ASSETS_IMG') . 'controlbar/hr.gif" /></li>
					<li><a href="#" id="' . $this->getOuterId() . '_linkmoveup"  onclick="' . $this->getOuterId() . '.moveUp();return false"><img src="' . ConfigurationManager::get('DIR_WS_ADMIN_ASSETS_IMG') . 'icons/i_pageup.gif" width="16" height="16" border="0" alt="Move Up" /> Move Up</a></li>
					<li><a href="#" id="' . $this->getOuterId() . '_linkmoveup"  onclick="' . $this->getOuterId() . '.moveDown();return false"><img src="' . ConfigurationManager::get('DIR_WS_ADMIN_ASSETS_IMG') . 'icons/i_pagedown.gif" width="16" height="16" border="0" alt="Move Down" /> Move Down</a></li>
					<li><a href="#" onclick="if (confirm(\'Are you sure you want to delete this control?\')) ' . $this->getOuterId().'.removePageControl();return false;"><img src="' . ConfigurationManager::get('DIR_WS_ADMIN_ASSETS_IMG') . 'icons/i_delete.gif" width="16" height="16" border="0" alt="Delete" /> Delete</a></li>
					<li class="hr"><img src="' . ConfigurationManager::get('DIR_WS_ADMIN_ASSETS_IMG') . 'controlbar/hr.gif" /></li>
					<li><a href="#" onclick="$(\'#' . $options_view_id . '\').toggle(\'fast\');return false;">Close Popup</a></li>
					</ul>
					</div>';
					*/
				$output .= '</div>';
			}
			// $output .= '</div>';
			$output .= '<div class="editablebody">';
			/*
			$output .= '<form id="' . $form_id . '" method="post" action="http://www.cwimage.com/cms/admin/getcontrolmode.html"';
			if ($this->getWindowMode() == 'Internal') {
				#$output .= ' onSubmit="saveAndUpdateControlForm(\'' . $form_id . '\', \'' . $this->getOuterId() . '\');return false;"';
				$output .= ' onSubmit="'.$this->getOuterId().'.submitForm();return false;"';
			}
			$output .= '>';
			$output .= $this->getHiddenData().
			*/
			$output .= $this->getWrapOutput();

			//$output .='</form>';*/
			$output .= '</div></div>';
			$this->setWrapOutput($output);
			
			if ($this->getWindowMode() == 'Full') {
				$output = '<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Thttp://www.cwimage.com/cms/admin/getcontrolmode.html?pagecontrol=60&editmode=Admin&windowmode=Full&htmlouterid=ph_one_of_three_60ransitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"><html><head><title>Edit Content</title>
				<script type="text/javascript" src="' . ConfigurationManager::get('DIR_WS_ADMIN_ASSETS_JS') . 'tinymce/tiny_mce.js">	</script>
				</head><body style="margin:0;color:#333;"><div style="background-color:#cacaca;color:#333;padding:5px;text-align:center;font-family:verdana;font-size:14px;border-bottom:2px solid #7fceed;"><img src="' . ConfigurationManager::get('DIR_WS_ADMIN_ASSETS_IMG') . 'icons/i_edit.gif" width="16" height="16" border="0" alt="Edit" align="absmiddle" /> <strong>Edit Content</strong></div>';
				if ($display_message = $this->getDisplayMessage()) $output .= '<div style="background-color:#fafaff;border-bottom:1px solid #e1e1fa;font-family:verdana;font-size:12px;padding:10px 5px;color:#ff0000;"><strong>Note:</strong> ' . $this->getDisplayMessage() . '</div>';
				$output .= '<div style="margin:10px;">'.$this->getWrapOutput() . '</div></body></html>';
				$this->setWrapOutput($output);
			}
		}
	}
	
	
	/*
	public function getOuterId() {
		return $this->getId() . '_container';
	}
	*/
		
	public function setDisplayMessage($message) { $this->setParam('displayMessage', $message); }
	public function getDisplayMessage() { return $this->getParam('displayMessage'); }
	
	function _getClassFileKey() {
		$class_name = strtolower(get_class($this));
		$class_name = substr($class_name, 0, strlen($class_name)-7);
		return $class_name;
	}
	
	public function getConfigFile() {
		$class_name = $this->_getClassFileKey();
		if ($class_file = PathManager::translate('~/controls/'.$class_name.'/config.xml')) {
			//$config = file_get_contents(ConfigurationManager::get('DIR_FS_FRAMEWORK_BASE') . 'controls/editablecontent/config.xml');
			$config = file_get_contents($class_file);

			FrameworkManager::loadLibrary('xml.compile');
			$config_xml = CWI_XML_Compile::compile($config);
			return $config_xml;
		} else return false;
	}
	function _futureGetPostedConfiguration() {
		$config_xml = $this->getConfigFile();
		
		$configurables = $config_xml->getPath('/config/configurables/configurable');
		foreach($configurables as $configurable) {
			$var = $configurable->getParam('var');
			$type = $configurable->getParam('type');
			$label = $configurable->getParam('label');
			$help_text = $configurable->getParam('helpText');
			echo 'TRUE<br />';
		}
	}
	function _futureGetConfiguration() {
		$output_html = 'This control does not have any configurable display settings.';
		
		if ($this->getConfigFile()) {
			$config_xml = $this->getConfigFile();
			$configurables = $config_xml->getPath('/config/configurables/configurable');
			
			if (is_array($configurables)) {
				$output_html = '<table cellspacing="0" cellpadding="0" border="0" class="detaileditview">';
			
				foreach($configurables as $configurable) {
					$var = $configurable->getParam('var');
					$type = $configurable->getParam('type');
					$label = $configurable->getParam('label');
					$help_text = $configurable->getParam('helpText');
					
					$type_lower = strtolower($type);
					
					if ($type_lower != 'auto') $output_html .= '<tr><td colspan="2"><hr /></td></tr><tr><td class="field">'.$label . '</td><td valign="top" class="value">';
					//$output_html .= '<em>'.$help_text.'</em><br />';
					$obj_var = 'm_'.$var;
					switch (strtolower($type_lower)) {
						case 'select':
							if ($data_source = $configurable->getParam('dataSource')) {
								FrameworkManager::loadLogic('content');
								$key_field = $configurable->getParam('keyField', 'id');
								$text_field = $configurable->getParam('textField', 'name');
								
								list($logic_class, $function) = explode('::', $data_source);
								$framework_logic = strtolower(substr($logic_class, 0, strlen($logic_class)-5));
								FrameworkManager::loadLogic($framework_logic);
								
								$data = eval('return ' . $data_source .';');
								$output_html .= '<select name="configurable['.$this->_getClassFileKey() .']['.$var.']">';
								while ($row = $data->getNext()) {
									$output_html .= '<option value="' . $row->$key_field . '"';
									if (isset($this->$obj_var) && ($row->$key_field == $this->$obj_var)) $output_html .= ' selected="true"';
									$output_html .= '>' . $row->$text_field . '</option>';
								}
								$output_html .= '</select>';
							} else if ($options = $configurable->getPath('option')) {
								$output_html .= '<select name="configurable['.$this->_getClassFileKey() .']['.$var.']">';
								foreach($options as $option) {
									$key = $option->getParam('key');
									$text = $option->getParam('text');
									$output_html .= '<option value="' . $key . '"';
									if (isset($this->$obj_var) && ($key == $this->$obj_var)) $output_html .= ' selected="true"';
									$output_html .= '>' . $text . '</option>';
								}
								$output_html .= '</select>';
							}
							break;
						case 'input':
							$output_html .= '<input type="text"  name="configurable['.$this->_getClassFileKey() .']['.$var.']" value="';
							if (isset($this->$obj_var)) $output_html .= $this->$obj_var;
							$output_html .= '" />';
							break;
					}
					if (!$type_lower != 'auto') $output_html .= '</td></tr>';
				}
				$output_html .= '<tr><td colspan="2"><hr /></td></tr></table>';
			}
		}
		echo $output_html;
	}

	public function setConfigValue($name, $value) {
		$this->configChanged = true;
		$this->getConfig()->set($name, $value);
	}

//	public function getConfigValues() { return $this->config; }
	public function configChanged() { return $this->configChanged; }
	
	public function getFileKey() { // used to generate path information for $this control
		$class_name = get_class($this);
		$file_key = strtolower(str_replace('control', '', $class_name));
		return $file_key;
	}
	public function getConfigFilePath() {
		return '~/controls/' . $this->getFileKey() . '/config.xml';
	}
	/*
	public function buildConfig() {
		$config_file_contents = file_get_contents(PathManager::translate($this->getConfigFilePath()));
		FrameworkManager::loadLibrary('xml.compile');
		$config_xml = CWI_XML_Compile::compile($config_file_contents);
		$configurables = $config_xml->getPath('config/configurables/configurable');

		echo '<form method="post" action="'.Page::getPath().'">';
		foreach($configurables as $configurable) {
			$var = $configurable->getParam('var');
			$type = $configurable->getParam('type');
			$label = $configurable->getParam('label');
			$help_text = $configurable->getParam('helpText');
			
			echo '<p><strong>'.$label . '</strong><br />';
			//echo '<em>'.$help_text.'</em><br />';
			switch (strtolower($type)) {
				case 'select':
					if ($data_source = $configurable->getParam('dataSource')) {
						FrameworkManager::loadLogic('content');
						$key_field = $configurable->getParam('keyField', 'id');
						$text_field = $configurable->getParam('textField', 'name');
						$data = eval('return ' . $data_source .';');
						echo '<select>';
						while ($row = $data->getNext()) {
							echo '<option value="' . $row->$key_field . '"';
							if (isset($this->$var) && ($row->$key_field == $this->$var)) echo ' selected="true"';
							echo '>' . $row->$text_field . '</option>';
						}
						echo '</select>';
					} else if ($options = $configurable->getPath('option')) {
						echo '<select>';
						foreach($options as $option) {
							$key = $option->getParam('key');
							$text = $option->getParam('text');
							echo '<option value="' . $key . '"';
							if (isset($this->$var) && ($key == $this->$var)) echo ' selected="true"';
							echo '>' . $text . '</option>';
						}
						echo '</select>';
					}
					break;
				case 'input':
					echo '<input type="text" name="'.$var.'" value="" />';
					break;
			}
			echo '</p>';

		}
		echo '</form>';
	}*/
	
	/**
	 * Used only when this control is being generated by a data generated page and when linked to a PageControl
	 */
	public function addHidden($name, $value) {
		$hidden_fields = $this->getParam('hiddenFields');
		$hidden_fields[$name] = $value;
		$this->setParam('hiddenFields', $hidden_fields);
	}
	public function getHiddenData() {
		$hidden_fields = '';
		foreach($this->	m_hiddenFields as $name=>$value) {
			$hidden_fields .= '<input type="hidden" name="' . $name . '" value="' . $value . '" />' . "\r\n";
		}
		return $hidden_fields;
	}

	public function getTemplateFile() {
		return $this->templateFile;
	}

	public function setTemplateFile($template_file) {
		$this->templateFile = $template_file;
	}

	public function getTemplatePath() {
		$class_name = get_class($this);
		$key        = strtolower(substr($class_name, 0, strlen($class_name) - 7));
		return '~/templates/controls/' . $key . '/';
	}
	
	public function savePageControl() {
		if ($this->configChanged()) {
			$new_entry = (empty($this->pageControl->id));
			$this->pageControl->config = $this->BuildConfigString($this->m_config);
		}
	}
	
	public function screenDefault() { return true; }
	public function screenAdmin() { return true; }
	
	public function displayAdminControls($true_false=null) {
		if (is_null($true_false)) {
			return $this->getParam('displayAdminControls');
		} else {
			$this->setParam('displayAdminControls', $true_false);
		}
	}
}

?>