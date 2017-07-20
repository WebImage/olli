<?php
/**
 * 01/27/2010	(Robert Jones) Modified SiteMap class to take advantage of the fact that CWI_XML_Compile::compile() now throws errors
 * 02/11/2010	(Robert Jones) Modified loadControlByText so that it automatically evaluates the init code to be generated - as opposed to waiting, which causes some controls to not be available when requested
 * 02/17/2010	(Robert Jones) Added $_FILES to list of variables that are automatically added, similar to $_REQUEST
 * 02/23/2010	(Robert Jones) Added Page::loadFirstValidControl($control_array) to allow multiple control options to be passsed
 * 04/15/2010	(Robert Jones) Added Page::addScriptToTop(...) to allow scripts to be added to the top of the stack
 * 05/08/2010	(Robert Jones) Modified addStyleSheet to allow user to add stylesheet as a premade PageHeaderStylesheet object
 */
/** 
 * Don't think this is needed
 * class ControlPage {
 * 	function init() { return true; } // Override
 * 	function allowedAccess() { return true; } // Not implemented anywhere
 * 	function pageExists() { return true; } // Not implemented anywhere
 * 	function renderPage() { return true; } // Not implemented anywhere
 * }
 */
class PageResponse {
	private $initCode = array();
	private $attachInitCode = array();
	private $renderCode = array();
	private $controls; // Dictionary
	private $title;
	private $headers; // PageHeader
	
	public function __construct() {
		$this->controls = new Dictionary();
		$this->headers = array(
				       'meta' => new Collection(),
				       'scripts' => new Collection(),
				       'scriptText' => '',
				       'stylesheets' => new Collection()
				       );
	}
	
	public function getControl($control_id) { return $this->controls->get($control_id); }
	public function getInitCode() { return implode('', $this->initCode); }
	public function getAttachInitCode() { return implode('', $this->attachInitCode); }
	public function getRenderCode() { return implode('', $this->renderCode); }
	public function getTitle() { return $this->title; }
	public function getMetaTags() { return $this->headers['meta']; }
	
	public function getMetaTag($name) {
		$meta_tags = $this->headers['meta'];
		while ($meta_tag = $meta_tags->getNext()) {
			if ($meta_tag->getName() == $name) return $meta_tag->getContent();
		}
		return false;
	}
	
	public function getScripts() { return $this->headers['scripts']; }
	public function getScriptText() { return $this->headers['scriptText']; }
	public function getStyleSheets() { return $this->headers['stylesheets']; }

	public function setControl($control_id, $control) {
		$this->controls->set($control_id, $control);
	}
	public function setTitle($title) { $this->title = $title; }
	
	public function setMetaTag($name, $content) { // robots, description, keywords
		while ($meta_tag = $this->headers['meta']->getNext()) {
			if ($meta_tag->getName() == $name) {
				$meta_tag = new PageHeaderMetaTag($name, $content);
				return;
			}
		}
		$this->addMetaTag($name, $content);
	}
	public function addMetaTag($name, $content) { // robots, description, keywords
		$this->headers['meta']->add( new PageHeaderMetaTag($name, $content) );
	}
	
	public function addScript($src, $type='text/javascript', $add_to_top=false) {
		while ($script = $this->headers['scripts']->getNext()) {
			if ($script->getSource() == $src) return true;
		}

		if ($add_to_top) {
			$this->headers['scripts']->insert( new PageHeaderScript($src, $type) );
		} else {
			$this->headers['scripts']->add( new PageHeaderScript($src, $type) );
		}
	}
	
	public function addScriptToTop($src, $type='text/javascript') { // Convenience
		$this->addScript($src, $type, true);
	}
	
	public function addScriptText($text) { $this->headers['scriptText'] .= $text; }
	
	public function addStyleSheet($src, $media='all', $type='text/css', $rel='stylesheet', $add_to_top=false) {
		
		if (is_a($src, 'PageHeaderStylesheet')) {
			$stylesheet = $src;
		} else {
			if (is_null($media)) $media = 'all';
			if (is_null($type)) $type = 'text/css';
			if (is_null($rel)) $rel = 'stylesheet';
			
			$stylesheet = new PageHeaderStylesheet($src, $type, $media, $rel);
		}
		if ($add_to_top) {
			$this->headers['stylesheets']->insert($stylesheet);
		} else {
			$this->headers['stylesheets']->add($stylesheet);
		}
	}
	public function addStyleSheetToTop($src, $media='all', $type='text/css', $rel='stylesheet') {
		$this->addStyleSheet($src, $media, $type, $rel, true);
	}
	
	public function addInitCode($init_code) { array_push($this->initCode, $init_code); }
	public function addAttachInitCode($attach_init_code) { array_push($this->attachInitCode, $attach_init_code); }
	public function addRenderCode($render_code) { array_push($this->renderCode, $render_code); }
	
	/**
	 * Reset init code
	 */
	public function resetInitCode() {
		$this->initCode = array();
	}
	
	
}
class PageRequest {
	private $requestedParams;
	private $internalUrl; // Translated URL
	private $requestedUrl; // Requested URL
	private $requestHandler;
	private $theme;
	private $lock = false;
	private $pageResponse; // PageResponse
	
	public function __construct($url, $request_type='GET') {
		$this->requestedParams = new Dictionary();
		$this->pageResponse = new PageResponse();
		$this->initUrl($url);
	}
	
	public function getPageResponse() {
		return $this->pageResponse;
	}
	public function getRequestHandler() {
		return (is_null($this->requestHandler)) ? false : $this->requestHandler;
	}
	
	public function get($name, $default=false) {
		if ($value = $this->requestedParams->get($name)) return $value;
		else return $default;
	}

	public function getInternalUrl() { return $this->internalUrl; }
	public function getInternalPath() {
		$path_parts = parse_url($this->getInternalUrl());
		if (isset($path_parts['path'])) return $path_parts['path'];
		else return false;
	}
	public function getRequestedUrl() { return $this->requestedUrl; }
	public function getRequestedPath() {
		$path_parts = parse_url($this->getRequestedUrl());
		if (isset($path_parts['path'])) return $path_parts['path'];
		else return false;
	}
	public function getTheme() { return $this->theme; }
	public function setTheme($theme) { $this->theme = $theme; }
	
	public function setRequestHandler($handler) {
		$this->requestHandler = $handler;
	}

	private function setRequestedUrl($requested_url) { $this->requestedUrl = $requested_url; }
	public function setInternalUrl($internal_url) { $this->internalUrl = $internal_url; }
	private function initUrl($url) {
		$url = str_replace('/index.php', '/index.html', $url);
		
		$url_path = '';
		$url_query = '';
		$url_parts = parse_url($url);
		if (isset($url_parts['path'])) $url_path = $url_parts['path'];
		if (isset($url_parts['query'])) $url_query = $url_parts['query'];
		
		$this->setRequestedUrl($url);
		
		/**
		 *
		 * This section determines whether the request was for a file or directory.
		 * If the request is for a directory then the default file "index.html" is set and appended to the requested file path
		 *
		 */
		$path_mappings = ConfigurationManager::getPathMappings();
		
		foreach($path_mappings as $mapping) {
			$search = '#^' . str_replace('#', '##', $mapping['path_regex']) . '$#';

			if (preg_match($search, $url_path, $path_matches)) {
		
				if (count($path_matches) > 0) {

					$translated_path = $mapping['translation'];
					if (!empty($translated_path)) {
				
						for ($i=count($path_matches)-1; $i > 0; $i--) {
							$translated_path = str_replace('$'.$i, $path_matches[$i], $translated_path);
						}
						
						$translated_path_parts = explode('?', $translated_path, 2);
						$url_path = $translated_path_parts[0];
	
						if (isset($translated_path_parts[1])) {
							$translated_vars = explode('&', $translated_path_parts[1]);
	
							foreach($translated_vars as $var_set) {
								$name_value = explode('=', $var_set, 2);
								$name = $name_value[0];
								$value = '';
	
								if (isset($name_value[1])) $value = $name_value[1];
	
								$this->set($name, $value);
							}
						}
					}
					
					if ($handler = $mapping['handler']) {
						if ($request_handler = ConfigurationManager::getRequestHandlerByName($mapping['handler'])) {
							include_once($request_handler['file']);
							$class_name = $request_handler['class'];
							$handler = new $class_name();
							$handler->setPageRequest($this);
							$this->setRequestHandler($handler);
						}
					}
					
					break;
				}
			}
			
		}

		$user_allowed = true;
		$location_roles = ConfigurationManager::getLocationRoles();
		foreach($location_roles as $location_role) {
			$search = '#^' . str_replace('#', '##', $location_role['path_regex']) . '$#';
		
			if (preg_match($search, $url_path, $path_matches)) {
				if (count($location_role['roles']) > 0) {
					$user_allowed = false;
					foreach($location_role['roles'] as $role) {
						if (Roles::isUserInRole($role)) {
							$user_allowed = true;
						}
					}
				}
			}
			
		}

		if (!$user_allowed) {
			$return_path = $url_path;
			if (!empty($url_query)) $return_path .= '?' . $url_query;
			
			SessionManager::set('returnpath', $return_path);
			Page::redirect( ConfigurationManager::get('FILE_WS_LOGIN') . '?type=unauthorized' );
		}
		
		$requested_page_parts = explode('/', $url_path);
		$page_part = $requested_page_parts[count($requested_page_parts)-1]; // If this were a page this would be the page part

		/**
		 * Check if this is a file
		 */
		if (strpos($page_part, '.') > 0) {
			array_pop($requested_page_parts);
			$dirname = implode('/', $requested_page_parts) . '/';
			
		/**
		 * Else it is a directory, add /index.html as the default file
		 */
		} else {
		
			define('DEFAULT_FILE_NAME', 'index');
			define('DEFAULT_FILE_EXT', 'html');
			$default_file = DEFAULT_FILE_NAME . '.' . DEFAULT_FILE_EXT;

			// Make sure that directory has a trailing slash - redirect if not
			if (substr($url_path, -1, 1) != '/') {

				#if ($this_app == 'pages' && !empty($url_path)) {
				#	Page::redirect(ConfigurationManager::get('DIR_WS_HOME') . substr($url_path, 1). '/');
				#} else {
					$url_path .= '/';
				#}
			}
			
			$url_path .= $default_file;
		}

		$internal_url = $url_path;
		if (!empty($url_query)) $internal_url .= '?' . $url_query;

		$this->setInternalUrl($internal_url);
				
		/**
		 * Check whether page should be loaded from a file or generated from a database
		 */
		$request_handler_found = false;
		
		if ($request_handler = $this->getRequestHandler()) {
			$request_handler->setPageRequest($this);
			if ($request_handler->canHandleRequest()) {
				$request_handler_found = true;
				$this->setRequestHandler($request_handler);
			}
		}
			
		if (!$request_handler_found) {
			$request_handlers = ConfigurationManager::getRequestHandlers();
			foreach($request_handlers as $request_handler) {
				include_once($request_handler['file']);
				$class_name = $request_handler['class'];
				$handler = new $class_name($this);

				if ($handler->canHandleRequest()) {
					$this->setRequestHandler($handler);
					break;
				}
			}
		}
		/**
		 * Location Settings
		 */
		$xml_config = ConfigurationManager::getConfig();
		if ($xml_pages = $xml_config->getPath('pages/location')) {
			for ($i = count($xml_pages)-1; $i >= 0; $i--) { // Start at end of stack since these take precedent
				if ($location_path = $xml_pages[$i]->getParam('path')) {

					if (preg_match('#'.$location_path.'#', $this->getRequestedPath())) {
						if ($theme = $xml_pages[$i]->getParam('theme')) {
#FrameworkManager::debug('Setting theme to: ' . $theme);
							$this->setTheme($theme);
							break;
						}
					}
				}
			}
		}
		
		
		if (!$this->getRequestHandler()) die("NO HANDLER");

#		$_this->_breadCrumbTrail = new BreadCrumb();
		/* #################################### */
	}
	
	public function set($name, $value) {
		$this->requestedParams->set($name, $value);
	}
}
class PageHeader {
	function PageHeader() {}
	function renderHtml() {}
}
class PageHeaderStylesheet extends PageHeader {
	var $src, $type, $media, $rel;
	function PageHeaderStylesheet($src, $type='text/css', $media='all', $rel='stylesheet') {
		$this->src = $src;
		$this->type = $type;
		$this->media = $media;
		$this->rel = $rel;
	}
	function renderHtml() {
		return '<link href="'.$this->src . '" type="' . $this->type . '" rel="' . $this->rel . '" media="' . $this->media . '" />';
	}
}
class PageHeaderScript extends PageHeader {
	var $src, $type;
	function PageHeaderScript($src, $type='text/javascript') { $this->src = $src; $this->type = $type; }
	function renderHtml() {
		return '<script src="' . $this->getSource() . '" type="' . $this->getType() . '"></script>';
	}
	function getSource() { return $this->src; }
	function getType() { return $this->type; }
}
class PageHeaderMetaTag extends PageHeader {
	var $name, $content;
	public function __construct($name, $content) { $this->name = $name; $this->content=$content; }
	public function renderHtml() { return '<meta name="' . $this->name . '" content="' . $this->content . '" />'; }
	public function getName() { return $this->name; }
	public function getContent() { return $this->content; }
}

class Page {
	var $m_initialized = false;
	#var $m_loadType = 'None'; // File|Database
	/**
	 * Variables for use if page is loaded from a file/control
	 */
	var $m_controls = array();
	#var $m_controlFile; // Only set if m_loadType == File
	#var $m_controlFileCode; // Only set if m_loadType == File
	#var $m_loadControlFile = false;
	#var $m_loadControlFileCode = false; // Only set if m_loadType == File
	
	/*
	var $m_initCode = array();
	var $m_attachInitCode = array();
	var $m_renderCode = array();
	*/
	
	/**
	 * Whether or not to render this page
	 */
	var $_renderPage = true;
	
	/**
	 * Variables for use if page is loaded from the database
	 */
	var $m_pageId;
	var $m_dbControls = array();
	/**
	 * Whether or not config\render.php should automatically render the selected page
	 */
	var $m_autoRender = true;
	/**
	 * Variables specific to page path and header info
	 */
	var $m_requestedPath;
	var $m_pageDir;
	var $m_pageFile;
	
	var $m_requestedPathFileType; // File or Dir
	var $m_requestedParams = array();
	var $m_pageTitle;
	var $m_metaTags = array();
	var $m_scripts = array();
	var $m_scriptText;
	var $m_styleSheets = array();
	#var $m_theme; // Stores the theme to be used by the entire page => stored in ConfigurationManager::set('PAGE_THEME');
	
	var $m_autoFormStructs = array();
	
	var $_siteMap; // Site Map Object
	var $_breadCrumbTrail; // Array of BreadCrumbElement (should be left null)
	var $_breadCrumbInitialized = false;
	
	// Parameters specific to page being viewed
	var $_parametersInitialized = false;
	var $_parameters;
	
	var $_requestHandler; // The process that handles the page rendering
	var $_pageRequests = array();

    public static function isSecure() { return ( isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] == 'on' ); }
    public static function requireSecureConnection() {
		if ( !Page::isSecure()) { //!isset($_SERVER['HTTPS']) || (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] != 'on') ) {
			if (Page::isPostBack()) { // There's really no way to salvage POSTed unsecure form data - get the user out of here
				Page::redirect('/errors/nosecureconnection.html');
			} else {
				// Redirect the user to the secure version of this page
				Page::redirect(PathManager::getSecureUrl());
			}
		}
	}
	
	public static function &getInstance() {
		static $instance;
		if (!isset($instance[0])) {
			$instance[0] = new Page();
			$instance[0]->init();
		}
		return $instance[0];
	}
	
	// Build Header
    public static function renderHeader($debug=false) {
		$header = '';
		
		// Add required Admin files
		if (Page::isAdminRequest()) {
			Page::addScript(ConfigurationManager::get('DIR_WS_ADMIN_ASSETS_JS') . 'global.js');
			Page::addScript( ConfigurationManager::get('DIR_WS_ADMIN_ASSETS_JS') . 'jquery/jquery-1.4.2.min.js');
			Page::addScript( ConfigurationManager::get('DIR_WS_ADMIN_ASSETS_JS') . 'jquery/jquery-ui-1.8.1.custom.min.js');

			Page::addScript(ConfigurationManager::get('DIR_WS_GASSETS_JS') . 'tinymce/tiny_mce.js');
			Page::addScript(ConfigurationManager::get('DIR_WS_GASSETS_JS') . 'tinymce/jquery.tinymce.js');
			#Page::addScript(ConfigurationManager::get('DIR_WS_GASSETS_JS') . 'wymeditor/jquery.wymeditor.js');
			
			Page::addStylesheet(ConfigurationManager::get('DIR_WS_GASSETS_CSS') . 'controls.css');
			
		}
		
		// Title
		$page_title = Page::getTitle();
		if (!empty($page_title)) {
			if ($debug) $header .= "\r\n  <!--  // Page Title // -->\r\n   ";
			$header = '<title>'.Page::getTitle() . '</title>';
			if ($debug) $header .= "\r\n";
		}
		
		// Meta Tags
		while ($meta = Page::getMetaTags()->getNext()) {
			if ($debug) $header .= "\r\n  <!-- // Meta Tags // -->\r\n  ";
			$header .= $meta->renderHtml();
			if ($debug) $header .= "\r\n";
		}
		
		// Stylesheets
		while ($style = Page::getStyleSheets()->getNext()) {
			if ($debug) $header .= "\r\n  <!-- // Stylesheets // -->\r\n  ";
			$header .= $style->renderHtml();
			if ($debug) $header .= "\r\n";
		}
		
		// Scripts
		if ($debug) $header .= "\r\n  <!-- // Script Files // -->\r\n";
		while ($script = Page::getScripts()->getNext()) {
			if ($debug) $header .= "  ";
			$header .= $script->renderHtml();
			if ($debug) $header .= "\r\n";
		}
		
		$script_text = Page::getScriptText();
		if (!empty($script_text)) $header .= '<script type="text/javascript" language="javascript">' . $script_text . '</script>';
		
		return $header;		
		
	}
	
	// Header Functions
    public static function getTitle() {
		$_this = &Page::getInstance();
		return $_this->getCurrentPageRequest()->getPageResponse()->getTitle();
		/*
		$title = $_this->m_pageTitle;
		if (empty($title) && !Page::isAdminRequest()) $title = 'Welcome to ' . ConfigurationManager::get('SITE_NAME');
		return $title;
		*/
	}
	public static function getScripts() { return Page::getCurrentPageRequest()->getPageResponse()->getScripts(); }
	public static function getScriptText() { return Page::getCurrentPageRequest()->getPageResponse()->getScriptText(); }
	
	public static function getMetaTags() { return Page::getCurrentPageRequest()->getPageResponse()->getMetaTags(); } // robots, description, keywords
	public static function getMetaTag($name) { return Page::getCurrentPageRequest()->getPageResponse()->getMetaTag($name); }
	
	public static function getStyleSheets() { return Page::getCurrentPageRequest()->getPageResponse()->getStylesheets(); }
	
	public static function setTitle($title) { Page::getCurrentPageRequest()->getPageResponse()->setTitle($title); }
	
	public static function setMetaTag($name, $content) { Page::getCurrentPageRequest()->getPageResponse()->setMetaTag($name, $content); } // robots, description, keywords
	
	public static function addMetaTag($name, $content) { Page::getCurrentPageRequest()->getPageResponse()->addMetaTag($name, $content); } // robots, description, keywords
	
	public static function addScript($src, $type='text/javascript', $add_to_top=false) { Page::getCurrentPageRequest()->getPageResponse()->addScript($src, $type, $add_to_top); }
	
	public static function addScriptToTop($src, $type='text/javascript') { Page::getCurrentPageRequest()->getPageResponse()->addScriptToTop($src, $type); }
	
	public static function addScriptText($text) { Page::getCurrentPageRequest()->getPageResponse()->addScriptText($text); }
	
	public static function addStyleSheet($src, $media='all', $type='text/css', $rel='stylesheet', $add_to_top=false) { Page::getCurrentPageRequest()->getPageResponse()->addStyleSheet($src, $media, $type, $rel, $add_to_top); }

    public static function addStyleSheetToTop($src, $media='all', $type='text/css', $rel='stylesheet') { Page::getCurrentPageRequest()->getPageResponse()->addStyleSheetToTop($src, $media, $type, $rel); }

    public static function setTheme($theme) { Page::getCurrentPageRequest()->getPageResponse()->setTheme($theme); }
	
	public static function loadControlByText($control_contents) {
		$control_object = CompileControl::compile($control_contents);

		if (isset($control_object->master_page_file) && !empty($control_object->master_page_file)) {
			Page::loadControl($control_object->master_page_file);
		} else if (isset($control_object->template_id) && !empty($control_object->template_id)) {
			FrameworkManager::loadManager('theme');
#FrameworkManager::debug('Theme: ' . Page::getTheme() . '; Template ID: ' . $control_object->template_id);
			if ($template = CWI_MANAGER_ThemeManager::getTemplate(Page::getTheme(), $control_object->template_id)) {
#FrameworkManager::debug('Template Initialized: ' . $template->getTemplateFile());
				Page::loadControl($template->getTemplateFile());
				$template_stylesheets = $template->getStylesheets();
				foreach($template_stylesheets as $stylesheet) {
					Page::addStylesheet($stylesheet);
				}
			}
		}
		#if ($load_immediately) {
			eval($control_object->init_code);
		#} else {
		#	$_this->m_initCode[] = $control_object->init_code;
		#}
		Page::getCurrentPageRequest()->getPageResponse()->addAttachInitCode($control_object->attach_init_code);
		Page::getCurrentPageRequest()->getPageResponse()->addRenderCode($control_object->render_code);
		#$_this->m_attachInitCode[] = $control_object->attach_init_code;
		#$_this->m_renderCode[] = $control_object->render_code;
		return $control_object;
	}
	
	public static function loadControl($control_file) {
		FrameworkManager::loadLibrary('xml.compile');

		$_this = &Page::getInstance();
		
		$control_contents = '';

		if ($fp = fopen(PathManager::translate($control_file), 'r')) {
			while ($read = fread($fp, 1024)) {
				$control_contents  .= $read;
			}
			fclose($fp);
		}
		
		return Page::loadControlByText($control_contents);
	}
	/**
	 * Take an array of controls and load the first one that is valid (ignoring the rest
	 *
	 */
	public static function loadFirstValidControl($control_file_array) {
		if (is_array($control_file_array)) {
			foreach($control_file_array as $control_file) {
				if ($valid_file = PathManager::translate($control_file)) {
					$control_contents = file_get_contents($valid_file);
					return Page::loadControlByText($control_contents);
				}
			}
		}
		return false;
	}
	public static function getCurrentPageRequest() {
		$_this = &Page::getInstance();
		$index = count($_this->_pageRequests)-1;
		
		if ($index >= 0) {
			return $_this->_pageRequests[$index];
		} else throw new Exception('Current page request is not available.');
		
	}
	private static function createPageRequest($url) {
		$_this = &Page::getInstance();
		$page_request = new PageRequest($url);
		array_push($_this->_pageRequests, $page_request);
		return $page_request;
	}
	private static function endCurrentPageRequest() {
		$_this = &Page::getInstance();
		array_pop($_this->_pageRequests);
	}
	public static function init() {
#FrameworkManager::debug('Page::init()');
		$xml_config = ConfigurationManager::getConfig();
		
		if (Page::isAdminRequest()) {
			
			if (Roles::isUserInRole('AdmBase')) {
				/*
				if ($xml_pages = $xml_config->getPath('pages')) {
					for ($i = count($xml_pages)-1; $i >= 0; $i--) {
						if ($admin_theme = $xml_pages[$i]->getParam('theme')) {
							Page::setTheme($admin_theme);
							break;
						}
					}
				}
				*/
			} else {
				$return_path = Page::getPath();
				$query = Page::getQueryString();
				if (!empty($query)) $return_path .= '?' . $query;
				SessionManager::set('returnpath', $return_path);
				Page::redirect( ConfigurationManager::get('FILE_WS_LOGIN') );
			}
		}

		$_this = &Page::getInstance();

		if ($_this->m_initialized) return true;
		
		$_this->m_initialized = true;
		
		$_this->_parameters = new Dictionary();
		
		/*
		$request_page = '';
		if (isset($_GET['requestpage'])) $request_page = $_GET['requestpage'];
		if ($request_page == '/index.php') $request_page = '/index.html';
		*/
		
		$page_request = $_this->createPageRequest( PathManager::getCurrentUrl() );
		
		foreach($_REQUEST as $request_name=>$request_value) {
			$page_request->set($request_name, $request_value);
		}
		if (isset($_FILES) && is_array($_FILES)) {
			foreach($_FILES as $file_name=>$file_value) {
				$page_request->set($file_name, $file_value);
			}
		}
		
		#$_this->_pageRequests[0] = $page_request;
		
		$_this->_breadCrumbTrail = new BreadCrumb();
	}
	
	public static function getRequestedPath() {
		$_this = &Page::getInstance();
		return $_this->m_requestedPath;
	}
	public static function getRequestedPathFileType() {
		$_this = &Page::getInstance();
		return $_this->m_requestedPathFileType;
	}
	public static function getPath() {
		$path_parts = parse_url($_SERVER['REQUEST_URI']);
		return $path_parts['path'];
	}
	public static function getQueryString() {
		$path_parts = parse_url($_SERVER['REQUEST_URI']);
		return (isset($path_parts['query']) ? $path_parts['query'] : '');
		#return $_SERVER['QUERY_STRING'];		
	}
	public static function getPageDir() {
		$_this = &Page::getInstance();
		return $_this->m_pageDir;
	}
	
	public static function getPageFile() {
		$_this = &Page::getInstance();
		return $_this->m_pageFile;
	}
	
	public static function getPageClass() {
		$_this = &Page::getInstance();
		$file = $_this->getPageFile();
		//  /the-product-file.html
		//  _the_product_file_html
		// _theproductfile_html
		$class = '_' . str_replace('.', '_', preg_replace('/[^a-zA-Z\.]*/', '', $file));
		return $class;
	}
	
	public static function setRequestedPath($path) {
		$_this = &Page::getInstance();
		$_this->m_requestedPath = $path;
	}
	
	public static function get($name, $default=false) {
		$_this = &Page::getInstance();
		if ($request = $_this->getCurrentPageRequest()) {
			$value =  $request->get($name, $default);
			return $request->get($name, $default);
		} else {
			return $default;
		}
		
		if (isset($_this->m_requestedParams[$name])) return $_this->m_requestedParams[$name]; else return $default;
	}
	
	public static function set($name, $value) {
		$_this = &Page::getInstance();
		if ($request = $_this->getCurrentPageRequest()) {
			$request->set($name, $value);
		}
		#$_this->m_requestedParams[$name] = $value;
	}
	
	public static function _getDefinedAutoStructs() {
		$_this = &Page::getInstance();
		return $_this->m_autoFormStructs;
	}
	public static function _addAutoStruct($struct_name, $object) {
		$_this = &Page::getInstance();
		$_this->m_autoFormStructs[$struct_name] = $object;
	}
	public static function _clearAutoStruct($struct_name) {
		$_this = &Page::getInstance();
		if (isset($_this->m_autoFormStructs[$struct_name])) {
			unset($_this->m_autoFormStructs[$struct_name]);
		}
	}
	
	public static function getStructFieldValue($struct, $field) {
		if ($structure = Page::getStruct($struct)) {
			if (isset($structure->$field)) return $structure->$field;
			else  return false;
		} else return false;
	}
	public static function getStruct($struct) {
		@FrameworkManager::loadStruct($struct);
		$name_parts = explode('_', $struct);
		$struct_name = '';
		foreach($name_parts as $part) {
			$part = strtoupper($part[0]) . substr($part, 1, strlen($part)-1);
			$struct_name .= $part;
		}
		$struct_name .= 'Struct';
		if (!class_exists($struct_name)) $struct_name = 'stdClass';
		
		$auto_structs = Page::_getDefinedAutoStructs();

		if (isset($auto_structs[$struct])) { // Already defined
			return $auto_structs[$struct];
		} else if ($auto = Page::get('auto')) { // Get from POST
			$obj = new $struct_name;

			if (isset($auto[$struct])) {
				$vars = $auto[$struct];
				foreach($vars as $var=>$val) {
					$obj->$var = $val;
				}
			}
			Page::_addAutoStruct($struct, $obj);
			return $obj;
		} else if (class_exists($struct_name)) {
			return new $struct_name;
		} else {
			return false;
		}
	}
	
	public static function setStruct($struct_name, $struct_value) {
		Page::_addAutoStruct($struct_name, $struct_value);
		$auto = Page::_getDefinedAutoStructs();

		//Page::set('auto', $auto);
	}
	
	public static function getRequestType() { return $_SERVER['REQUEST_METHOD']; }
	public static function isPostBack() { return ($_SERVER['REQUEST_METHOD'] == 'POST'); }
	public static function isAdminRequest() {
		$dir_ws_admin = substr(ConfigurationManager::get('DIR_WS_ADMIN'), 0, -1);
		$check_admin = substr(Page::getPath(), 0, strlen($dir_ws_admin));
		if ($check_admin == $dir_ws_admin) {
			return true;
		}
		return false;
	}
	/*
	public static function getLoadType() {
		$_this = &Page::getInstance();
		return $_this->m_loadType;
	}
	*/
	
	public static function getInitCode() {
		$_this = &Page::getInstance();
		return $_this->getCurrentPageRequest()->getPageResponse()->getInitCode();
		#return implode('', $_this->m_initCode);
	}
	/**
	 * Reset init code
	 */
	public static function resetInitCode() {
		$_this = &Page::getInstance();
		$_this->getCurrentPageRequest()->getPageResponse()->resetInitCode();
		#$_this->m_initCode = array();
	}
	public static function getAttachInitCode() {
		$_this = &Page::getInstance();
		return $_this->getCurrentPageRequest()->getPageResponse()->getAttachInitCode();
		#return implode('', $_this->m_attachInitCode);
	}
	public static function getRenderCode() {
		$_this = &Page::getInstance();
		return $_this->getCurrentPageRequest()->getPageResponse()->getRenderCode();
		#return implode('', $_this->m_renderCode);
	}
	public static function addControl($control_id, $control) {
		$_this = &Page::getInstance();
		$_this->getCurrentPageRequest()->getPageResponse()->setControl($control_id, $control);
		#$_this->m_controls[$control_id] = $control;
	}
	
	public static function getExistingControlById($control_id, &$control) {
		$_this = &Page::getInstance();
		
		$page_response = $_this->getCurrentPageRequest()->getPageResponse();
		$control = $page_response->getControl($control_id);
		return ($control) ? true:false;
		/*
		if ($page_request = $_this->getCurrentPageRequest()) {
			if (isset($_this->m_controls[$control_id])) {
				$control = $_this->m_controls[$control_id];
				return true; 
			} else {
				return false;
			}
		}
		*/
	}
	
	#function &getControlById($control_id) {
	public static function getControlById($control_id) {
		$_this = &Page::getInstance();
		
		return $_this->getCurrentPageRequest()->getPageResponse()->getControl($control_id);
		/*
		if (isset($_this->m_controls[$control_id])) {
			$test = &$_this->m_controls[$control_id];
			return $test; 
		} else {
			return false;
		}
		*/
	}
	public static function render($url=null) {

		$output = '';
#FrameworkManager::debug(__class__ . '->render()');
		$_this = &Page::getInstance();

		$new_request = (!is_null($url) && !empty($url));
		
		// If URL defined, create new PageRequest and add it to the stack
		if ($new_request) {
			$_this->createPageRequest($url);
		}

		if ($in_context_page_request = $_this->getCurrentPageRequest()) {
			if ($request_handler = $in_context_page_request->getRequestHandler()) {
				$output = $request_handler->render();
			}
		}

		// Close current page request by popping it from the stack if it was created within this method
		if ($new_request) {
			$_this->endCurrentPageRequest();
		}
		return $output;
	}
	
	/**
	 * Getter/Setter for $m_autoRender
	 * Determines whether the page should automatically be rendered (auto_render=true), or whether render needs to be called manually (auto_render=false)
	 */
	public static function autoRender($auto_render=null) {
		$_this = &Page::getInstance();
		if (is_null($auto_render)) return $_this->m_autoRender;
		else $_this->m_autoRender = $auto_render;
	}
	
	public static function getPageId() {
		$_this = &Page::getInstance();
		if ($request_handler = $_this->getCurrentPageRequest()->getRequestHandler()) {
			return $request_handler->getPageId();
		}
		return false;
	}
	
	public static function redirect($redirect_url) {
		header('Location: ' . $redirect_url);exit;
	}
	
	public static function notifyRedirect($redirect_url, $notification_message, $delay_seconds=5) {
		$output = '<html><head><meta http-equiv="refresh" content="' . $delay_seconds . ';url=' . $redirect_url . '"><body><div style="padding:20px;font-size:large;">';
		$output .= '<p>' . $notification_message . '</p>';
		$output .= '<p>You will automatically be transferred in ' . $delay_seconds . ' seconds.  <a href="' . $redirect_url . '">Click here to go now.</a>';
		$output .= '</div></body></html>';
		echo $output;exit;
	}
	
	public static function getSiteMap() {
		$_this = &Page::getInstance();
		if (is_null($_this->_siteMap)) {
			$sitemap_xml= file_get_contents(ConfigurationManager::get('DIR_FS_FRAMEWORK_BASE') . 'sitemap.xml');
			$_this->_siteMap = new SiteMap();
			$_this->_siteMap->initFromXml($sitemap_xml);
		}
		return $_this->_siteMap;
	}
	
	public static function _initializeBreadCrumb() {
		$_this = &Page::getInstance();

		if (!$_this->_isBreadCrumbInitialize()) {
			$_this->_breadCrumbInitialized = true;
			$sitemap_obj = Page::getSiteMap();
			$map = $sitemap_obj->findPath(Page::getRequestedPath());
			if (!empty($map)) {
				$parents = $map->getParentPath();


				$trail = array();
				foreach($parents as $parent) {
					$trail[] = $parent;
					$_this->_breadCrumbTrail->addCrumb($parent->getTitle(), $parent->getUrl());
				}
				$_this->_breadCrumbTrail->addCrumb($map->title, $map->url);
			}
		}
	}
	
	public static function _isBreadCrumbInitialize() {
		$_this = &Page::getInstance();
		return $_this->_breadCrumbInitialized;
	}
	
	public static function addCrumb($title, $url=null) {
		$_this = &Page::getInstance();
		$_this->_initializeBreadCrumb();
		$_this->_breadCrumbTrail->addCrumb($title, $url);
	}
	
	public static function getBreadCrumbTrail() {
		$_this = &Page::getInstance();
		$_this->_initializeBreadCrumb();
		return $_this->_breadCrumbTrail->getTrail();
	}
	
	// Options specific to page
	public static function _initParameters() {
		$_this = &Page::getInstance();
		if (!$_this->_parametersInitialized) {
			FrameworkManager::loadLogic('pageparameter');
			$parameters = PageParameterLogic::getPageParametersByPageId($_this->getPageId());
			while ($parameter = $parameters->getNext()) {
				#$this->setParameter($parameter->parameter, $parameter->value);
				$_this->setParameter($parameter->parameter, $parameter->value);
			}
		}
	}
	
	public static function getRequestHandler() {
		$_this = &Page::getInstance();
		return $_this->getCurrentPageRequest()->getRequestHandler();
		#if (!is_null($_this->_requestHandler)) return $_this->_requestHandler;
		#return false;
	}
	/**
	 * Deprecated 05/29/2010
	 *
	public static function setRequestHandler($handler) {
		$_this = &Page::getInstance();
		$_this->_requestHandler = $handler;
	}
	*/
	
	public static function getParameter($parameter_name) {
		$_this = &Page::getInstance();
		$_this->_initParameters();
		if ($parameter_value = $_this->_parameters->get($parameter_name)) {
			return $parameter_value;
		} else return false;
	}
	
	public static function getTheme() {
		if ($page_request = Page::getCurrentPageRequest()) {
			return $page_request->getTheme();
		} else return false;
		#return ConfigurationManager::get('PAGE_THEME');
	}
	
	public static function setParameter($parameter_name, $parameter_value) {
		$_this = &Page::getInstance();
		$_this->_parameters->set($parameter_name, $parameter_value);
	}
	
}

class SiteMap {
	/**
	 * Note:
	 * Regarding _parseChildren function, &$parent_obj used
	 * to pass "=null" as a default parameter, but this did 
	 * not work on early version of PHP5 or PHP4.   
	 *
	 * This has been fixed by passing "new SiteMapNode()" to
	 * this parameter  from the iniFromXml function.
	 */
	var $m_nodes=array();
	function SiteMap() {}
	function getNodes() { return $this->m_nodes; }
	function initFromXml($xml) {
		FrameworkManager::loadLibrary('xml.compile');
		$valid_xml = true;
		try {
			$xml_traversal_obj = CWI_XML_Compile::compile($xml);
		} catch (CWI_XML_CompileException $e) {
			ErrorManager::addError('Unable to load site XML file');
			$valid_xml = false;
		}
		if ($valid_xml && $xml_root = $xml_traversal_obj->getPathSingle('/siteMap')) {
			$this->m_nodes = $this->_parseChildren($xml_root, new SiteMapNode());
		}
	}
	
	function _parseChildren($xml_obj, &$parent_obj, $parent_path_array=null) {
	
		if (is_null($parent_obj)) {
			$parent_obj = new SiteMapNode();
			$parent_obj->children = array();
		}
		if (is_null($parent_path_array)) {
			$parent_path_array = array();
		}

		if ($sitemap_nodes = $xml_obj->getPath('siteMapNode')) {
			$nodes = array();
			foreach($sitemap_nodes as $sitemap_node) {
				$parallels[] = $parent_obj;
				
				$test_obj = new SiteMapNode();
				$test_obj->url = $sitemap_node->getParam('url');
				$test_obj->title = $sitemap_node->getParam('title');
				
				$pass_parent_obj = new SiteMapNode();
				$pass_parent_obj->url = $test_obj->url;
				$pass_parent_obj->title = $test_obj->title;

				// Linear array for child siblings
				$pass_parent_path_array = array_merge($parent_path_array, array($pass_parent_obj));
				
				$test_obj->children = array();				
				$test_obj->parent = $parent_obj;
				$test_obj->parent_path_array = $parent_path_array;

				$xyz = $this->_parseChildren($sitemap_node, $test_obj, $pass_parent_path_array);//$test_obj->parent_path_array);

				$nodes[] = $test_obj;
				if (isset($xyz->all_nodes)) {
					$nodes = array_merge($nodes, $xyz->all_nodes);
				}
			}

			$parent_obj->all_nodes = $nodes;	
		}
		return $parent_obj;
	}

	function findPath($path) {
		$dir_match = false;
		
		$path_parts = explode('/', $path);
		if (strpos($path_parts[count($path_parts)-1], '.') > 0) {
			array_pop($path_parts);
			$path_dir = implode('/', $path_parts) . '/';
		} else $path_dir = implode('/', $path_parts);
		
		$nodes = $this->getNodes();
		if (isset($nodes->all_nodes)) {
			foreach($nodes->all_nodes as $lookup) {
				if ($lookup->url == $path) { // Exact match
					return $lookup;
				} else if ($lookup->url == $path_dir) { // Directory (parent) match
					$dir_match = $lookup;
				}
			}
		}
		return $dir_match;
	}
	
	
}

class SiteMapNode { //extends Collection {
	var $url, $title;
	var $children = array();
	var $parent;
	var $parent_path_array = array();
	var $all_nodes = array();
	
	function getUrl() { return $this->url; }
	function getTitle() { return $this->title; }
	function getParent() { return $this->parent; }
	function getParentPath() { return $this->parent_path_array; }
}
class Link {
	var $_link, $_title;
	function Link($link, $title) {
		$this->setLink($link);
		$this->setTitle($title);
	}
	function getTitle() { return $this->_title; }
	function getLink() { return $this->_link; }
	
	function setTitle($title) { $this->_title = $title; }
	function setLink($link) { $this->_link = $link; } 
	
}
class BreadCrumbElement extends Link {
	function BreadCrumbElement($title, $url=null) {
		$this->Link($url, $title);
	}	
}
class BreadCrumb {
	var $_trail = array();

	function BreadCrumb() {
	}
	/**
	 * $link_last_element = true/false = whether to link last element in trail
	 */
	function getTrail($link_last_element=false) {
		$trail = $this->_trail;
		if (!$link_last_element && count($trail)>0) {
			$trail[count($trail)-1]->setLink(null);
		}
		return $trail;
	}
	function addCrumb($title, $url=null) {
		$this->_trail[] = new BreadCrumbElement($title, $url);
	}
	function hasTrail() {
		return (count($this->_trail) > 0);
	}
}

?>