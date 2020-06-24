<?php
namespace OLLI\TextMessage\Providers;

use Exception;
use WebImage\ServiceManager\IFactory;
use WebImage\ServiceManager\IServiceManager;

class PlivoFactory implements IFactory {
	protected $configKey = 'plivo';
	public function createService(IServiceManager $serviceManager) {
		$app_config = $serviceManager->get('ApplicationConfig');
		$config = isset($app_config['settings'][$this->configKey]) ? $app_config['settings'][$this->configKey] : null;
//
		if (null === $config) throw new Exception(sprintf('Unable to find Plivo configuration at key: %s', $this->configKey));
//
		// Convert config to options object
		$plivo_config = new PlivoOptions($config);
		return new Plivo($plivo_config);
	}
}