<?php

FrameworkManager::loadDAO('zip');

class ZipLogic {

	function getZipByZip($zip) {
		$zip_dao = new ZipDAO();
		return $zip_dao->getZipByZip($zip);
	}

}

?>