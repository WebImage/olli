<?php
Page::addStylesheet(ConfigurationManager::get('DIR_WS_ADMIN_ASSETS_CSS') . 'default.css');
Page::addStylesheet(ConfigurationManager::get('DIR_WS_ADMIN_ASSETS_CSS') . 'menu.css');
?>
<!DOCTYPE html 
     PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
     "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html>
<head>
<?php echo Page::renderHeader(true); ?>
</head>
<body>

<div id="admin-site-container">
	<div id="admin-header">
		<div id="admin-logo"><img src="<?php echo ConfigurationManager::get('DIR_WS_ADMIN_ASSETS_IMG') ?>logo.gif" width="124" height="25" alt="AthenaCMS - Currently editing <?php echo ConfigurationManager::get('SITE_NAME') ?>" /></div>
		<cms:AdminNav />
		<br class="clear" />
	</div>
	
	<div id="admin-body-container">
		<div id="admin-body">
			<cms:Error />
			<cms:Notification />
			<cms:PlaceHolder id="ph_admin_main">
				<cms:BreadCrumb id="breadcrumb" betweenTemplate=" &gt; " class="breadcrumb" />
				<?php $title = Page::getTitle(); if (strlen($title) > 0) { ?><div class="header1"><?php echo Page::getTitle() ?></div><?php } ?>
				<?php
				if ($meta_description = Page::getMetaTag('description') && isset($meta_description) && strlen($meta_description) > 0) 
				echo '<div class="meta_description">' . $meta_description . '</div>';
				?>
			</cms:PlaceHolder>
		</div>
	</div>
	<div id="footerbottom"></div>
</div>
</body>
</html>