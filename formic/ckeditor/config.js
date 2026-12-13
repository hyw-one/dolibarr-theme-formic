/*
Copyright (c) 2003-2010, CKSource - Frederico Knabben. All rights reserved.
For licensing, see LICENSE.html or http://ckeditor.com/license
*/

CKEDITOR.editorConfig = function( config )
{
	// Define changes to default configuration here.
	// http://docs.cksource.com/CKEditor_3.x/Developers_Guide
	// http://docs.cksource.com/ckeditor_api/symbols/CKEDITOR.config.html
	config.enterMode = CKEDITOR.ENTER_BR;
	//config.forceSimpleAmpersand = true;	// When you put a <img src="x?a=a&b=b"> into the textarea, and go into "source", then ckeditor change the & into &amp;. We don't want this. But this option does not fix this.
	//config.entities = false;			// When you put a <img src="x?a=a&b=b"> into the textarea, and go into "source", then ckeditor change the & into &amp;. We don't want this. But this option does not fix this.
	//config.entities_greek = false;
	config.resize_enabled = false;
	//config.resize_maxHeight = 3000;
	//config.resize_maxWidth = 3000;
	//config.height = '300px';
	//config.resize_dir = 'vertical';	// horizontal, vertical, both
	config.removePlugins = 'elementspath,save'; // this list is modified into DolEditor::Create()
	//config.extraPlugins = 'docprops,scayt,showprotected';
	config.removeDialogTabs = 'flash:advanced';	// config.removeDialogTabs = 'flash:advanced;image:Link';
	config.protectedSource.push( /<\?[\s\S]*?\?>/g );   // Prevent PHP Code to be formatted
	//config.menu_groups = 'clipboard,table,anchor,link,image';	// for context menu 'clipboard,form,tablecell,tablecellproperties,tablerow,tablecolumn,table,anchor,link,image,flash,checkbox,radio,textfield,hiddenfield,imagebutton,button,select,textarea'
	//config.language = 'de';
	//config.defaultLanguage = 'en';
	//config.contentsLanguage = 'fr';
	config.fullPage = false;	// Not a full html page string, just part of it
	config.dialog_backgroundCoverColor = 'rgb(255, 254, 253)';
	//config.contentsCss = '/css/mysitestyles.css';
	config.image_previewText=' ';	// Must no be empty
	//config.autoParagraph = false;
	//config.removeFormatTags = 'b,big,code,del,dfn,em,font,i,ins,kbd';		// See also rules on this.dataProcessor.writer.setRules
	//config.forcePasteAsPlainText = true;
	config.entities_latin = false;

	config.toolbar_Full =
	[
	    ['Templates','NewPage'],
	    ['Save'],
	    ['Maximize','Preview'],
	    ['PasteText','PasteFromWord','-','Print', 'SpellChecker', 'Scayt'],	// 'Cut','Copy','Paste','-', are useless, can be done with right click, even on smarpthone
	    ['Undo','Redo','-','Find','Replace','-','SelectAll','RemoveFormat'],
	    ['CreateDiv','ShowBlocks'],
	    ['Form', 'Checkbox', 'Radio', 'TextField', 'Textarea', 'Select', 'Button', 'ImageButton', 'HiddenField'],
	    ['Bold','Italic','Underline','Strike','Superscript'],				// 'Subscript'
	    ['NumberedList','BulletedList','-','Outdent','Indent','Blockquote'],
	    ['JustifyLeft','JustifyCenter','JustifyRight','JustifyBlock'],
	    ['BidiLtr', 'BidiRtl'],
	    ['Link','Unlink'],
	    ['Image','Table','HorizontalRule','SpecialChar'],
	    ['Styles','Format','Font','FontSize'],
	    ['TextColor','BGColor'],
	 	['Source']
	];

	// Used for mailing fields
	config.toolbar_dolibarr_mailings =
	[
	 	['Maximize','Preview'],
	 	['SpellChecker', 'Scayt'],
	 	['Find','Replace'],
	 	['CreateDiv','ShowBlocks'],
	    ['Format','Font','FontSize'],
	 	['Bold','Italic','Underline','Strike','-','TextColor','RemoveFormat'],
	 	['NumberedList','BulletedList','Outdent','Indent'],
	 	['JustifyLeft','JustifyCenter','JustifyRight','JustifyBlock'],
	 	['Link','Unlink','Image','Table','HorizontalRule','SpecialChar'],
	 	['Source']
	 ];

	// Used for notes fields
	config.toolbar_dolibarr_notes =
	[
	 	['Maximize'],
	 	['SpellChecker', 'Scayt'],		// 'Cut','Copy','Paste','-', are useless, can be done with right click, even on smarpthone
	 	['Find','Replace'],
	    ['Format','FontSize'],
	 	['Bold','Italic','Underline','Strike','-','TextColor','RemoveFormat'],
	 	['NumberedList','BulletedList','Outdent','Indent'],
	 	['JustifyLeft','JustifyCenter','JustifyRight','JustifyBlock'],
	    ['Link','Unlink','Image','Table','HorizontalRule','SpecialChar'],
	 	['Source']
	];

	// Used for details lines
	config.toolbar_dolibarr_details =
	[
	 	['Maximize'],
	 	['SpellChecker', 'Scayt'],		// 'Cut','Copy','Paste','-', are useless, can be done with right click, even on smarpthone
	    ['Format','FontSize'],
	    ['Bold','Italic','Underline','Strike','-','TextColor','RemoveFormat'],	// ,'Subscript','Superscript' useless
	 	['NumberedList','BulletedList','Outdent','Indent'],
	 	['JustifyLeft','JustifyCenter','JustifyRight','JustifyBlock'],
	    ['Link','Unlink','SpecialChar'],
	 	['Source']
	];

	// Used for mailing fields
	config.toolbar_dolibarr_readonly =
	[
		['Maximize'],
		['Find'],
		['Image'],
		['Source'],
		['SpecialChar'],
	];
};


// One owner per iframe. CKEditor rebuilds the editing document in source
// mode and creates shared dropdown panels lazily.
(function () {
	var editors = new Set();
	var observer;
	var media = window.matchMedia('(prefers-color-scheme: dark)');

	function syncDocument(doc, dark, url) {
		if (!doc || !doc.head) return;
		var link = doc.getElementById('formic-ckeditor-dark-contents');
		doc.documentElement.classList.toggle('formic-ckeditor-dark', dark);
		if (link && !dark) link.remove();
		if (!link && dark) {
			link = doc.createElement('link');
			link.id = 'formic-ckeditor-dark-contents';
			link.rel = 'stylesheet';
			link.href = url;
			doc.head.appendChild(link);
		}
	}

	function contentsUrl(editor) {
		var src = editor.config.customConfig || '/theme/formic/ckeditor/config.js';
		return new URL('dark-contents.css', new URL(src, document.baseURI)).href;
	}

	function darkMode() {
		return getComputedStyle(document.documentElement).colorScheme === 'dark';
	}

	function syncEditor(editor) {
		var dark = darkMode();
		editor.container.$.classList.toggle('formic-ckeditor-dark', dark);
		editor.config.dialog_backgroundCoverColor = dark ? 'rgb(0, 0, 0)' : 'rgb(255, 254, 253)';
		var doc = editor.document && editor.document.$;
		if (doc && doc !== document) syncDocument(doc, dark, contentsUrl(editor));
	}

	function syncPanel(frame) {
		var editor = editors.values().next().value;
		if (editor) syncDocument(frame.contentDocument, darkMode(), contentsUrl(editor));
	}

	function refresh() {
		editors.forEach(syncEditor);
		document.querySelectorAll('iframe.cke_panel_frame').forEach(syncPanel);
	}

	function panelLoaded(event) {
		if (event.target.matches && event.target.matches('iframe.cke_panel_frame')) syncPanel(event.target);
	}

	CKEDITOR.on('instanceReady', function (event) {
		var editor = event.editor;
		if (editors.size === 0) {
			if (media.addEventListener) media.addEventListener('change', refresh);
			else media.addListener(refresh);
			document.addEventListener('load', panelLoaded, true);
			observer = new MutationObserver(function (records) {
				records.forEach(function (record) {
					record.addedNodes.forEach(function (node) {
						if (node.nodeType !== 1) return;
						if (node.matches('iframe.cke_panel_frame')) syncPanel(node);
						else if (node.childElementCount) node.querySelectorAll('iframe.cke_panel_frame').forEach(syncPanel);
					});
				});
			});
			observer.observe(document.body, {childList: true, subtree: true});
		}
		editors.add(editor);
		syncEditor(editor);
		editor.on('contentDom', function () { syncEditor(editor); });
		editor.on('destroy', function () {
			editors.delete(editor);
			if (editors.size) return;
			observer.disconnect();
			document.removeEventListener('load', panelLoaded, true);
			if (media.removeEventListener) media.removeEventListener('change', refresh);
			else media.removeListener(refresh);
		});
	});
}());

/* Code to make links into CKEditor, in readonly, mode clickable */
CKEDITOR.on('instanceReady', function(event) {
	var editor = event.editor;
	if (editor.readOnly) {
	  var editable = editor.editable();
	  editable.attachListener(editable, 'click', function(evt) {
	    var target = evt.data.getTarget();
	    var anchor = target.getAscendant('a', true);
	    if (anchor) {
	      var href = anchor.getAttribute('href');
	      if (href) {
	        window.open(href, '_blank'); // Open link in a new tab/window
	      }
	    }
	  });
	}
});
