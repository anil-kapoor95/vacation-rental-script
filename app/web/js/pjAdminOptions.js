var jQuery_1_8_2 = jQuery_1_8_2 || $.noConflict();
(function ($, undefined) {
	$(function () {
		"use strict";
		var validate = ($.fn.validate !== undefined),
        	multilang = ($.fn.multilang !== undefined),
        	$document = $(document),
        	$frmOptConfirmation = $("#frmOptConfirmation"),
			$frmUpdateOptions = $('#frmUpdateOptions'),
			$frmMapSettings = $('#frmMapSettings'),
			$frmNotifications = $('#frmNotifications'),
			$frmReminder = $('#frmReminder'),			
			$tabs = $("#tabs"),
			locale_id = null,
			datagrid = ($.fn.datagrid !== undefined),
			tabs = ($.fn.tabs !== undefined);

		if (multilang && 'pjBaseLocale' in window) {
			
			$(".multilang").multilang({
				langs: pjBaseLocale.langs,
				flagPath: pjBaseLocale.flagPath,
				tooltip: "",
				select: function (event, ui) {
					locale_id = ui.index;
				}
			});
		}
		
		function myTinyMceDestroy() {
			
			if (window.tinymce === undefined) {
				return;
			}
			
			var iCnt = tinymce.editors.length;
			
			if (!iCnt) {
				return;
			}
			
			for (var i = 0; i < iCnt; i++) {
				tinymce.remove(tinymce.editors[i]);
			}
		}
		
		function myTinyMceInit(pSelector) {
			
			if (window.tinymce === undefined) {
				return;
			}
			
			tinymce.init({
				relative_urls : false,
				remove_script_host : false,
				convert_urls : true,
				browser_spellcheck : true,
			    contextmenu: false,
			    selector: pSelector,
			    theme: "modern",
			    height: 480,
			    plugins: [
			         "advlist autolink link image lists charmap print preview hr anchor pagebreak",
			         "searchreplace wordcount visualblocks visualchars code fullscreen insertdatetime media nonbreaking",
			         "save table contextmenu directionality emoticons template paste textcolor"
			    ],
			    toolbar: "insertfile undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image | print preview media fullpage | forecolor backcolor emoticons",
			    image_advtab: true,
			    menubar: "file edit insert view table tools",
			    setup: function (editor) {
			    	editor.on('change', function (e) {
			    		editor.editorManager.triggerSave();
			    	});
			    }
			});
		}
		
		if ($('.mceEditor').length > 0) {
			myTinyMceDestroy.call(null);
			myTinyMceInit.call(null, 'textarea.mceEditor');
        }

        if (multilang && 'pjCmsLocale' in window) {
			$(".multilang").multilang({
				langs: pjCmsLocale.langs,
				flagPath: pjCmsLocale.flagPath,
				tooltip: "",
				select: function (event, ui) {
					$("input[name='locale_id']").val(ui.index);
				}
			});
		}
		
		if($(".field-int").length > 0)
        {
            $(".field-int").TouchSpin({
                verticalbuttons: true,
                buttondown_class: 'btn btn-white',
                buttonup_class: 'btn btn-white',
                max: 4294967295
            });
        }
		if($(".decimal").length > 0)
		{
			$(".decimal").keyup(function(){
				var $this = $(this);
				var value = $this.val();
				if(value.indexOf(".") >= 0)
				{
					var number = ($this.val().split('.'));
				    if (number[1].length > 2)
				    {
				        var salary = parseFloat($this.val());
				        $this.val( salary.toFixed(2));
				    }
				}
			   
			});
		}
		if($("#tblPrices").length > 0)
		{
			$("#tblPrices").find(".smallint").TouchSpin({
				min: 0,
				max: 65535,
				step: 1,
				verticalbuttons: true,
	            buttondown_class: 'btn btn-white',
	            buttonup_class: 'btn btn-white'
	        });
		}
		if ($frmUpdateOptions.length > 0) {
			$frmUpdateOptions.validate({
				
			});
		}
		if($frmMapSettings.length > 0)
		{
			var map, marker,
				$form = $frmMapSettings,
				$lat = $form.find("input[name='value-string-o_default_map_lat']"),
				$lng = $form.find("input[name='value-string-o_default_map_lng']"),
				$zoom = $form.find("input[name='value-int-o_default_map_zoom']"),
				myLat = parseFloat($lat.val()),
				myLng = parseFloat($lng.val()),
				myZoom = parseInt($zoom.val(), 10),
				input = $('input[name="value-string-o_default_map_address"]').get(0),         
		    	autocomplete = new google.maps.places.Autocomplete(input, {
		    		types: ["geocode"]
		    	});
			if ($form.length) {
				$form.on("keypress", function(e) {
					var code = e.keyCode || e.which; 
					if (code == 13) {
						var $focused = $(':focus');
						if ($focused.length && $focused.attr('name') === 'value-string-o_default_map_address') {
							if (e && e.preventDefault) {
								e.preventDefault();
							}
							return false;
						}
					}
				});
			}
			google.maps.event.addListener(autocomplete, 'place_changed', function() {
		    	var place = autocomplete.getPlace();
		    	
		    	$lat.val(place.geometry.location.lat());
		    	$lng.val(place.geometry.location.lng());
		    	
		    	myLat = parseFloat($lat.val()),
				myLng = parseFloat($lng.val()),
				
		    	pjDrawSearchInit();
		    });

			pjDrawSearchInit();
		}
		function pjDrawSearchInit() {
			var mapOptions = {
				zoom: myZoom,
	            center: new google.maps.LatLng(myLat, myLng),
	            mapTypeId: google.maps.MapTypeId.ROADMAP
			};
			map = new google.maps.Map(document.getElementById("drawSearchCanvas"), mapOptions);
			
			marker = new google.maps.Marker({
				map: map,
				draggable: true,
				position: new google.maps.LatLng(myLat, myLng)
			});
			
			google.maps.event.addListener(marker, "dragend", function () {
				var point = marker.getPosition();
				map.panTo(point);
				$lat.val(point.lat().toFixed(6));
				$lng.val(point.lng().toFixed(6));
			});
			
			google.maps.event.addListener(map, "zoom_changed", function () {
				$zoom.val(map.getZoom());
			});
		}
		
		// ---------------------------------------------------------------------
		function notificationsGetMetaData() {
			var $box = $("#boxNotificationsMetaData");
			if (!$box.length) {
				return;
			}
			
			// show preloader
			$box.empty().addClass("ibox-content-notification");
			
			$('<div class="ibox-content-overlay"></div> \
				<div class="sk-spinner sk-spinner-double-bounce"> \
					<div class="sk-double-bounce1"></div> \
					<div class="sk-double-bounce2"></div> \
				</div>').appendTo($box);
			
			$box.find(".ibox-content-overlay, .sk-spinner").show();

			var search = window.location.search,
				variant = search.match(/&?variant=(\w+)/),
				transport = search.match(/&?transport=(\w+)/),
				params = {
					recipient: $('input[name="recipient"]:checked').val()
				};
			
			if (variant !== null && transport !== null) {
				params.variant = variant[1];
				params.transport = transport[1];
			}
			
			$.get("index.php?controller=pjAdminOptions&action=pjActionNotificationsGetMetaData", params).done(function (data) {
				
				$box.html(data);
				
				if (variant !== null && transport !== null) {
					$box.find(['#variant', transport[1], variant[1]].join("_")).trigger("change");
				} else {
					$box.find('input[name="variant"]:first').trigger("change");
				}
				
			});
		}
		
		function notificationsGetContent() {
			var $box = $("#boxNotificationsContent");
			if (!$box.length) {
				return;
			}
			
			// show preloader
			$box.empty().addClass("ibox-content-notification");
			
			$('<div class="ibox-content-overlay"></div> \
				<div class="sk-spinner sk-spinner-double-bounce"> \
					<div class="sk-double-bounce1"></div> \
					<div class="sk-double-bounce2"></div> \
				</div>').appendTo($box);
			
			$box.find(".ibox-content-overlay, .sk-spinner").show();
			
			var $checked = $('input[name="variant"]:checked');
			
			$.get("index.php?controller=pjAdminOptions&action=pjActionNotificationsGetContent", {
				recipient: $('input[name="recipient"]:checked').val(),
				variant: $checked.val(),
				transport: $checked.data("transport")
			}).done(function (data) {
				
				$box.html(data);
				
				myTinyMceDestroy.call(null);
				myTinyMceInit.call(null, 'textarea.mceEditor');
				
				var index = $(".pj-form-langbar-item.btn-primary").data("index");
				if (index !== undefined) {
					$box.find('.pj-multilang-wrap[data-index!="' + index + '"]').hide();
					$box.find('.pj-multilang-wrap[data-index="' + index + '"]').show();
				}
				
				$('.notifyTokens').hide();
				if($checked.val() == 'new_property')
				{
					$('.propertyTokens').show();
				}else if($checked.val() == 'new_user' || $checked.val() == 'password_reminder' || $checked.val() == 'welcome_msg'){
					$('.ownerTokens').show();
				}else if($checked.val() == 'property_payment' ){
					$('.propertyPaymentTokens').show();
				}else{
					$('.reservationTokens').show();
				}
			});
		}
		
		function notificationsSetContent(toggle) {
			
			var $box = $("#boxNotificationsContent");
			if (!$box.length) {
				return;
			}
			
			// show preloader
			$box.addClass("notification-box");
			
			$('<div class="ibox-content-overlay"></div> \
				<div class="sk-spinner sk-spinner-double-bounce"> \
					<div class="sk-double-bounce1"></div> \
					<div class="sk-double-bounce2"></div> \
				</div>').appendTo($box);
			
			$box.find(".ibox-content-overlay, .sk-spinner").show();
			
			var postData,
				$form = $box.find("form");
			
			if (toggle) {
				postData = $.param({
					is_active: ($form.find("#is_active").is(":checked") ? 1 : 0),
					id: $form.find('input[name="id"]').val()
				});
			} else {
				postData = $form.serialize();
				postData = postData.replace(/&?is_active=(\w+)?/, "");
				
				var l = Ladda.create($form.find(":submit").get(0));
				l.start();
			}
			
			$.post("index.php?controller=pjAdminOptions&action=pjActionNotificationsSetContent", postData).done(function (data) {
				
				if (data && data.status && data.status === "OK") {
					
					notificationsGetMetaData.call(null);
					
				}
				
			});
		}
		
		$("#boxNotificationsWrapper").on("change", 'input[name="recipient"]', function () {
			
			var search = window.location.search,
				recipient = search.match(/&?recipient=(\w+)/),
				variant = search.match(/&?variant=(\w+)/),
				transport = search.match(/&?transport=(\w+)/);
			
			var arr = [];
			arr.push("index.php?controller=pjAdminOptions&action=pjActionNotifications&recipient=");
			arr.push(this.value);
			
			if (recipient !== null && recipient[1] === this.value) {
				if (variant !== null && transport !== null) {
					arr.push("&transport=");
					arr.push(transport[1]);
					arr.push("&variant=");
					arr.push(variant[1]);
				}
			}
			
			var url = arr.join("");
			history.pushState({
				url: url,
				title: null
			}, null, url);
			notificationsGetMetaData.call(null);
			
		}).on("change", 'input[name="variant"]', function () {
			
			var $this = $(this);
			
			var url = ["index.php?controller=pjAdminOptions&action=pjActionNotifications&recipient=", $('input[name="recipient"]:checked').val(), "&transport=", $this.data("transport"), "&variant=", $this.val()].join("");
			history.pushState({
				url: url,
				title: null
			}, null, url);
			
			notificationsGetContent.call(null);
			
		}).on("change", '#is_active', function () {
			
			notificationsSetContent.call(null, true);
			
			var $this = $(this),
				$hidden = $this.closest("form").find(".notification-area");
			
			if ($this.is(":checked")) {
				$hidden.removeClass("hidden");
			} else {
				$hidden.addClass("hidden");
			}
			
		}).on("submit", "form", function (e) {
			e.preventDefault();
			
			notificationsSetContent.call(null, false);
			
			return false;
		});
		
		$('input[name="recipient"]:checked').trigger("change");
		
		$(window).on("popstate", function (e) {
			var state = e.originalEvent.state;
			if (state !== null) {
				//load
			} else {
				//empty
			}
		});
		// ---------------------------------------------------------------------

		if ($frmNotifications.length && validate) {
			$frmNotifications.validate();

			changeEmailBox();
		}

		if ($frmReminder.length && validate) {
			$frmReminder.validate();

			changeReminderBox();
		}
		
        function changeEmailBox()
		{
		    var tab_id = $('.nav-tabs .active a').attr('href').substring(1),
                id = $('#' + tab_id + '_email_notify').val();
			$('#' + tab_id).find('.boxEmail').hide();
			var activeSwitch = $('#switch_' + id);
			if(activeSwitch.length)
            {
                if(activeSwitch.is(':checked'))
                {
                    $('.boxEmail-' + id).show();
                }
                else
                {
                    activeSwitch.closest('.boxEmail-' + id).show();
                }
            }
		}
		
		function changeReminderBox()
		{
		    var activeSwitch = $('#switch_o_reminder_email_enable');
			$('.boxReminder').toggle(activeSwitch.length && activeSwitch.is(':checked'));
			
			var smsSwitch = $('#switch_o_reminder_sms_enable');
			$('.boxReminderSms').toggle(smsSwitch.length && smsSwitch.is(':checked'));
		}

		function reDrawCode() {
			var code = $("#hidden_code").text(),
				locale = $("select[name='install_locale']").length ? $("select[name='install_locale']").find("option:selected").val() : '';
			locale = parseInt(locale.length, 10) > 0 ? "&pjLang=" + locale : "";
						
			$("#install_code").val(code.replace(/&action=pjActionLoadJS/g, function(match) {
	            return ["&action=pjActionLoad", locale].join("");
	        }));
		}
		
		$document.on("focus", ".textarea_install", function (e) {
			var $this = $(this);
			$this.select();
			$this.mouseup(function() {
				$this.unbind("mouseup");
				return false;
			});
		}).on("keyup", "#uri_page", function (e) {
			var tmpl = $("#hidden_htaccess").text(),
				tmpl_remote = $("#hidden_htaccess_remote").text(),
				index = this.value.indexOf("?");
			$("#install_htaccess").text(tmpl.replace('::URI_PAGE::', index >= 0 ? this.value.substring(0, index) : this.value));
			$("#install_htaccess_remote").text(tmpl_remote.replace('::URI_PAGE::', index >= 0 ? this.value.substring(0, index) : this.value));
		}).on("change", "#email_notify", function (e) {
			var value = $(this).val();
			$('.notifyBox').hide();
			$('#' + value + 'Box').show();
		}).on( 'change', '.onoffswitch-checkbox', function (e) {
			var name = $(this).attr('name');
			if(name == 'o_allow_add_property' || name == 'o_is_active_owner')
			{
				if($(this).is(':checked'))
				{
					$('input[name="value-enum-'+name+'"]').val('Yes|No::Yes');
				}else{
					$('input[name="value-enum-'+name+'"]').val('Yes|No::No');
				}	
			}else{
				if($(this).is(':checked'))
				{
					$('input[name="value-enum-'+name+'"]').val('1|0::1');
				}else{
					$('input[name="value-enum-'+name+'"]').val('1|0::0');
				}
			}
			if($frmNotifications.length > 0) {
                changeEmailBox();
            } else if($frmReminder.length > 0) {
                changeReminderBox();
            }
		}).on("click", ".btnAddPeriod", function () {
			var $c = $("#tblPeriodClone tbody").clone(),
				r = $c.html().replace(/\{INDEX\}/g, 'new_' + Math.ceil(Math.random() * 99999));
			var $form = $(this).closest("form");
			$form.find("table").find("tbody").append(r);
			$form.find(".smallint").TouchSpin({
				min: 0,
				max: 65535,
				step: 1,
				verticalbuttons: true,
	            buttondown_class: 'btn btn-white',
	            buttonup_class: 'btn btn-white'
	        });
		}).on("click", ".btnRemovePeriod", function (e) {
			if (e && e.preventDefault) {
				e.preventDefault();
			}
			var $tr = $(this).closest("tr");
			$tr.css("backgroundColor", "#FFB4B4").fadeOut("slow", function () {
				$tr.remove();
			});			
			return false;
		}).on("click", ".btnDeletePeriod", function (e) {
			if (e && e.preventDefault) {
				e.preventDefault();
			}
			var $tr = $(this).closest("tr");
			var pid = $(this).attr('data-id');
			swal({
				title: myLabel.alert_del_period_title,
				text: myLabel.alert_del_period_text,
				type: "warning",
				showCancelButton: true,
				confirmButtonColor: "#DD6B55",
				confirmButtonText: myLabel.btn_delete,
				cancelButtonText: myLabel.btn_cancel,
				closeOnConfirm: false,
				showLoaderOnConfirm: true
			}, function () {
				$.post('index.php?controller=pjAdminOptions&action=pjActionDeletePeriod', {id: pid}).done(function (data) {
					if (!(data && data.status)) {
						
					}
					switch (data.status) {
					case "OK":
						swal.close();
						$tr.css("backgroundColor", "#FFB4B4").fadeOut("slow", function () {
							$tr.remove();
						});
						break;
					}
				});
			});
			return false;
		}).on("change", "select.install_locale[data-area='#areaListings'], input[name='install_hide'][data-area='#areaListings']", function (e) {
			
			phpDrawCode.call(null);
			if($(this).attr('data-area') == '#areaListings')
            {
            	var select_locale = $("select.install_locale[data-area='#areaListings']").length ? $("select.install_locale[data-area='#areaListings']").find("option:selected").val() : '';
            	var $form = $(this).closest('form');
    			if(parseInt(select_locale.length, 10) > 0)
    			{
    				$form.find('.pj-multilang-wrap').hide();
    				$form.find('.pj-multilang-wrap').each(function(){
    					if(parseInt(select_locale, 10) == parseInt($(this).attr('data-index'), 10))
    					{
    						$(this).show();
    					}
    				});
    			}	
            }
		}).on("change", "select.install_locale[data-area='#areaSearch'], input[name='install_hide'][data-area='#areaSearch']", function (e) {
			
			phpSearchDrawCode.call(null);
		}).on("change", "select.install_locale[data-area='#areaFeatured'], input[name='install_hide'][data-area='#areaFeatured']", function (e) {
			
			phpFeaturedDrawCode.call(null);
		}).on("change", "input[name='integrate_search_form']", function (e) {
			if($(this).is(':checked'))
			{
				$('#featured_ob_start').val("<?php\nob_start();\n$VRL_SearchForm = true;\n?>");
			}else{
				$('#featured_ob_start').val("<?php\nob_start();\n?>");
			}
			return false;
		});
		
		var $topMenu = $("#page-wrapper").children(".row.border-bottom"),
			$iframe = $("#iframeEditor"),
			$body = $("body"),
			$window = $(window);
	
		function resizeIframe() {
			if (!$iframe.length) {
				return;
			}
	
			$iframe.height($window.height() - $topMenu.outerHeight());
		}
	
		if ($iframe.length) {
	
			$iframe.on('load', function () {
			    var body = this.contentWindow.document.body;
			    if (body.getAttribute('data-editor'))
	            {
	                var script = document.createElement('script');
	                script.type = 'text/javascript';
	                script.async = true;
	                script.src = body.getAttribute('data-editor');
	                window.setTimeout(function () {
	                    body.appendChild(script);
	                }, 1200);
	            }
	
				var head = this.contentWindow.document.getElementsByTagName('head')[0],
					style = document.createElement('link');
				style.rel = 'stylesheet';
				style.href = 'third-party/font_awesome/4.7.0/css/font-awesome.min.css';
				head.appendChild(style);
			});
	
			$body.addClass("page-editor");
			resizeIframe.call(null);
	
			$window.on("resize", function () {
				resizeIframe.call(null);
			});
		}
	
		$(document).on('click', '.device-view', function (e) {
			e.preventDefault();
	
			var $this = $(this),
				device = $this.data('device'),
				orientation = $this.data('orientation'),
				$device = $('#iframeDevice'),
				$holder = $('#iframeHolder');
	
			$this.closest('.row').find('.device-view.active').removeClass('active').end().end().addClass('active');
	
			switch (device) {
			case 'desktop':
				$device.addClass('hidden');
				$iframe.insertBefore($device);
				$body.addClass('page-editor');
				$window.trigger('resize');
				break;
			case 'tablet':
			case 'phone':
				$iframe.appendTo($holder);
				$holder.removeClass().addClass(device + '-view-' + orientation);
				$device.removeClass('hidden');
				$body.removeClass('page-editor');
				$('#device_title').html($(['#', device, '_', orientation].join('')).html());
				$('#device_info').html($(['#', device, '_', orientation, '_info'].join('')).html());
				break;
			}
	
			return false;
		}).on('click', '[data-theme]', function (e) {
		    e.preventDefault();
		    
		    var $this = $(this);
		    
		    $.post("index.php?controller=pjAdminOptions&action=pjActionUpdateTheme", {
		    	theme: $this.data("index")
		    }).done(function (data) {
		    	if (data && data.status && data.status === "OK") {
		    		$this.closest(".dropdown-menu").find(".thumbnail").removeClass("active");
		    		$this.addClass("active");
		    	}
		    });
	
		    var $link = $(".open-new-window");
		    if ($link.length) {
		    	$link.attr("href", $link.attr("href").replace(/(&?theme=)theme\d+/, '$1' + $this.data("index")));
		    }
			$iframe.attr('src', $this.attr('href'));
		}).on("change", "select[name='js_install_locale'], input[name='js_install_hide']", function(e) {
            reDrawCode.call(null);
            if($(this).attr('name') == 'js_install_locale')
            {
            	var select_locale = $("select[name='js_install_locale']").length ? $("select[name='js_install_locale']").find("option:selected").val() : '';
            	var $form = $(this).closest('form');
    			if(parseInt(select_locale.length, 10) > 0)
    			{
    				$form.find('.pj-multilang-wrap').hide();
    				$form.find('.pj-multilang-wrap').each(function(){
    					if(parseInt(select_locale, 10) == parseInt($(this).attr('data-index'), 10))
    					{
    						$(this).show();
    					}
    				});
    			}	
            }
		}).on("change", "select[name='js_install_featured_locale'], input[name='js_install_featured_hide'], input[name='js_integrate_search_form']", function(e) {
            reDrawFeaturedCode.call(null);
		}).on("change", "select[name='js_install_search_locale'], input[name='js_install_search_hide']", function(e) {
			reDrawSearchCode.call(null);
		}).on("change", ".number", function (e) {
			var val = parseFloat(this.value);
		    if (!isNaN(val)) {
		    	this.value = val.toFixed(2);
		    	if (parseFloat(this.value) >= 99999999999999.99) {
			    	this.value = '99999999999999.99';
			    	swal({
		    			title: "",
						text: myLabel.valid_price_msg,
						type: "warning",
						confirmButtonColor: "#DD6B55",
						confirmButtonText: "OK",
						closeOnConfirm: false,
						showLoaderOnConfirm: false
					}, function () {
						swal.close();
					});
			    }
		    }
		});
		if($('#boxListings').length > 0)
		{
			phpDrawCode();
			phpSearchDrawCode();
			phpFeaturedDrawCode();
		}
		function phpDrawCode()
		{
			var $locale_selector = $('select[name="locale"][data-area="#areaListings"]');
			var $hide_selector = $('input[name="install_hide"][data-area="#areaListings"]');
			
			var loc = $locale_selector.find("option:selected").val();
			var new_code = $( $locale_selector.data("box") ).text();
			if (loc.length > 0) {
				new_code = new_code.replace(/{LOCALE_START}/g, '\n$VRL_Locale = ' + loc + ';\n').replace(/{LOCALE_END}/, '\n');
			} else {
				new_code = new_code.replace(/{LOCALE_START}/g, ' ').replace(/{LOCALE_END}/, ' ');
			}
			if($hide_selector.length > 0)
			{
				if($hide_selector.is(':checked'))
				{
					if (loc.length > 0) {
						new_code = new_code.replace(/{HIDE_START}/g, '$VRL_Hide = true;\n');	
					}else{
						new_code = new_code.replace(/{HIDE_START}/g, '\n$VRL_Hide = true;\n');
					}
				}else{
					new_code = new_code.replace(/{HIDE_START}/g, ' ');
				}
			}else{
				new_code = new_code.replace(/{HIDE_START}/g, ' ');
			}
			$( $locale_selector.data("area") ).text(new_code);
		}
		function phpSearchDrawCode()
		{
			var $locale_selector = $('select[name="locale"][data-area="#areaSearch"]');
			var $hide_selector = $('input[name="install_hide"][data-area="#areaSearch"]');
			
			var loc = $locale_selector.find("option:selected").val();
			var new_code = $( $locale_selector.data("box") ).text();
			if (loc.length > 0) {
				new_code = new_code.replace(/{LOCALE_START}/g, '\n$VRL_Locale = ' + loc + ';\n').replace(/{LOCALE_END}/, '\n');
			} else {
				new_code = new_code.replace(/{LOCALE_START}/g, ' ').replace(/{LOCALE_END}/, ' ');
			}
			if($hide_selector.length > 0)
			{
				if($hide_selector.is(':checked'))
				{
					if (loc.length > 0) {
						new_code = new_code.replace(/{HIDE_START}/g, '$VRL_Hide = true;\n');	
					}else{
						new_code = new_code.replace(/{HIDE_START}/g, '\n$VRL_Hide = true;\n');
					}
				}else{
					new_code = new_code.replace(/{HIDE_START}/g, ' ');
				}
			}else{
				new_code = new_code.replace(/{HIDE_START}/g, ' ');
			}
			$( $locale_selector.data("area") ).text(new_code);
		}
		function phpFeaturedDrawCode()
		{
			var $locale_selector = $('select[name="locale"][data-area="#areaFeatured"]');
			var $hide_selector = $('input[name="install_hide"][data-area="#areaFeatured"]');
			
			var loc = $locale_selector.find("option:selected").val();
			var new_code = $( $locale_selector.data("box") ).text();
			if (loc.length > 0) {
				new_code = new_code.replace(/{LOCALE_START}/g, '\n$VRL_Locale = ' + loc + ';\n').replace(/{LOCALE_END}/, '\n');
			} else {
				new_code = new_code.replace(/{LOCALE_START}/g, ' ').replace(/{LOCALE_END}/, ' ');
			}
			if($hide_selector.length > 0)
			{
				if($hide_selector.is(':checked'))
				{
					if (loc.length > 0) {
						new_code = new_code.replace(/{HIDE_START}/g, '$VRL_Hide = true;\n');	
					}else{
						new_code = new_code.replace(/{HIDE_START}/g, '\n$VRL_Hide = true;\n');
					}
				}else{
					new_code = new_code.replace(/{HIDE_START}/g, ' ');
				}
			}else{
				new_code = new_code.replace(/{HIDE_START}/g, ' ');
			}
			$( $locale_selector.data("area") ).text(new_code);
		}
		
		function reDrawCode() {
			var code = $("#hidden_code").text(),
				locale = $("select[name='js_install_locale']").length ? $("select[name='js_install_locale']").find("option:selected").val() : '',
				hide = $("input[name='js_install_hide']").length && $("input[name='js_install_hide']").is(":checked") ? "&hide=1" : "";
			locale = parseInt(locale.length, 10) > 0 ? "&locale=" + locale : "";
						
			$("#install_code").val(code.replace(/&action=pjActionLoadJS/g, function(match) {
	            return ["&action=pjActionLoad", locale, hide].join("");
	        }));
			
		}
		function reDrawFeaturedCode() {
			var code = $("#hidden_featured_code").text(),
				locale = $("select[name='js_install_featured_locale']").length ? $("select[name='js_install_featured_locale']").find("option:selected").val() : '',
				hide = $("input[name='js_install_featured_hide']").length && $("input[name='js_install_featured_hide']").is(":checked") ? "&hide=1" : "",
				search_form = $("input[name='js_integrate_search_form']").length && $("input[name='js_integrate_search_form']").is(":checked") ? "&search_form=T" : "&search_form=F";
			locale = parseInt(locale.length, 10) > 0 ? "&locale=" + locale : "";
									
			$("#install_featured_code").val(code.replace(/&action=pjActionLoadFeaturedJS/g, function(match) {
	            return ["&action=pjActionLoadFeatured", locale, hide, search_form].join("");
	        }));
		}
		function reDrawSearchCode() {
			var code = $("#hidden_search_code").text(),
				locale = $("select[name='js_install_search_locale']").length ? $("select[name='js_install_search_locale']").find("option:selected").val() : '',
				hide = $("input[name='js_install_search_hide']").length && $("input[name='js_install_search_hide']").is(":checked") ? "&hide=1" : "";
			locale = parseInt(locale.length, 10) > 0 ? "&locale=" + locale : "";
						
			$("#install_search_code").val(code.replace(/&action=pjActionLoadSearchJS/g, function(match) {
	            return ["&action=pjActionLoadSearch", locale, hide].join("");
	        }));
		}
		
		if ($("#payments_received_grid").length > 0 && datagrid) {
			var buttonOpts = [];
			var actionOptions = [];
			if(pjGrid.hasAccessDeleteSingle)
			{
				buttonOpts.push({type: "delete", url: "index.php?controller=pjAdminOptions&action=pjActionDeletePaymentReceived&id={:id}"});
			}
			if(pjGrid.hasAccessDeleteMulti)
			{
				actionOptions.push({text: myLabel.delete_selected, url: "index.php?controller=pjAdminOptions&action=pjActionDeletePaymentReceivedBulk", render: true, confirmation: myLabel.delete_confirmation});
			}
			var $grid = $("#payments_received_grid").datagrid({
				buttons: buttonOpts,
				columns: [
					{text: myLabel.date_time, type: "text", sortable: true, editable: false},
					{text: myLabel.property, type: "text", sortable: true, editable: false},	
					{text: myLabel.period, type: "text", sortable: true, editable: false},	
					{text: myLabel.price, type: "text", sortable: true, editable: false},	
					{text: myLabel.payment_method, type: "text", sortable: true, editable: false},	
					{text: myLabel.status, type: "toggle", sortable: true, editable: pjGrid.hasAccessUpdate, positiveLabel: myLabel.paid, positiveValue: "paid", negativeLabel: myLabel.not_paid, negativeValue: "not_paid"}
						 ],
				dataUrl: "index.php?controller=pjAdminOptions&action=pjActionGetPaymentReceived",
				dataType: "json",
				fields: ['created', 'property', 'days', 'price', 'payment_method', 'status'],
				paginator: {
					actions: actionOptions,
					gotoPage: true,
					paginate: true,
					total: true,
					rowCount: true
				},
				saveUrl: "index.php?controller=pjAdminOptions&action=pjActionUpdatePaymentsReceived&id={:id}",
				select: {
					field: "id",
					name: "record[]",
					cellClass: 'cell-width-2'
					
				}
			});
			$(document).on("submit", ".frm-filter", function (e) {
				if (e && e.preventDefault) {
					e.preventDefault();
				}
				var $this = $(this),
					content = $grid.datagrid("option", "content"),
					cache = $grid.datagrid("option", "cache");
				$.extend(cache, {
					q: $this.find("input[name='q']").val(),
					page: 1
				});
				$grid.datagrid("option", "cache", cache);
				$grid.datagrid("load", "index.php?controller=pjAdminOptions&action=pjActionGetPaymentReceived", "created", "DESC", content.page, content.rowCount);
				return false;
			}).on("click", ".btn-all", function (e) {
				if (e && e.preventDefault) {
					e.preventDefault();
				}
				$(this).addClass("btn-primary active").removeClass("btn-default")
					.siblings(".btn").removeClass("btn-primary active").addClass("btn-default");
				var content = $grid.datagrid("option", "content"),
					cache = $grid.datagrid("option", "cache");
				$.extend(cache, {
					status: "",
					q: "",
					page: 1
				});
				$grid.datagrid("option", "cache", cache);
				$grid.datagrid("load", "index.php?controller=pjAdminOptions&action=pjActionGetPaymentReceived", "created", "DESC", content.page, content.rowCount);
				
			}).on("click", ".btn-filter", function (e) {
				if (e && e.preventDefault) {
					e.preventDefault();
				}
				var $this = $(this),
					content = $grid.datagrid("option", "content"),
					cache = $grid.datagrid("option", "cache"),
					obj = {};
				$this.addClass("btn-primary active").removeClass("btn-default")
					.siblings(".btn").removeClass("btn-primary active").addClass("btn-default");
				obj.status = "";
				obj[$this.data("column")] = $this.data("value");
				$.extend(cache, obj);
				$.extend(cache, {
					page: 1
				});
				$grid.datagrid("option", "cache", cache);
				$grid.datagrid("load", "index.php?controller=pjAdminOptions&action=pjActionGetPaymentReceived", "created", "DESC", content.page, content.rowCount);
				
			});
		}
	});
})(jQuery_1_8_2);