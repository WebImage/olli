<?php

namespace OLLI\TextMessage\Providers;

use OLLI\TextMessage\IService;
use OLLI\TextMessage\Response;
use Exception;

class EzTexting implements IService {
	const STATUS_FAILURE = 'Failure';
	const MAX_LEN_SUBJECT = 13;
	protected static $SERVICE_NAME = 'EzTexting';
	/**
	 * @var EzTextingOptions $options
	 */
	protected $options;
	/**
	 * Constructor
	 * @param EzTextingOptions $options
	 * @throws Exception When configuration is invalid
	 */
	public function __construct(EzTextingOptions $options) {
		$this->options = $options;

		if (null === $this->options->getUsername()) throw new Exception(sprintf('%s: username is a required configuration setting', __METHOD__));
		if (null === $this->options->getPassword()) throw new Exception(sprintf('%s: password is a required configuration setting', __METHOD__));
		if (null === $this->options->getApiUrl()) throw new Exception(sprintf('%s: apiUrl is a required configuration setting', __METHOD__));

	}
	/**
	 * Send the text message
	 * @param string $from The from text message
	 * @param array $to
	 * @param $subject
	 * @param $body
	 * @return Response
	 */
	public function sendMessage(array $to, $subject, $body, $from=null) {

		// EzTexting only supports up to 13 characters for a subject
		if (strlen($subject) > self::MAX_LEN_SUBJECT) $subject = substr($subject, 0, self::MAX_LEN_SUBJECT);

		FrameworkManager::loadLogic('remoterequest');

		$service_message_id = null;

		$data = array(
			'User'          => $this->options->getUsername(),
			'Password'      => $this->options->getPassword(),
			'PhoneNumbers'  => $to,
			'Subject'       => $subject,
			'Message'       => $body,
			'MessageTypeID' => 1
		);

		$errors = array();
		ConfigurationManager::set('REMOTEREQUEST_IGNORESSLERRORS', true);
		$raw_response = RemoteRequestLogic::getSimpleResponse($this->options->getApiUrl(), $data, RemoteRequestLogic::METHOD_POST);

		$json = json_decode($raw_response);
		$response = $json->Response;
		$success = false;

		if ($response->Status == self::STATUS_FAILURE) {
			$errors = empty($response->Errors) ? array() : $response->Errors;
		} else {

			$success = true;
			$service_message_id = $response->Entry->ID;

			$phoneNumbers = array();
			if ( !empty($response->Entry->PhoneNumbers) ) {
				$phoneNumbers = $response->Entry->PhoneNumbers;
			}

			$localOptOuts = array();
			if ( !empty($response->Entry->LocalOptOuts) ) {
				$localOptOuts = $response->Entry->LocalOptOuts;
			}

			$globalOptOuts = array();
			if ( !empty($response->Entry->GlobalOptOuts) ) {
				$globalOptOuts = $response->Entry->GlobalOptOuts;
			}

			$groups = array();
			if ( !empty($response->Entry->Groups) ) {
				$groups = $response->Entry->Groups;
			}

		}

		$response = new Response($success, self::$SERVICE_NAME, $service_message_id, $errors);
		return $response;

	}
}