<@Page masterPageFile="~/templates/shell.tpl">
<cms:Content placeHolderId="ph_shell_main">
<div class="container">
    <?php if (Membership::getUser()): ?>
        <?php /* Welcome OLLI Member! */ ?>
    <?php endif ?>
    <div class="row">

        <div class="col3">
            <?php if (!ConfigurationManager::get('enabled', 'maintenance')): ?>
                <p><a href="/members/about/" class="full btn">About Membership</a></p>
                <p><a href="/courses/" class="full btn">Register for Courses</a></p>
                <p><a href="/donate/" class="full btn">Donate to OLLI</a></p>
            <?php endif ?>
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
