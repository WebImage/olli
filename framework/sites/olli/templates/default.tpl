<@Page masterPageFile="~/templates/shell.tpl">
<?php
	$img_path = ConfigurationManager::get('DIR_WS_ASSETS_IMG');
	if (Page::isSecure()) $img_path = str_replace('http://', 'https://', $img_path);
?>
<cms:Content placeHolderId="ph_shell_main">
	<div id="col1">
		<?php

		if ($membership = Membership::getUser()) {
				#if ($this->controller->user->isActiveOlliMember()) {
					?>
					<div class="left-nav-section">Welcome OLLI Member!</div>
					<?php
				#} else { 
					?>
					
					<p align="center"><a href="<?php echo ConfigurationManager::get('DIR_WS_HOME') ?>members/about/"><img src="<?php echo $img_path ?>tmpl/b_giftmembership.jpg" width="180" height="54" border="0" alt="Become an OLLI Member" /></a></p>
					
					<?php
				#}
				?>
				<div class="left-nav-section">
					<img src="<?php echo $img_path ?>tmpl/h_membersections.png" width="180" height="38" border="0" alt="Member Sections" /><br />
					<div class="left-nav-section-content">
						<div class="navlink"><img src="<?php echo $img_path ?>i_user.png" width="16" height="16" border="0" align="absmiddle" /> <a href="<?php echo ConfigurationManager::get('DIR_WS_HOME') ?>members/">Member Home</a></div>
						<?php /* <div class="navlink"><img src="<?php echo $img_path ?>i_podium.png" width="17" height="16" border="0" align="absmiddle" /> <a href="<?php echo ConfigurationManager::get('DIR_WS_HOME') ?>speakerSeries/">Speaker Series</a></div> */ ?>
						<?php /* <div class="navlink"><img src="<?php echo $img_path ?>i_newsletter.png" width="17" height="16" border="0" align="absmiddle" /> <a href="<?php echo ConfigurationManager::get('DIR_WS_HOME') ?>members/newsletter">Newsletter</a></div> */ ?>
						<?php /* <div class="navlink"><img src="<?php echo $img_path ?>i_cal.png" width="17" height="16" border="0" align="absmiddle" /> <a href="<?php echo ConfigurationManager::get('DIR_WS_HOME') ?>members/calendar">Events Calendar</a></div> */ ?>
						<?php /* <div class="navlink"><img src="<?php echo $img_path ?>i_resources.png" width="17" height="16" border="0" align="absmiddle" /> <a href="<?php echo ConfigurationManager::get('DIR_WS_HOME') ?>members/resources">Community Resources</a></div> */ ?>
						<?php /* <div class="navlink"><img src="<?php echo $img_path ?>i_article.png" width="17" height="16" border="0" align="absmiddle" /> <a href="<?php echo ConfigurationManager::get('DIR_WS_HOME') ?>members/links">Articles &amp; Links</a></div>*/ ?>
						<?php /* <div class="navlink"><img src="<?php echo $img_path ?>i_library.png" width="17" height="16" border="0" align="absmiddle" /> <a href="<?php echo ConfigurationManager::get('DIR_WS_HOME') ?>members/languageLibrary">Language Library</a></div> */ ?>
						<?php /* <div class="navlink"><img src="<?php echo $img_path ?>i_worldtheater.png" width="17" height="16" border="0" align="absmiddle" /> <a href="<?php echo ConfigurationManager::get('DIR_WS_HOME') ?>members/worldTheater">World Theater</a></div> */ ?>
						<div style="margin:10px 0;">
							<img src="<?php echo $img_path ?>i_logoff.png" width="17" height="16" border="0" align="absmiddle" /> <a href="<?php echo ConfigurationManager::get('DIR_WS_HOME') ?>login.html?logout=1" style="color:#444;">Log Off</a>
						</div>
					</div>
				</div>
				<?php
			
		} else {
			?>
			<div align="center">
			
				<div class="left-nav-section"><a href="<?php echo ConfigurationManager::get('DIR_WS_HOME') ?>members/about/"><img src="<?php echo $img_path ?>tmpl/b_becomemember.jpg" width="180" height="54" border="0" alt="Become an OLLI Member" /></a></div>
				<?php if (substr(PathManager::getCurrentUrl(), 0, 11) != '/login.html') { ?>
				<div class="left-nav-section">
					<img src="<?php echo $img_path ?>tmpl/h_login.png" width="180" height="38" border="0" alt="Returning OLLI Members" /><br />
					<div class="left-nav-section-content">
						<cms:Login />
                        <a href="/members/forgotusername.html">Forgot Username?</a><br />
                        <a href="/members/forgotpassword.html">Forgot Password?</a>
					</div>
				</div>
				<?php } ?>
			</div>
			<?php
		}
		?>
		<!--
		<div class="left-nav-section">
			<p><strong>Shopping Cart</strong><br />
			[ <a href="<?php echo ConfigurationManager::get('DIR_WS_HOME') ?>members/cart/"><strong>View Cart</strong></a> ]
			</p>
		</div>
		-->
	</div>
	
	<div id="col2">
		<cms:Notification />
		<cms:Error />
		<cms:EditableRegion id="ph_main" />
	</div>
	<br style="clear:both;" />
</cms:Content>
