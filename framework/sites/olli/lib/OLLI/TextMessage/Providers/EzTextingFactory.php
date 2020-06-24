<?php

namespace OLLI\TextMessage\Providers;

use Exception;

class EzTextingFactory implements \WebImage\ServiceManager\IFactory {
	protected $configKey = 'eztexting';
	public function createService(\WebImage\ServiceManager\IServiceManager $serviceManager) {
		$app_config = $serviceManager->get('ApplicationConfig');
		$config = isset($app_config['settings'][$this->configKey]) ? $app_config['settings'][$this->configKey] : null;

		if (null === $config) throw new Exception(sprintf('Unable to find EZTexting configuration at key: %s', $this->configKey));

		// Convert config to options object
		$ez_config = new EzTextingOptions($config);

		$service = new EzTexting($ez_config);

		return $service;
	}

}