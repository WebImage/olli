<?php
/**
 * 01/27/2010	(Robert Jones) Modified class to take advantage of the fact that CWI_XML_Compile::compile() now throws errors
 */
FrameworkManager::loadLibrary('xml.compile');
FrameworkManager::loadLibrary('xml.xslt');
FrameworkManager::loadLibrary('xml.xml');

class XsltTemplateControl extends WebControl {
	private $xmlModel;
	private $xslTemplate;
	private $errors = array();
	public function __construct($init_array=array()) {
		parent::__construct($init_array);
	}
	
	public function getInitCode($build_for_page=true) {
		WebControl::getInitCode($build_for_page);
	}
	
	/**
	 * Gets a user friendly list of views that the public can see
	 * @return array
	 */
	public function getPublicViews() { return array('Standard'); }
	
	/**
	 * Override parent function to provide additional support for templates. 
	 * @return void
	 */
	public function prepareContent() {
		$this->prepareModel();
		$this->prepareTemplate();
		
		$this->setRenderedContent( $this->merge() );
	}
	
	/**
	 * Set's the XML Traversal model for the template
	 * @return void
	 */
	public function setModel($model) {
		if (is_object($model) && is_a($model, 'CWI_XML_Traversal')) {
			$this->xmlModel = $model;
		} else if (is_string($model)) {
			$this->xmlModel = CWI_XML_Compile::compile($model);
		} else {
			// Do nothing
		}
	}
	/**
	 * Can be used by extending classes to automatically setup the xml model --- should call $this->setModel($model);
	 * @return boolean Whether or not the model was successfully prepared
	 */
	protected function prepareModel() { return true; }
	
	/**
	 * Set the XSL template object
	 * @return void
	 */
	public function setTemplate($template) {
		if (is_object($template) && is_a('CWI_XML_Traversal')) {
			$this->xslTemplate = $template;
		} else if (is_string($template)) {
			$this->xslTemplate = CWI_XML_XslCompile::compile($template);
		} else {
			// Do nothing
		}
	}
	/**
	 * Can be used by extending classes to automaticaly setup the xsl template --- should call $this->setTemplate($template);
	 * @return boolean Whether or not the template was successfully prepared
	 */
	protected function prepareTemplate() { return true; }
	
	/**
	 * Merges the XML Traversal model with the XSL template
	 * @return string Output from rendered template
	 */
	protected function merge() {
		$xslt = new CWI_XML_Xslt();
		$xslt->setCompiledXsl($this->xslTemplate);
		$xslt->setCompiledXml($this->xmlModel);
		return $xslt->render();
	}
}

?>