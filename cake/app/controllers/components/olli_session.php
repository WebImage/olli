<?php

class OlliSessionComponent extends Object {
	function OlliSessionComponent() {
		session_start();
	}

	function write($name, $value) {
		$_SESSION[$name] = $value;
	}
	
	function read($name) {
		if (isset($_SESSION[$name])) {
			return $_SESSION[$name];
		} else {
			return false;
		}
	}
	
	function del($name) {
		unset($_SESSION[$name]);
	}
	
	function destroy() {
		session_start(); // Ensures that a session is in existence so that session_destroy does not throw an error
		$_SESSION = array();
		session_destroy();
	}
}

?>