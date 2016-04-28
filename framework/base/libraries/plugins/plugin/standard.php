<?php
FrameworkManager::loadManager('sync');
FrameworkManager::loadLibrary('plugins.plugin');

class CWI_PLUGIN_StandardPlugin extends CWI_PLUGIN_Plugin {
	private $friendlyName;
	private $baseDir;
	public function __construct($name, $base_dir, $friendly_name, $version=1) {
		parent::__construct($name, $version);
		$this->friendlyName = $friendly_name;
		$this->baseDir = $base_dir;
	}
	
	public function getFriendlyName() { return $this->friendlyName; }
	public function getBaseDir() { return $this->baseDir; }
	
	public function isInstalled() {
		return CWI_MANAGER_SyncManager::isPluginInstalledOnSystem($this->getName());
	}
	
	public function executeInstallation() {
		return 0;
	}
	
}

?>