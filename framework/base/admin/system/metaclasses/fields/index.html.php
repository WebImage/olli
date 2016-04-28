<?php

$metafield = Page::getStruct('metafield');

if (Page::isPostBack()) {
	
	// do nothing
	
}

Page::setStruct('metafield', $metafield);

?>