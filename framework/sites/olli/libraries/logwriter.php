<?php

class LogWriter {
	private $fp;
	public function __construct($log_file_path) {
		$this->fp = fopen($log_file_path, 'a+');
	}

	public function log($txt) {
		//$txt = date('Y-m-d H:i:s') . ' ' . $txt . PHP_EOL;
		$txt .= PHP_EOL;
		fwrite($this->fp, $txt);
	}

	public function close() {
		if ($this->fp) fclose($this->fp);
	}

	public function __destruct() {
		$this->close();
	}
}