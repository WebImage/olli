<?php

FrameworkManager::loadDAO('zip');

class ZipLogic {

	public static function getZipByZip($zip) {
		$zip_dao = new ZipDAO();
		return $zip_dao->getZipByZip($zip);
	}

}

?>