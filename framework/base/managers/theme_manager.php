<?php

class CWI_PAGE_ThemeTemplate {
	private $templateFile = '';
	private $stylesheets = array();
	public function __construct($template_file, $stylesheets) {
		$this->templateFile = $template_file;
		$this->stylesheets = $stylesheets;
	}
	public function getTemplateFile() { return $this->templateFile; }
	public function getStylesheets() { return $this->stylesheets; }
	
	public function addStylesheet($stylesheet) { array_push($this->stylesheets, $stylesheet); }
	public function setTemplateFile($template_file) { $this->templateFile = $template_file; }
}
class CWI_PAGE_Theme {
	private $templateBaseDir = '';
	private $templates;
	#private $stylesheets = array();
	private $wrapClassIds;
	public function __construct() {
		$this->wrapClassIds = new Dictionary();
		$this->templates = new Dictionary();
	}
	public function getWrapClass($id) { return $this->wrapClassIds->get($id); }
	public function getTemplateBaseDir() { return $this->templateBaseDir; }
	public function getTemplates() { return $this->templates; }
	public function getTemplate($template_id) { return $this->templates->get($template_id); }
	
	public function setWrapClass($id, $class) { $this->wrapClassIds->set($id, $class); }
	public function setTemplateBaseDir($template_base_dir) { $this->templateBaseDir = $template_base_dir; }
	public function addTemplate($template_id, CWI_PAGE_ThemeTemplate $template) {
		if (preg_match('/^[a-zA-Z]+/', $template->getTemplateFile())) { // If it starts with a alpha character then this is a relative path... as opposed to starting with ~/templates/
			$base = $this->getTemplateBaseDir();
			if (!empty($base)) {
				$template->setTemplateFile($base . $template->getTemplateFile());
			}
		}
		$this->templates->set($template_id, $template);
	}
}
class CWI_MANAGER_ThemeManager {
	static private $managedThemes;
	static private $activated = false; // Tracks whether any functionality has been used
	public static function isActive($true_false=null) {
		if (is_null($true_false)) return CWI_MANAGER_ThemeManager::$activated; // Getter
		else CWI_MANAGER_ThemeManager::$activated = $true_false;
	}
	
	private static function getTheme($theme_id) {
		if (empty($theme_id)) return false;
		CWI_MANAGER_ThemeManager::isActive(true);
		$managed_themes = CWI_MANAGER_ThemeManager::$managedThemes;
		if (isset($managed_themes[$theme_id])) return $managed_themes[$theme_id];
		else {
			if ($file_path = PathManager::translate('~/config/themes/' . $theme_id . '/theme.xml')) {
				
				// Required library
				FrameworkManager::loadLibrary('xml.compile');
				
				try {
					$xml_config = CWI_XML_Compile::compile( file_get_contents($file_path) );
				} catch (CWI_XML_CompileException $e) {
					FrameworkManager::debug(__class__ . ' getTheme(' . $theme_id . ') failed XML: ' . $e->getMessage());
					return false;
				}
				$theme = new CWI_PAGE_Theme();
				if ($xml_templates = $xml_config->getPathSingle('templates')) {
					if ($template_base_dir = $xml_templates->getParam('baseDir')) {
						$theme->setTemplateBaseDir($template_base_dir);
					}
					if ($xml_theme_templates = $xml_templates->getPath('template')) {
						foreach($xml_theme_templates as $xml_template) {
							
							
							$template_file = $xml_template->getParam('file');
							$stylesheets = array();
							
							if ($xml_stylesheets = $xml_template->getPath('stylesheets/add')) {
								foreach($xml_stylesheets as $xml_stylesheet) {
									array_push($stylesheets, new PageHeaderStylesheet(ConfigurationManager::getValueFromString($xml_stylesheet->getParam('file'))));
								}
							}
							
							$theme_template = new CWI_PAGE_ThemeTemplate($template_file, $stylesheets);
							$theme->addTemplate($xml_template->getParam('id'), $theme_template);
						}
					}
				}
				if ($wrap_classes = $xml_config->getPath('wrapClassIds/wrapClass')) {
					foreach($wrap_classes as $wrap_class) {
						$theme->setWrapClass($wrap_class->getParam('id'), $wrap_class->getParam('class'));
					}
				}
			} else return false;
			CWI_MANAGER_ThemeManager::$managedThemes[$theme_id] = $theme;
			return $theme;
		}
	}
	public static function getTemplate($theme_id, $template_id) {
		if ($theme = CWI_MANAGER_ThemeManager::getTheme($theme_id)) {
			if ($template = $theme->getTemplate($template_id)) {
				return $template;
			} else {
				FrameworkManager::debug(__class__ . '->getTemplate(' . $theme_id . ', ' . $template_id . ') could not find template_id');
				return false;
			}
		} else {
			FrameworkManager::debug(__class__ . '->getTemplate(' . $theme_id . ', ' . $template_id . ') could not find theme_id');
			return false;
		}
	}
	
	public static function getWrapClassById($theme, $wrap_class_id) {
		if ($theme = CWI_MANAGER_ThemeManager::getTheme($theme)) {
			return $theme->getWrapClass($wrap_class_id);
		} else return false;
	}
}