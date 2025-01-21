<?php
	$today = SessionManager::get('overridetoday', date('m/d/Y'));
	$display_today = date('m/d/Y', strtotime($today));
	$is_day_overidden = $display_today != date('m/d/Y');
    $membership = Membership::getUser();
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<!--<title>Osher Lifelong Learning Institute</title>-->

<?php Page::addStylesheetToTop('/assets/olli/css/default.css?updated=20250110'); ?>
    <?php if (Roles::isUserInRole('AdmBase')): ?>
        <?php Page::addStylesheetToTop('/assets/olli/js/jquery/jquery-ui.min.css'); ?>
        <?php Page::addStylesheetToTop('/assets/olli/js/jquery/jquery-ui.theme.css'); ?>
        <?php Page::addScript('/assets/olli/js/jquery/jquery-3.2.1.min.js'); ?>
        <?php Page::addScript('/assets/olli/js/jquery/jquery-ui.min.js'); ?>
    <?php endif; ?>
<?php Page::addScript('/assets/olli/js/global.js'); ?>
<?php echo Page::renderHeader(true); ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
<div id="site">
    <?php if (($alertMessage = ConfigurationManager::get('alert', 'maintenance')) && !empty($alertMessage)): ?>
    <div class="maintenance-alert">
        <?php echo htmlentities($alertMessage) ?>
    </div>
    <?php endif ?>
    <?php if (Roles::isUserInRole('AdmBase')): ?>
        <div id="admin-bar">
            <div class="container" style="padding:5px;">
                <div style="float:right"><a href="/admin/">Back to Admin</a></div>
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
        </div>
    <?php elseif ($is_day_overidden): ?>
        <div style="padding: 5px; background-color: #fff0f0; position: absolute; top: 0; left: 0; right: 0; text-align: center;">
            You are currently viewing the site as it will be displayed on <?= $display_today ?><br>
            Log back in as an admin to reset this date.
        </div>
    <?php endif; ?>

    <header id="header">
        <div class="flex container">
            <div id="header-logo">
                <a href="/"><img src="/assets/olli/img/tmpl/CSUMB_wordmark_color.png" id="logo"></a>
            </div>
            <div>
                <div id="brand">
                    <a href="/"><img src="/assets/olli/img/tmpl/logo_olli5.png"/></a>
                </div>
            </div>
        </div>
        <div id="nav">
            <div class="container">
                <ul>
                    <li><cms:Link href="~/courses/resources/">Course Information</cms:Link></li>
                    <li><cms:Link href="~/about/more-info.html">FAQ</cms:Link></li>
                    <li><cms:Link href="~/news/">OLLI News</cms:Link></li>
                    <li><cms:Link href="~/volunteers/">Volunteers &amp; Donors</cms:Link></li>
                    <li><cms:Link href="~/about/directions.html">Directions</cms:Link></li>
                    <li><cms:Link href="~/about/contact.html">Contact</cms:Link></li>
                    <?php if (!ConfigurationManager::get('enabled', 'maintenance')): ?>
                        <?php if ($membership): ?>
                        <li class="slide-right"><a href="/members/">Member Home</a></li>
                        <li><a href="/login.html?logout=1">Log Out</a></li>
                        <?php else: ?>
                        <li class="slide-right">
                            <?php if (ConfigurationManager::get('show_register_button', 'navigation')): ?>
                            <a href="/register.html">Register</a>
                            <?php endif ?>
                            &nbsp;
                            <a href="/login/?returnpath=<?= urlencode(PathManager::getPath()) ?>">Login</a>
                        </li>
                        <?php endif ?>
                    <?php endif ?>
                </ul>
            </div>
        </div>
    </header>
	<div id="body">
        <?php if (!ConfigurationManager::get('enabled', 'maintenance')): ?>
        <div class="container">
            <div class="text-right">
                <div class="cart-hanger">
                    <a href="/members/cart/" class="cart btn">View Shopping Cart</a>
                </div>
            </div>
        </div>
        <?php endif ?>
		<cms:PlaceHolder id="ph_shell_main" />

		<div id="footer">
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
