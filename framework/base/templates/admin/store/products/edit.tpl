<@Page templateId="admin-default">

<cms:Content placeHolderId="ph_page_actions" wrapClassId="page-actionbar">
	<cms:WrapOutput wrapClassId="page-actionbar-action"><a href="index.html"><img src="<?php echo ConfigurationManager::get('DIR_WS_ADMIN_ASSETS_IMG') ?>icons/i_back.gif" align="absmiddle" /> Back to Products</a></cms:WrapOutput>
</cms:Content>
	
<cms:Content placeHolderId="ph_admin_main">
	

	<table cellspacing="7" cellpadding="0" border="0" width="100%">
		<tr>
<?php if (strlen(Page::get('prodid')) > 0) { ?>
			<td class="panel-left" style="width:200px;" valign="top">
				<cms:WrapOutput wrapClassId="panel">
					<cms:WrapOutput wrapClassId="panel-header">
						<cms:WrapOutput wrapClassId="panel-title">Sections</cms:WrapOutput>
					</cms:WrapOutput>
					<cms:WrapOutput wrapClassId="panel-body">
						<cms:WrapOutput wrapClassId="panel-body-options">
							<ul>
<?php
$test = Page::getRequestedPath();

$found_url = '';
if (preg_match('#.*/(.+)\??.*#', $test, $matches)) {
	$found_url = $matches[1];
}

$links = array();
$prod_id = Page::get('prodid');

#$links[] = array('href'	=> 'overview.html',	'name'	=> 'Overview');

$links[] = array('href'	=>'edit.html',		'name'	=> 'Main');
$links[] = array('href'	=>'details.html',	'name'	=> 'Details');
$links[] = array('href'	=>'categories.html',	'name'	=> 'Categories');
$links[] = array('href'	=>'skus.html',		'name'	=> 'Skus');


#$links[] = array('href'	=>'crossselling.html',	'name'	=> 'Cross-Selling');
#$links[] = array('href'	=>'accessories.html',	'name'	=> 'Accessories');
#$links[] = array('href'	=>'pictures.html',	'name'	=> 'Pictures');
#$links[] = array('href'	=>'downloads.html',	'name'	=> 'Downloads');
#$links[] = array('href'	=>'reviews.html',	'name'	=> 'Reviews');

foreach($links as $link) {
	$class = ($link['href'] == $found_url) ? ' class="selected"':'';
	echo '<li' . $class . '><a href="' . $link['href'] . '?prodid=' . $prod_id . '">' . $link['name'] . '</a>';
}
?>
							</ul>
						</cms:WrapOutput>
					</cms:WrapOutput>
				</cms:WrapOutput>
			</td>
<?php } ?>
			<td class="panel-right" valign="top"><cms:PlaceHolder id="ph_product_main" /></td>
		</tr>
	</table>
</cms:Content>