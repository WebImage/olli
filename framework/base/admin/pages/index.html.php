<?php

FrameworkManager::loadLogic('page');

$page_hierarchy= PageLogic::getFlatPageHierarchy();

$pages = new ResultSet();
$max_title_length = 30;

while ($page = $page_hierarchy->getNext()) {
	$title_link = '';
	
	$page_title = $page->title;
	if ($page->page_url == '/index.html') $page_title = '<strong>Home Page</strong>';
	
	if (strlen($page_title) > $max_title_length) $page_title = substr($page_title, 0, $max_title_length-3) . '...';
	
	$space = '';
	for ($i=1; $i < $page->level; $i++) {
		$space .= '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
	}
	#$title_link .= $space;
	$title_link .= '<div style="padding-left:' . (($page->level-1)*20) . 'px;">';
	
	if ($page->page_url == '/index.html') {
		$title_link .= '<img src="' . ConfigurationManager::get('DIR_WS_ADMIN_ASSETS_IMG') . 'icons/i_house.gif" style="margin-right:5px;" width="16" height="16" align="absmiddle" />';
	} else if ($page->is_section == 1) {
		$title_link .= '<img src="' . ConfigurationManager::get('DIR_WS_ADMIN_ASSETS_IMG') . 'icons/i_folder.gif" style="margin-right:5px;" width="16" height="16" align="absmiddle" />';
	} else {
		$title_link .= '<img src="' . ConfigurationManager::get('DIR_WS_ADMIN_ASSETS_IMG') . 'icons/i_page.gif" style="margin-right:5px;" width="16" height="16" align="absmiddle" />';
	}
	#$title_link .= '<a href="edit.html?pageid=' . $page->id . '">' . $page_title . '</a>';
	$title_link .= '<a href="' . substr(ConfigurationManager::get('DIR_WS_ADMIN_CONTENT'), 0, -1) . $page->page_url . '" title="Edit: ' . htmlentities($page->title) . '">' . $page_title . '</a>';
	
	$page->add_page = '';
	if ($page->is_section == 1) {
		$page->add_page .= '<a href="edit.html?parentid=' . $page->id . '" style="color:#999;" title="Add a sub page to &quot;' . htmlentities($page->title) . '&quot;"><img src="' . ConfigurationManager::get('DIR_WS_ADMIN_ASSETS_IMG') . 'pages/b_addpage.gif" width="72" height="20" border="0" align="absmiddle" /></a>';
	}
	
	$page->info = '';
	if (empty($page->meta_key) || empty($page->meta_desc)) $page->info = ' <a href="edit.html?pageid=' . $page->id . '" class="action" title="Edit page title / meta data"><img src="' . ConfigurationManager::get('DIR_WS_ADMIN_ASSETS_IMG') . 'icons/i_warning.gif" width="16" height="16" align="absmiddle" title="Warning - missing meta tags" /></a>';
	#$title_link .= ' [<a href="edit.html?pageid=' . $page->id . '" style="color:#999;" title="Edit page title, meta keywords/description, page template for &quot;' . htmlentities($page->title) . '&quot;">Meta</a>]';
	$title_link .= '</div>';
	
	$page->title_link = $title_link;
	$pages->add($page);
}


$dl_pages = &Page::getControlById('dl_pages');
$dl_pages->setData($pages);

?>