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
<?php Page::addStylesheetToTop($css_path . 'default.css?updated=20190311'); ?>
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
    <?php if (Roles::isUserInRole('AdmBase')): ?>
        <div style="padding:5px;">
            <div style="float:right"><a href="/admin/">Back to Admin</a> | <a href="/login.html?logout=true&returnpath=<?= urlencode(Page::getPath()) ?>">Log out</a></div>
            <form method="get">
                Override current date: <input type="text" id="overridetoday" name="overridetoday" value="<?php echo $display_today; ?>" size="14" /> (affects you only)
                <input type="submit" value="Update" />

                <script type="text/javascript">
                    $(document).ready(function() {
                        $('#overridetoday').datepicker();
                    });
                </script>
            </form>
        </div>
    <?php elseif ($is_day_overidden): ?>
        <div style="padding: 5px; background-color: #fff0f0; position: absolute; top: 0; left: 0; right: 0; text-align: center;">
            You are currently viewing the site as it will be displayed on <?= $display_today ?><br>
            Log back in as an admin to reset this date.
        </div>
    <?php endif; ?>

    <div id="header">
        <a href="/"><img src="/assets/olli/wms/bg_header.jpg?updated=20180808" width="800" height="181" border="0" alt="Osher Lifelong Learning Institute" /></a>
<!--		<div id="header-logos">-->
<!--			<div id="olli-logo"><a href="<cms:ConfigValue name="DIR_WS_HOME" />"><img src="--><?php //echo $img_path ?><!--tmpl/logo_olli3.png" width="114" height="108" border="0" alt="Osher Lifelong Learning Institute Logo" /></a></div>-->
<!--			<div id="csumb-logo"><a href="http://www.csumb.edu/" target="_blank"><img src="--><?php //echo $img_path ?><!--tmpl/logo_csumb3.png" border="0" alt="CSUMB Logo" /></a></div>-->
<!--		</div>-->
		<div id="nav">
			<ul>
				<li><cms:Link href="~/"><img src="<?php echo $img_path ?>tmpl/nav/b_home.png" width="69" height="30" alt="Home" border="0" /></cms:Link></li>
				<li><cms:Link href="~/courses/" ><img src="<?php echo $img_path ?>tmpl/nav/b_courseschedule.png" width="148" height="30" alt="Education" border="0" /></cms:Link></li>
				<li><cms:Link href="~/about/more-info.html"><img src="<?php echo $img_path ?>tmpl/nav/b_moreinfo.png" width="101" height="30" alt="More Info" border="0" /></cms:Link></li>
				<li><cms:Link href="~/news/"><img src="<?php echo $img_path ?>tmpl/nav/b_ollinews.png" width="100" height="30" alt="News" border="0" /></cms:Link></li>
				<li><cms:Link href="~/volunteers/"><img src="<?php echo $img_path ?>tmpl/nav/b_volunteers.png" width="159" height="30" alt="Volunteers &amp; Donors" border="0" /></cms:Link></li>
				<li><cms:Link href="~/about/directions.html"><img src="<?php echo $img_path ?>tmpl/nav/b_directions.png" width="99" height="30" alt="Directions" border="0" /></cms:Link></li>
				<li><cms:Link href="~/about/contact.html"><img src="<?php echo $img_path ?>tmpl/nav/b_contact.png" width="98" height="30" alt="Contact" border="0" /></cms:Link></li>
			</ul>
		</div>
	</div>
	<div id="body">
		<div align="right" style="margin-right:10px;">
			<a href="<?php echo ConfigurationManager::get('DIR_WS_HOME') ?>members/cart/"><img src="<?php echo $img_path ?>tmpl/b_viewshoppingcart.png" width="179" height="39" border="0" alt="View Shopping Cart" /></a>
		</div>
		<cms:PlaceHolder id="ph_shell_main" />
		
		<div id="footer">
			<cms:Link href="~/">Home</cms:Link> | 
			<cms:Link href="~/courses/">Course Schedule</cms:Link> | 
			<cms:Link href="~/news/">News</cms:Link> | 
			<cms:Link href="~/volunteers/">Volunteers &amp; Donors</cms:Link> | 
			<cms:Link href="~/members/cart/">Shopping Cart</cms:Link> | 
			<cms:Link href="~/about/directions.html">Directions</cms:Link>
		</div>
        <div id="created-by"><a href="https://www.corporatewebimage.com">E-Commerce and Website Design by Corporate Web Image, Inc.</a></div>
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
