<?php

FrameworkManager::loadLibrary('string.urlmanipulator');

$base_url	= 'index.html';

$cat		= Page::get('catid');
$type		= Page::get('type');

if (strlen($cat) > 0) 
	SessionManager::set('am_catid', $cat);
else {
	if ($cat = SessionManager::get('am_catid'))
		Page::set('catid', $cat);
}
/* 
// No longer needed since we removed the type filter
if (strlen($type) > 0)
	SessionManager::set('am_type', $type);
else {
	if ($type = SessionManager::get('am_type')) {
		Page::set('type', $type);
	}
}
*/
$page		= Page::get('p', 1);
$per_page	= Page::get('rpp', 12);

$callback	= Page::get('callback'); // Javascript callback
if (strlen($callback) > 0 && substr($callback, -1) != ';') $callback .= ';'; // Make sure to append semi-colon for JS

$base_url	= CWI_STRING_UrlManipulator::appendUrl($base_url, 'catid', $cat);
$base_url	= CWI_STRING_UrlManipulator::appendUrl($base_url, 'p', $page);
$base_url	= CWI_STRING_UrlManipulator::appendUrl($base_url, 'rpp', $per_page);
$base_url	= CWI_STRING_UrlManipulator::appendUrl($base_url, 'type', $type);
$base_url	= CWI_STRING_UrlManipulator::appendUrl($base_url, 'callback', $callback);

$home_url	= $base_url;
$category_url	= CWI_STRING_UrlManipulator::replaceBaseUrl($base_url, 'categories.html');
$upload_url	= CWI_STRING_UrlManipulator::replaceBaseUrl($base_url, 'upload.html');

?>