<?php
FrameworkManager::loadLibrary('assets.assetfiletype');
class AssetManager {
	#private $config;
	private $initialized=false;
	private $fileTypes;
	private $extensions;
	
	public function getInstance() {
		$instance = Singleton::getInstance('AssetManager');
		$instance->init($instance);
		return $instance;
	}
	private function init($instance) {
		if (!$instance->initialized) {
		
			$instance->extensions = new Dictionary();
			$instance->fileTypes = array();
			
			FrameworkManager::loadLibrary('xml.compile');
			$instance->initialized = true;
			if ($config_path = PathManager::translate('~/config/assets.xml')) {
				$valid_xml = true;
				try {
					$xml = CWI_XML_Compile::compile( file_get_contents($config_path) );
				} catch (CWI_XML_DatabaseException $e) {
					$valid_xml = false;
				} 
				
				if ($valid_xml) {
					/*
					config
						fileTypes
							fileType [name, classFile, className]
								extensions
									extension [fileExt]
					*/
					if ($xml_file_types = $xml->getPath('/config/fileTypes/fileType')) {
						$index = -1;
						foreach($xml_file_types as $xml_file_type) {
							$index += 1;
							$admin = ConfigurationManager::getValueFromString($xml_file_type->getParam('admin'));
							$asset_file_type = new CWI_ASSET_AssetFileType($xml_file_type->getParam('name'), $xml_file_type->getParam('classFile'), $xml_file_type->getParam('className'), $admin);
							
							if ($xml_extensions = $xml_file_type->getPath('extensions/extension')) {
								foreach($xml_extensions as $xml_extension) {
									$xml_param_file_extension = $xml_extension->getParam('fileExt');
									if (!empty($xml_param_file_extension)) {
										$asset_file_type->addExtension($xml_param_file_extension);
										$instance->extensions->set($xml_param_file_extension, $index);
									}
								}
							}
							
							array_push($instance->fileTypes, $asset_file_type);
						}
					}
				}
			}
		}
	}
	
	function getAssetFileTypeByExtension($extension) {
		$_this = AssetManager::getInstance();
		$asset_type_index = $_this->extensions->get($extension);
		if (is_numeric($asset_type_index)) {
			if (isset($_this->fileTypes[$asset_type_index])) {
				return $_this->fileTypes[$asset_type_index];
			} else return false;
		} else return false;
	}
}

?>