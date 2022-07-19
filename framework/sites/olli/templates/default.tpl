<@Page masterPageFile="~/templates/shell.tpl">
<cms:Content placeHolderId="ph_shell_main">
<div class="container">
    <?php if (Membership::getUser()): ?>
        Welcome OLLI Member!
    <?php endif ?>
    <div class="row">
        <div class="col3">
            <p><a href="/members/about/" class="btn">Become an OLLI Member</a></p>
        </div>
	
        <div class="col9">
            <cms:Notification />
            <cms:Error />
            <cms:EditableRegion id="ph_main" />
        </div>
    </div>
	<br style="clear:both;" />
</div>
</cms:Content>
