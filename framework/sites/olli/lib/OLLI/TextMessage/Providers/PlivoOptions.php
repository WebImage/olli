<?php

namespace OLLI\TextMessage\Providers;

use WebImage\Config\Config;

class PlivoOptions {
	/** @var string $authId An authorization ID, as issued by Plivo */
	protected $authId;
	/** @var string $authToken An authorization token, as issued by Plivo */
	protected $authToken;
	protected $from;
	
	public function __construct(Config $config) {
		$this->authId = (isset($config['authId'])) ? $config['authId'] : null;
		$this->authToken = (isset($config['authToken'])) ? $config['authToken'] : null;
		$this->from = (isset($config['from'])) ? $config['from'] : null;
	}
	
	public function getAuthId() { return $this->authId; }
	public function getAuthToken() { return $this->authToken; }
	public function getFrom() { return $this->from; }
}