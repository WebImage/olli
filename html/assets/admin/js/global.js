var DIR_WS_HOME = '/';

var editControlObject = null;
function strToSeoTag(url_to_use) {
	url_to_use = url_to_use.replace(/^the | is | of | a | am /ig, " ");
	url_to_use = url_to_use.replace("_", "-");
	url_to_use = url_to_use.toLowerCase();
	url_to_use = url_to_use.replace(/[^0-9a-zA-z \-]+/g, "");
	url_to_use = url_to_use.replace(/[ ]+/g, "-");
	url_to_use = url_to_use.replace(/^-+/g, ""); // Remove prepended dashes
	return url_to_use;
}

/*
function editControl(control_to_update, page_control_id, edit_mode) {
	var tm = new Date();
	var url = 'http://www.cwimage.com/cms/admin/getcontrolmode.html?pagecontrol=' + page_control_id + '&editmode='+edit_mode;
	url += '&controlid='+control_to_update;
	url += '&accesstime='+tm;
	editControlObject = control_to_update;
	getContentFromUrl(url, handleControlEdit);
}
*/

function handleControlEdit() {
	if(this.readyState == 4 && this.status == 200 && this.responseText != null) {
		var control = document.getElementById(editControlObject);
		editControlObject = null;
		control.outerHTML = this.responseText;
	}
}
function getContentFromUrl(url, handler) {
	// Handler: if(this.readyState == 4 && this.status == 200 && this.responseXML != null) {
	var client = new XMLHttpRequest();
	if (handler) client.onreadystatechange = handler;
	client.open("GET", url);
	client.setRequestHeader("Cache-Control", "no-cache");
	client.send();
}

var saveAndUpdateControlForm_replaceObj;
function saveAndUpdateControlForm(formId, replaceObj) {
	var formObj = document.getElementById(formId);
	var params = buildQueryString(formObj);
	var saveAndUpdateControlForm_replaceObj = document.getElementById(replaceObj);
	var url = 'http://www.cwimage.com/cms/admin/getcontrolmode.html';
	var client = new XMLHttpRequest();
	client.onreadystatechange = function() {
		if (this.readyState == 4 && this.status == 200) {
			//alert(this.responseText);
			//saveAndUpdateControlForm_replaceObj.outerHTML = this.responseText;
			//editControl(\''. $this->getOuterId() .'\', \'' . $this->getFormPageControlId() . '\', \'Default\');
			//editControl(saveAndUpdateControlForm_replaceObj.id, 'Default');
		}
	}
	client.open("POST", url, true);
	client.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
	client.setRequestHeader("Content-length", params.length);
	client.setRequestHeader("Connection", "close");
	client.setRequestHeader("Cache-Control", "no-cache");
	client.send(params);
	
/*
	var url = "get_data.php";
	var params = "lorem=ipsum&name=binny";
	http.open("POST", url, true);
	
	//Send the proper header information along with the request
	http.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
	http.setRequestHeader("Content-length", params.length);
	http.setRequestHeader("Connection", "close");
	
	http.onreadystatechange = function() {//Call a function when the state changes.
		if(http.readyState == 4 && http.status == 200) {
			alert(http.responseText);
		}
	}
	http.send(params);*/
}

function buildQueryString(formObject) {
	frm		= formObject
	var query	= "";
	for (e=0;e<frm.elements.length;e++) {
		if (frm.elements[e].name!='') {
			//query += (query=='') ? '?':'&';
			query += (query=='') ? '':'&';
			query += frm.elements[e].name + '=' + escape(frm.elements[e].value);
		}
	}
	
	return query;
}
function ControlContainer(container_id) {
	this.containerId = container_id;
	this.controls = new Array();
	this.obj = document.getElementById(container_id);
}
ControlContainer.prototype.getObj = function() { return this.obj; }

ControlContainer.prototype.addControl = function(control) {
	var count = this.controls.length;
	control.setOrder(count);
	control.setParent(this);
	this.controls[count] = control;
}

ControlContainer.prototype.moveUp = function(index) {
	
	// On screen shift
	var top_control = this.controls[index-1];
	var bottom_control = this.controls[index]; // Selected
	//alert(bottom_control.getPageControlId());return;
	top_control.order += 1;
	bottom_control.order -= 1;

	var top_object = document.getElementById(top_control.controlId);
	var bottom_object = document.getElementById(bottom_control.controlId);
	
	// Swap
	this.controls[index] = top_control;
	this.controls[index-1] = bottom_control;

	var parentDiv = bottom_object.parentNode;

	parentDiv.insertBefore(bottom_object, top_object);
	
	// Post db change
	var url = DIR_WS_HOME + 'admin/pagecontrols/changeorder.html?pagecontrolid=' + bottom_control.getPageControlId() +'&direction=up';
	//alert(url);return;
	/*var client = new XMLHttpRequest();
	client.control = this;
	client.open("GET", url);
	client.send();
	*/
	$.ajax({
	       type:"GET",
	       url:url
	       });

}
ControlContainer.prototype.moveDown = function(index) {

	// On screen shift	
	var top_control = this.controls[index];
	var bottom_control = this.controls[index+1]; // Selected
	//alert(top_control.getPageControlId());return;
	top_control.order += 1;
	bottom_control.order -= 1;

	var top_object = document.getElementById(top_control.controlId);
	var bottom_object = document.getElementById(bottom_control.controlId);
	
	// Swap
	this.controls[index+1] = top_control;
	this.controls[index] = bottom_control;

	var parentDiv = bottom_object.parentNode;

	parentDiv.insertBefore(bottom_object, top_object);
	
	// Post db change
	var url = DIR_WS_HOME + 'admin/pagecontrols/changeorder.html?pagecontrolid=' + top_control.getPageControlId() +'&direction=down';
	/*
	var client = new XMLHttpRequest();
	client.control = this;
	client.open("GET", url);
	client.send();
	*/
	$.ajax({
	       type:"GET",
	       url:url
	       });
}

function Control(control_id) {
	this.setControlId(control_id);
	this.formId = control_id + 'form';
	this.pageControlId;
}
Control.prototype.setPageControlId = function(page_control_id) { this.pageControlId = page_control_id; }
Control.prototype.getPageControlId = function() { return this.pageControlId; }

Control.prototype.setEditMode = function(edit_mode) { this.editMode = edit_mode; }
Control.prototype.getEditMode = function() { return this.editMode; }

Control.prototype.setControlId = function(control_id) { this.controlId = control_id; }
Control.prototype.getControlId = function() { return this.controlId; }

Control.prototype.copyControl = function() {
	alert('Copy page control: ' + this.getPageControlId());
	// DIR_WS_HOME + 'admin/pagecontrols/copytoclipboard
}

Control.prototype.setParent = function(parent) { this.parent = parent; }
Control.prototype.setOrder = function(order) { 	this.order = order; }
Control.prototype.getOrder = function() { return this.order; }
Control.prototype.moveUp = function() { if (this.order > 0) this.parent.moveUp(this.order); }
Control.prototype.moveDown = function() { if (this.order < (this.parent.controls.length-1)) this.parent.moveDown(this.order); }
Control.prototype.removePageControl = function() {
	var control = document.getElementById(this.getControlId());
	control.outerHTML = '';
//	alert('Remove Control: '+this.getPageControlId());

	var tm = new Date();
	var url = DIR_WS_HOME + 'admin/pagecontrols/remove.html?pagecontrolid=' + this.getPageControlId();

	/*
	var client = new XMLHttpRequest();
	client.control = this;
	client.open("GET", url);
	client.send();
	*/
	$.ajax({
	       type:"GET",
	       url:url
	       });
	
}

Control.prototype.openEditWindow = function() {
	//var open_window = window.open('', this.getControlId(), 'status=0,toolbar=0,menubar=0,resizable=1,width=800,height=480,location=0,titlebar=0,scrollbars=1');
	//window.setTimeout(50, open_window.document.body.innerHTML = 'Loading Content...');
	//open_window.window.location.replace(DIR_WS_HOME + 'admin/getcontrolmode.html?pagecontrol=' + this.getPageControlId() + '&editmode=Admin&windowmode=Full&htmlouterid=' + this.getControlId());
	var open_url = DIR_WS_HOME + 'admin/getcontrolmode.html?pagecontrol=' + this.getPageControlId() + '&editmode=Admin&windowmode=Full&htmlouterid=' + this.getControlId();
	window.open(open_url, this.getControlId(), 'status=0,toolbar=0,menubar=0,resizable=1,width=800,height=480,location=0,titlebar=0,scrollbars=1')
	//alert('admin/getcontrolmode.html?pagecontrol=' + this.getPageControlId() + '&editmode=Admin&windowmode=Full&htmlouterid=' + this.getControlId());
	//. '\', \'editControl\', \'status=0,toolbar=0,menubar=0,resizable=1,width=800,height=480,location=0,titlebar=0,scrollbars=1\')
}
Control.prototype.reloadControl = function() { this.changeEditMode(this.getEditMode()); }
Control.prototype.handleFormSubmitResponse = function(responseText) {
	this.changeEditMode('Default');
	//editControl(this.controlId, this.pageControlId, 'Default');
	//editControl(\''. $this->getOuterId() .'\', \'' . $this->getFormPageControlId() . '\', \'Admin\');
	//editControl(this.controlId, 'Default');
}


Control.prototype.changeEditMode = function(edit_mode) {
	var tm = new Date();
	var url = DIR_WS_HOME + 'admin/getcontrolmode.html?pagecontrol=' + this.getPageControlId() + '&editmode='+edit_mode;
	url += '&controlid='+this.getControlId();
	url += '&accesstime='+tm;
	

	var loading = document.getElementById(this.getControlId());
	var div = document.createElement('DIV');
	div.style.width = loading.offsetWidth;
	div.style.height = loading.offsetHeight;
	div.className = 'loading';
	div.innerHTML = 'Changing edit mode...';
	
	loading.innerHTML = div.outerHTML;
	//alert(loading.offsetWidth + 'x' + loading.offsetHeight);	
	var client = new XMLHttpRequest();
	client.control = this;
	client.onreadystatechange = function() {
		if (this.readyState == 4 && this.status == 200) {
			client.control.handleChangeEditMode(this.responseText);
		}
	}
	client.open("GET", url);
	client.setRequestHeader("Cache-Control", "no-cache");
	client.send();

}

Control.prototype.handleChangeEditMode = function(responseText) {
	var control = document.getElementById(this.getControlId());
	control.outerHTML = responseText;
}

Control.prototype.submitForm = function() {
	var formObj = document.getElementById(this.formId);
	var params = buildQueryString(formObj);
	
	var url = 'http://www.cwimage.com/cms/admin/getcontrolmode.html';
	client = new XMLHttpRequest();
	client.control = this;
	client.onreadystatechange = function() {
		if (this.readyState == 4 && this.status == 200) {
			client.control.handleFormSubmitResponse(this.responseText);
		}
	}
	client.open("POST", url, true);
	client.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
	client.setRequestHeader("Content-length", params.length);
	client.setRequestHeader("Connection", "close");
	client.setRequestHeader("Cache-Control", "no-cache");
	client.send(params);
	
	/*
	var formObj = document.getElementById(formId);
	var params = buildQueryString(formObj);
	var saveAndUpdateControlForm_replaceObj = document.getElementById(replaceObj);
	var url = 'http://www.cwimage.com/cms/admin/getcontrolmode.html';
	var client = new XMLHttpRequest();
	client.onreadystatechange = function() {
		if (this.readyState == 4 && this.status == 200) {
			//alert(this.responseText);
			//saveAndUpdateControlForm_replaceObj.outerHTML = this.responseText;
			//editControl(\''. $this->getOuterId() .'\', \'' . $this->getFormPageControlId() . '\', \'Default\');
			//editControl(saveAndUpdateControlForm_replaceObj.id, 'Default');
		}
	}
	client.open("POST", url, true);
	client.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
	client.setRequestHeader("Content-length", params.length);
	client.setRequestHeader("Connection", "close");
	client.setRequestHeader("Cache-Control", "no-cache");
	client.send(params);*/
}

/* Main Menu */
/*
var selected_menu = '';
function showRibbon(menu_key) {
	var ribbon_id = 'menu-ribbon-' + menu_key;
	var menu_id = 'menu-' + menu_key;
	if (menu_key != selected_menu) {
		if (selected_menu.length > 0) hideRibbon(selected_menu);
		$('#' + ribbon_id).fadeIn('fast');
		$('#' + menu_id).addClass('active');
		selected_menu = menu_key;
	} else {
		hideRibbon(menu_key, 'fade');
	}
}
function hideRibbon(menu_key, hide_type) {
	var ribbon_id = 'menu-ribbon-' + menu_key;
	var menu_id = 'menu-' + menu_key;
	
	if (hide_type == 'fade') {
		$('#' + ribbon_id).fadeOut();
	} else {
		$('#' + ribbon_id).hide();
	}
	$('#' + menu_id).removeClass('active');
	selected_menu = '';
}
*/
$(document).ready(function() {
			   /*
	$('.editableregionbody').sortable({
		connectWith: '.editableregionbody',
		items: '.editablecontrol',
		tolerance:'pointer',
		handle: '.handle'
	});*/
});