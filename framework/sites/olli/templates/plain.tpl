<?php
	$img_path = ConfigurationManager::get('DIR_WS_ASSETS_IMG');
	if (Page::isSecure()) $img_path = str_replace('http://', 'https://', $img_path);

	$css_path = ConfigurationManager::get('DIR_WS_ASSETS_CSS');
	if (Page::isSecure()) $css_path = str_replace('http://', 'https://', $css_path);

	$today = SessionManager::get('overridetoday', date('m/d/Y'));
	$display_today = date('m/d/Y', strtotime($today));
	$is_day_overidden = $display_today != date('m/d/Y');
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <!--<title>Osher Lifelong Learning Institute</title>-->
    <?php Page::addStylesheetToTop($css_path . 'default.css?updated=20230118'); ?>
    <?php if (Roles::isUserInRole('AdmBase')): ?>
    <?php Page::addStylesheetToTop('/assets/olli/js/jquery/jquery-ui.min.css'); ?>
    <?php Page::addStylesheetToTop('/assets/olli/js/jquery/jquery-ui.theme.css'); ?>
    <?php Page::addScript('/assets/olli/js/jquery/jquery-3.2.1.min.js'); ?>
    <?php Page::addScript('/assets/olli/js/jquery/jquery-ui.min.js'); ?>
    <?php endif; ?>
    <?php Page::addScript('/assets/olli/js/global.js'); ?>
    <?php echo Page::renderHeader(true); ?>
</head>

<body>
<div id="site">
    <div id="header" class="plain">
        <!-- <a href="/"><img src="/assets/olli/wms/bg_header.jpg?updated=20180808" width="800" height="181" border="0" alt="Osher Lifelong Learning Institute" /></a> -->
        <img src="<?= $img_path ?>tmpl/logo_csumb3.png" border="0" alt="CSUMB Logo" /></a>
    </div>
    <div id="body">
        <cms:Error/>
        <cms:Notification/>
        <cms:PlaceHolder id="ph_main" />

    </div>
</div>
<script type="text/javascript">

    var _gaq = _gaq || [];
    _gaq.push(['_setAccount', 'UA-4860091-4']);
    _gaq.push(['_trackPageview']);

    (function() {
        var ga = document.createElement('script'); ga.type = 'text/javascript'; ga.async = true;
        ga.src = ('https:' == document.location.protocol ? 'https://ssl' : 'http://www') + '.google-analytics.com/ga.js';
        var s = document.getElementsByTagName('script')[0]; s.parentNode.insertBefore(ga, s);
    })();

</script>
</body>
</html>
