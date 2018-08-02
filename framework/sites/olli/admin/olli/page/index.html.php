<?php

FrameworkManager::loadLibrary('files');
FrameworkManager::loadLibrary('html.form.imagefileupload');

// ./framework/base/libraries/html/form/imagefileupload.php:class ImageFileUpload extends CWI_HTML_FORM_FileUpload {}

$upload_path = ConfigurationManager::get('DIR_FS_ASSETS_WMS');

$required_dimensions = '800x181';

if (Page::isPostBack()) {
	$upload = new ImageFileUpload('header', $upload_path, 'bg_header-temp');

	if ($upload->handleUpload()) {
		$upload_dimensions = sprintf('%dx%d', $upload->getWidth(), $upload->getHeight());
		if ($upload->getFileExtension() != 'jpg') ErrorManager::addError('The image extension must be jpg');
		if ($upload_dimensions != $required_dimensions) {
			$image = new ImageManipulator($upload->getFSPath());
			$image->resize(800, 181);
			$image->writeToFile($upload_path . 'bg_header.jpg');
		}
		if (!ErrorManager::anyDisplayErrors()) {
			NotificationManager::addMessage('File successfully uploaded.  You may need to clear your browser\'s cache to see the change on the site');
		}
	} else {
		$error = strlen($upload->getError()) > 0 ? $upload->getError() : 'An unknown error occurred while uploading the file';
		ErrorManager::addError($error);
	}
	// 800x181
//	echo '<pre>';print_r($upload);echo '<hr />' . __FILE__ .':'.__LINE__;exit;
	//$upload->handleUpload();
	//$upload->getFileExtension();
	//$upload->renameFile('bg_header');
}