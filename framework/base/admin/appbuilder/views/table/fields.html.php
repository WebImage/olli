<?php

if (Page::isPostBack()) {
	echo 'POSTING<br />';
} else {
	echo 'GETTING<br />';
}

?>