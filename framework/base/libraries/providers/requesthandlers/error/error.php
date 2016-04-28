<?php

class ErrorRequestHandler extends RequestHandler {
	function canHandleRequest($request_path=null) {
		return true;		
	}
	function render() {
		return 'There was a problem loading the page you requested.';
	}
}

?>