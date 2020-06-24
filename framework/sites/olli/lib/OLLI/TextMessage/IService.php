<?php

namespace OLLI\TextMessage;

interface IService {
	/**
	 * @param string $from The from text message
	 * @param array $to
	 * @param $subject
	 * @param $body
	 * @return Response
	 */
	public function sendMessage(array $to, $subject, $body, $from=null);
}