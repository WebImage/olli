<?php

$membership_id = Page::get('membershipid');

if ($membership_id) {
	Page::redirect('createnew.html?membershipid=' . $membership_id);
} else {
	Page::redirect('../index.html');
}

?>