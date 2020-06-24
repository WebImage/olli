<?php

namespace OLLI\TextMessage;

class Response {
	/**
	 * @var bool $success Whether or not the request was a success
	 */
	private $success;
	/**
	 * @var string The name of the service sending the request
	 */
	private $serviceName;
	/**
	 * @var int The message service's internal ID for message tracking
	 */
	private $serviceMessageId;
	protected $messages=array();

	/**
	 * @param bool $success
	 * @param string $service_name
	 * @param int $service_message_id
	 */
	public function __construct($success, $service_name=null, $service_message_id=null, array $messages=array()) {

		if (!is_bool($success)) throw new Exception(sprintf('%s was expecting a boolean parameter for success', __METHOD__));

		$this->success = $success;
		$this->serviceName = $service_name;
		$this->serviceMessageId = $service_message_id;
		$this->messages = $messages;
	}

	public function success() { return $this->success; }

	public function getServiceName() { return $this->serviceName; }
	public function getServiceMessageId() { return $this->serviceMessageId; }
	public function getMessages() { return $this->messages; }

}