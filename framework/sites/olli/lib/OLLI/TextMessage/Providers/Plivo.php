<?php

namespace OLLI\TextMessage\Providers;

use OLLI\TextMessage\Response;
use Plivo\Exception\PlivoResponseException;
use Plivo\RestClient as Client;
class Plivo implements \OLLI\TextMessage\IService {
	protected static $SERVICE_NAME = 'Plivo';
	
	/** @var PlivoOptions */
	private $options;
	
	/**
	 * Plivo constructor.
	 * @param PlivoOptions $options
	 */
	public function __construct(PlivoOptions $options) {
		$this->options = $options;
	}
	
	public function sendMessage(array $to, $subject, $body, $from = null) {

		// Replace any non-numeric characters
		$to = array_map(function($to) {
			$to = preg_replace('/[^0-9]+/', '', $to);
			if (strlen($to) == 10) $to = '1' . $to;
			if (substr($to, 0, 1) != '+') $to = '+' . $to;
			return $to;
		}, $to);
		
		$from = $from === null ? $this->options->getFrom() : $from;

		$client = new Client($this->options->getAuthId(), $this->options->getAuthToken());

		$success = true;
		$errors = [];
		$service_message_id = '';
		
		try {
			$client->messages->create(
				$from,
				$to,
				$body
			);
		} catch (\Exception $e) {
			$success = false;
			$errors[] = $e->getMessage();
		}
		
		$response = new Response($success, self::$SERVICE_NAME, $service_message_id, $errors);
		
		return $response;
	}
}