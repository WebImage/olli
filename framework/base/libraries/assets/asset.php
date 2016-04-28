<?php

FrameworkManager::loadLibrary('html.form.fileupload');

/**
 * Core asset class
 */
interface CWI_ASSET_IAsset {
	public function renderHtml();
	public function renderHtmlLink();
	#public function renderHtmlVisual();
	public function getThumbnailImage();
	#public function getAssetManager();
	public function getProperties();
	public function getProperty($property);
	public function getDisplayTemplate();
	public function getWebFilePath();
	public function getSystemFilePath();
	public function getId();

	public function extractFromText($text);
	
	public function setProperty($property, $value);
	public function setDisplayTemplate($template);
	public function setWebFilePath($file_path);
	public function setSystemFilePath($file_path);
	public function setId($id);
}

class CWI_ASSET_Asset implements CWI_ASSET_IAsset {
	private $id;
	private $properties;
	private $displayTemplate;
	private $webFilePath;
	private $systemFilePath;
	
	public function __construct() {
		$this->properties = new Dictionary();
	}
	
	public function renderHtml() { return ''; }
	public function renderHtmlLink() { return ''; }
	#public function renderHtmlVisual();
	public function getThumbnailImage() { return ''; }
	#public function getAssetManager();
	public function getProperties() { return $this->properties->getAll(); }
	public function getProperty($property) { return $this->properties->get($property); }
	public function getDisplayTemplate() { return ''; }
	public function getWebFilePath() { return $this->webFilePath; }
	public function getSystemFilePath() { return $this->systemFilePath; }
	public function getId() { return $this->id; }
		
	public function setProperty($property, $value) { $this->properties->set($property, $value); }
	public function setDisplayTemplate($template) {$this->displayTemplate = $template; }
	public function setWebFilePath($file_path) { $this->webFilePath = $file_path; }
	public function setSystemFilePath($file_path) { $this->systemFilePath = $file_path; }
	public function setId($id) { $this->id = $id; }
	
	// Static
	public function extractFromText($text) {}
	/**
	 * Takes a FileUpload object and retrieves any additional required data from the upload (such as width/height from an image)
	 * @param CWI_HTML_FORM_FileUpload $file_upload the file upload object
	 * @return null
	 */
	public function populatePropertiesFromUpload($file_upload) {}
}

?>