<?php

namespace OLLI\TextMessage\Providers;

use WebImage\Config\Config;

class EzTextingOptions {
	/**
	 * @var string $username The username to use for logging into EZTexting
	 */
	protected $username;
	protected $password;
	protected $apiUrl;

	public function __construct(Config $config) {
		$this->username = (isset($config['username'])) ? $config['username'] : null;
		$this->password = (isset($config['password'])) ? $config['password'] : null;
		$this->apiUrl = (isset($config['apiUrl'])) ? $config['apiUrl'] : null;
	}

	public function getUsername() { return $this->username; }
	public function getPassword() { return $this->password; }
	public function getApiUrl() { return $this->apiUrl; }

}