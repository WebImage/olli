<?php

/**
 * 01/27/2010	(Robert Jones) Modified file to take advantage of the fact that CWI_XML_Compile::compile() now throws errors
 */
 
$url_key = Page::get('key', 'introduction.login');

FrameworkManager::loadLibrary('xml.compile');

class HelpEntry {
	var $title;
	var $tocTitle;
	var $body;
	var $sectionId;
	var $sections = array(); // Array of HelpEntry
	var $depth = 0;
	function __construct($title, $toc_title, $section_id, $body, $sections, $depth=0) {
		$this->title = $title;
		$this->tocTitle = $toc_title;
		$this->sectionId = $section_id;
		$this->body = $body;
		$this->sections = $sections;
		$this->depth = $depth;
	}
}


function getSections($xml_structure, $level=1) {
	$entries = array();
	if ($sections = $xml_structure->getPath('Section')) {
		foreach($sections as $section) {
			$title		= $section->getParam('title');
			$toc_title	= $section->getParam('tocTitle', $title);
			$section_id	= $section->getParam('id');
			$enable		= $section->getParam('enable', 'yes');
			if ($enable == 'yes') {
				$body		= $section->getData('Body');
				$sections	= getSections($section, $level+1);
				$help_entry = new HelpEntry($title, $toc_title, $section_id, $body, $sections, $level);
				array_push($entries, $help_entry);
			}
		}
	}
	return $entries;
}
function buildTOC($xml_structure) {
	$help_doc_version = $xml_structure->getParam('version');
	$sections = getSections($xml_structure);
	$top_entry = new HelpEntry('AthenaWMS v.'.$help_doc_version, null, null, null, $sections);
	return $top_entry;
}

$contents = '';

$fp = fopen(dirname(__FILE__) . '/manual.xml', 'r');
while ($read = fread($fp, 1024)) {
	$contents .= $read;
}
$xml = CWI_XML_Compile::compile($contents);

/**
 * Build Table of Contents
 */
$xml_top = $xml->getPathSingle('/HelpManual');
$doc_version = $xml_top->getParam('version');

/*
$key_path = array();
$keys = explode('.', $url_key);
foreach($keys as $key) {
	$key_path[] = 'Section[@id='.$key.']';
}
$xml_search = implode('->', $key_path);
$xml_search_result = $xml_top->getPathSingle($xml_search);
*/

$table_of_contents = buildTOC($xml_top);
$content_table_of_contents = $table_of_contents;

function displayTOC($toc, $section_id_chain='') {
	$sections = $toc->sections;
	echo '<ul>';
	foreach($sections as $section) {
		echo '<li>';
		echo '<a href="#'.$section_id_chain.$section->sectionId .'">' . $section->tocTitle . '</a>';
		displayTOC($section, $section_id_chain.$section->sectionId.'.');
		echo '</li>';
	}
	echo '</ul>';
}
function displayContent($toc, $level=1, $section_id_chain='') {
	$sections = $toc->sections;
	
	foreach($sections as $section) {
		$tag = 'h' . $level;
		echo '<a name="'.$section_id_chain.$section->sectionId.'"></a>';
		echo '<'.$tag . '>' . $section->title . '</'.$tag.'>';
		
		#echo '<span style="font-style:italic;color:#ccc;">('.$section_id_chain.$section->sectionId . ')</span>';
		
		$body	= trim($section->body);

		$body	= str_replace("\t", '', $body);
		$body	= preg_replace('/<(ol|ul)>\r\n\t*/', '<$1>', $body);
		$body	= preg_replace('/\t*<li>/', '<li>', $body);
		$body	= preg_replace('/<\/li>\r\n\t*/', '</li>', $body);
		$body	= preg_replace("/(\r\n){2,}/", "\r\n", $body);
		$body	= implode('</p><p>', explode("\r\n", $body));
		$body	= str_replace('<instruction-steps>', '<div class="instruction-steps">', $body);
		$body	= str_replace('</instruction-steps>', '</div>', $body);
		echo '<p>' . $body . '</p>';
		if (!empty($section->body)) {
			echo '<p align="right"><a href="#top">Back to Top</a></p>';
		}
		displayContent($section, $level+1, $section_id_chain.$section->sectionId.'.');
	}

}
?>
<html>
<head>
<style type="text/css">
body { 
	background-color:#999;
	padding:0;
	margin:0;
	}
body, td {
	font-family:"Lucida Sans Unicode", "Lucida Grande", sans-serif;
	font-size:12px;
	color:#999;
	}
a { color:#09c; }
a:hover { text-decoration:none; color:#069; }
h1, h2, h3, h4, h5, h6 { font-family:"Palatino Linotype", "Book Antiqua", Palatino, serif; }
h1 { font-size:28px; color:#000; border-bottom:1px solid #000; padding-bottom:2px; }
h2 { font-size:24px; color:#09c; border-bottom:1px solid #09c; padding-bottom:2px; }
h3 { font-size:20px; color:#666; }
h4, h5{ font-size:15px; font-family:"Lucida Sans Unicode", "Lucida Grande", sans-serif; }
h5 { font-size:14px; color:#ccc; }

#toc, #contents {
	background-color:#fff;
}
#toc {
	/*position:absolute;top:10px;left:10px;width:250px;border:1px solid #ccc;
	padding:10px;*/
}
#toc h1 { font-size:18px; margin-bottom:5px;}
#toc ul {
	list-style:none;
	margin:0;
	padding:0;
}
#toc ul li { 
	font-size:12px;
	line-height:20px;
	}
#toc ul li ul { margin-left:20px; }
#contents {
	/*position:absolute;top:10px;left:270px;border:1px solid #ccc;width:750px;*/
	padding:30px;
}

#contents li {
	line-height:18px;
	}
</style>
</head>
<body>
<table cellspacing="8" cellpadding="10" border="0"><tr><td width="20%" valign="top" id="toc">
	<h1>Table of Contents</h1>
	<div style="background-color:#efefef;padding:5px;">
		<div style="background-color:#fafafa;padding:5px;border:1px solid #e0e0e0;">
		<?php echo displayTOC($table_of_contents); ?>
		</div>
	</div>
	<p>Doc Version <?php echo $doc_version; ?></p>
</td>
<td width="80%" valign="top" id="contents">
<?php echo displayContent($content_table_of_contents); ?></td>
</tr></table>
</body>
</html>