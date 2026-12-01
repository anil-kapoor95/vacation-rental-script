var jQuery_1_8_2 = jQuery_1_8_2 || $.noConflict();
(function ($, undefined) {
	$(function () {
		var $frmCreateListing = $("#frmCreateListing"),
			$frmUpdateListing = $("#frmUpdateListing"),
			$pjVrFeedWrapper = $('#pjVrFeedWrapper'),
			$pjVrPaymentWrapper = $('#pjVrPaymentWrapper'),
			$gallery = $("#gallery"),
			validate = ($.fn.validate !== undefined),
			multilang = ($.fn.multilang !== undefined),
			datagrid = ($.fn.datagrid !== undefined),
			$datepick = $(".datepick"),
			datepicker = ($.fn.datepicker !== undefined);
		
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
		
		if ($(".select-item").length) {
            $(".select-item").select2({
                placeholder: '-- ' + myLabel.choose + ' --',
                allowClear: true
            });
        };
        if($(".smallint").length > 0)
		{
			$(".smallint").TouchSpin({
				min: 0,
				max: 65535,
				step: 1,
				verticalbuttons: true,
	            buttondown_class: 'btn btn-white',
	            buttonup_class: 'btn btn-white'
	        });
		}
        if($(".touchspin3").length > 0)
		{
			$(".touchspin3").TouchSpin({
				min: 0,
				max: 4294967295,
				step: 1,
				verticalbuttons: true,
	            buttondown_class: 'btn btn-white',
	            buttonup_class: 'btn btn-white'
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
        if ($('#datePickerOptions').length) {
        	$.fn.datepicker.dates['en'] = {
        		days: ["Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"],
    		    daysMin: $('#datePickerOptions').data('days').split("_"),
    		    daysShort: ["Sun", "Mon", "Tue", "Wed", "Thu", "Fri", "Sat"],
    		    months: $('#datePickerOptions').data('months').split("_"),
    		    monthsShort: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
    		    format: $('#datePickerOptions').data('format'),
            	weekStart: parseInt($('#datePickerOptions').data('wstart'), 10),
    		};
        	$('.datepicker-item').datepicker({
	            autoclose: true
	        }).on('changeDate', function (e) {
	        	$(this).find('input').valid();
			});
        };
        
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
        
		function fillInAddress() 
	    {
	    	var place = autocomplete.getPlace();
	    	var address_arr = [];
	    	for (var i = 0; i < place.address_components.length; i++) 
	    	{
	    	    var addressType = place.address_components[i].types[0];
    	    	if(addressType == 'administrative_area_level_1')
    	    	{
    	    		$('#address_state').val(place.address_components[i]['short_name']);
    	    	}
	    	    if(addressType == 'locality')
		    	{    
    	    		$('#address_city').val(place.address_components[i]['long_name']);
    	    	}
		    	if(addressType == 'postal_code')
		    	{    
    	    		$('#address_postcode').val(place.address_components[i]['short_name']);
    	    	}
			    if(addressType == 'street_number')
			    {    
			    	address_arr.push(place.address_components[i]['short_name']);
		    	}
				if(addressType == 'route')
				{    
					address_arr.push(place.address_components[i]['long_name']);
		    	}
				if(addressType == 'country')
				{    
					var country = place.address_components[i]['long_name']; 
					$("#country_id").find("option:contains('"+country+"')").each(function(){
						if( $(this).text() == country ) {
							$(this).attr("selected","selected");
							$(this).trigger("change");
						}
					});
		    	}
	    	}
	    	$('#lat').val(place.geometry.location.lat());
	    	$('#lng').val(place.geometry.location.lng());
	    	initGMap(parseFloat(place.geometry.location.lat()), parseFloat(place.geometry.location.lng()));
	    }
		function initGMap(lat, lng)
		{
			var latlng = new google.maps.LatLng(lat, lng);
			var mapOptions = {
					  center: latlng,
					  zoom: 12,
					  mapTypeId: google.maps.MapTypeId.ROADMAP
					};
			var map = new google.maps.Map(document.getElementById("map_canvas"), mapOptions);
			var marker = new google.maps.Marker({
								draggable: true,
								position: latlng,
								map: map
							});
			google.maps.event.addListener(marker, 'dragend', function (event) {
			    $('#lat').val(this.getPosition().lat());
			    $('#lng').val(this.getPosition().lng());
			});
		}

		function priceDatePickerTrigger()
		{
			var $tbody = $("#tblPrices tbody");
			var $datepick = $tbody.find(".datepick");
			if ($datepick.length > 0) {
	        	$datepick.datepicker({autoclose: true}).on('changeDate', function (selected) {
	        		var idx = $(this).attr('data-idx');
	        		var element_id = $(this).attr('id');
	        		if (parseInt(element_id.indexOf("date_from_"), 10) >= 0) {
		        		var $toElement = $("#date_to_" + idx);
	        			if($toElement.length > 0)
	        			{
	        				var date_to_value = $toElement.datepicker("getUTCDate");
	        				if(date_to_value < selected.date)
	    					{
	        					$toElement.val($(this).val());
	    					}
	        			}
	        		}

	        		if (parseInt(element_id.indexOf("date_to_"), 10) >= 0) {
	        			var $fromElement = $("#date_from_" + idx);
	        			var $toElement = $("#date_to_" + idx);
	        			if($fromElement.length > 0 && $toElement.length > 0)
	        			{
	        				var date_from_value = $fromElement.datepicker("getUTCDate");
	        				if(date_from_value > selected.date)
	    					{
	        					$fromElement.val($toElement.val());
	    					}
	        			}
	        		}
	            });
	        }
		}
		if ($frmCreateListing.length > 0 && validate) {
			$frmCreateListing.validate({
				rules: {
					"listing_refid": {
						remote: "index.php?controller=pjAdminListings&action=pjActionCheckRefId"
					}
				},
				ignore: ".ignore",
				onkeyup: false
			});
		}
		
		if ($frmUpdateListing.length > 0 && validate) {
			
			if($('.i-checks').length > 0)
			{
				$('.i-checks').iCheck({
		            checkboxClass: 'icheckbox_square-green',
		            radioClass: 'iradio_square-green'
		        });
				$('input').on('ifChanged', function (event) { $(event.target).trigger('change'); });
			}
			
			
			var input = document.getElementById('address_google');         
		    var autocomplete = new google.maps.places.Autocomplete(input, {
		        types: ["geocode"]
		    });
		    
		    if($("#tblPrices tbody").length > 0)
		    {
		    	priceDatePickerTrigger();
		    	$("#tblPrices tbody").on("change", ".number", function (e) {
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
		    }
		    if($("#bookings").length > 0)
		    {
		    	$("#bookings").on("change", ".number", function (e) {
					var val = parseFloat(this.value);
				    if (!isNaN(val)) {
				    	this.value = val.toFixed(2);
				    	if($(this).attr('name') == 'o_deposit_payment')
				    	{
				    		if (parseFloat(this.value) >= 100) {
						    	this.value = '100';
						    	swal({
					    			title: "",
									text: "Deposit payment cannot be greater than 100.",
									type: "warning",
									confirmButtonColor: "#DD6B55",
									confirmButtonText: "OK",
									closeOnConfirm: false,
									showLoaderOnConfirm: false
								}, function () {
									swal.close();
								});
						    }
				    	}else{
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
				    }
				});
		    }
		    $frmUpdateListing.on("keypress", function(e) {
				var code = e.keyCode || e.which; 
				if (code  == 13) {
					var $focused = $(':focus');
					if($focused.attr('name') == 'address_google' )
					{
						e.preventDefault();
						return false;
					}
				}
			});
		    google.maps.event.addListener(autocomplete, 'place_changed', function() {
		        fillInAddress();
		    });
		    $('#lat, #lng').on('change', function () {
		    	var la = parseFloat($('#lat').val()), ln = parseFloat($('#lng').val());
		    	if (!isNaN(la) && !isNaN(ln) && Math.abs(la) <= 90 && Math.abs(ln) <= 180)
		    	{
		    		initGMap(la, ln);
		    	}
		    });
		    if($('#address').hasClass('active'))
		    {
		    	if($('#lat').val() != '' && $('#lng').val() != '')
				{
					initGMap(parseFloat($('#lat').val()), parseFloat($('#lng').val()));
				}
		    }
		    
			$frmUpdateListing.validate({
				rules: {
					"listing_refid": {
						remote: "index.php?controller=pjAdminListings&action=pjActionCheckRefId&id=" + $frmUpdateListing.find("input[name='id']").val()
					}
				},
				onkeyup: false,
				ignore: "",
				invalidHandler: function (event, validator) {
				    if (validator.numberOfInvalids()) {
				    	var $_id = $(validator.errorList[0].element, this).closest("div.tab-pane").attr("id");
				    	$('a[href="#'+$_id+'"]').trigger('click');
				    };
				},
			});
		}
		
		if ($gallery.length > 0 && gallery) {
			$gallery.gallery({
				compressUrl: "index.php?controller=pjGallery&action=pjActionCompressGallery&model=pjListing&foreign_id=" + myGallery.foreign_id + "&hash=" + myGallery.hash,
				getUrl: "index.php?controller=pjGallery&action=pjActionGetGallery&model=pjListing&foreign_id=" + myGallery.foreign_id + "&hash=" + myGallery.hash,
				deleteUrl: "index.php?controller=pjGallery&action=pjActionDeleteGallery",
				emptyUrl: "index.php?controller=pjGallery&action=pjActionEmptyGallery&model=pjListing&foreign_id=" + myGallery.foreign_id + "&hash=" + myGallery.hash,
				rebuildUrl: "index.php?controller=pjGallery&action=pjActionRebuildGallery&model=pjListing&foreign_id=" + myGallery.foreign_id + "&hash=" + myGallery.hash,
				resizeUrl: "index.php?controller=pjGallery&action=pjActionCrop&model=pjListing&id={:id}&foreign_id=" + myGallery.foreign_id + "&hash=" + myGallery.hash + ($frmUpdateListing.length > 0 ? "&query_string=" + encodeURIComponent("controller=pjAdminListings&action=pjActionUpdate&id=" + myGallery.foreign_id + "&tab=photos") : ""),
				rotateUrl: "index.php?controller=pjGallery&action=pjActionRotateGallery",
				sortUrl: "index.php?controller=pjGallery&action=pjActionSortGallery",
				updateUrl: "index.php?controller=pjGallery&action=pjActionUpdateGallery",
				uploadUrl: "index.php?controller=pjGallery&action=pjActionUploadGallery&model=pjListing&foreign_id=" + myGallery.foreign_id + "&hash=" + myGallery.hash,
				watermarkUrl: "index.php?controller=pjGallery&action=pjActionWatermarkGallery&model=pjListing&foreign_id=" + myGallery.foreign_id + "&hash=" + myGallery.hash
			});
		}
				
		if ($("#grid").length > 0 && datagrid) {
			function formatCount(val, obj) {
				
				return ['<a href="index.php?controller=pjAdminLocations&action=pjActionIndex&type_id=', obj.id ,'">'+ val + '</a>'].join(""); 
			}
			
			var editable = false;
			var buttonOpts = [];
			var actionOpts = [];
			var menuItems = [];
			
			if (pjGrid.hasUpdate) 
			{
				editable = true;
				buttonOpts.push({type: "edit", url: "index.php?controller=pjAdminListings&action=pjActionUpdate&id={:id}"});
			}
			if (pjGrid.hasDeleteSingle) 
			{
				buttonOpts.push( {type: "delete", url: "index.php?controller=pjAdminListings&action=pjActionDeleteListing&id={:id}"});
			}
			if(!pjGrid.isOwner)
			{
				if(pjGrid.hasExtend30Days)
				{
					menuItems.push({text: myLabel.exp_date_plus_30, url: "index.php?controller=pjAdminListings&action=pjActionExpireListing&id={:id}", ajax: true, render: true});
				}
				if(pjGrid.hasViewReservations)
				{
					menuItems.push({text: myLabel.view_reservations, url: "index.php?controller=pjAdminReservations&action=pjActionIndex&listing_id={:id}"});
				}
			}
			if (menuItems.length) 
			{
				buttonOpts.push({type: "menu", url: "#", text: myLabel.more, items:menuItems});
			}
			
			if (pjGrid.hasDeleteMulti) 
			{
				actionOpts.push({text: myLabel.delete_selected, url: "index.php?controller=pjAdminListings&action=pjActionDeleteListingBulk", render: true, confirmation: myLabel.delete_confirm});
			}
			if(!pjGrid.isOwner)
			{
				if(pjGrid.hasExtend30Days)
				{
					actionOpts.push({text: myLabel.exp_date_plus_30, url: "index.php?controller=pjAdminListings&action=pjActionExpireListing", render: true, confirmation: myLabel.extend_confirm});
				}
				if (pjGrid.hasUpdate) 
				{
					actionOpts.push({text: myLabel.published, url: "index.php?controller=pjAdminListings&action=pjActionStatusListing&status=T", render: true});
					actionOpts.push({text: myLabel.not_published, url: "index.php?controller=pjAdminListings&action=pjActionStatusListing&status=F", render: true});
				}
			}
			
			var select = false;
			if (actionOpts.length) {
				select = {
					field: "id",
					name: "record[]",
					cellClass: 'cell-width-2'
					
				};
			}
			
			function formatImage(val, obj) {
				var src = val ? val : 'https://via.placeholder.com/120x90';
				if(pjGrid.hasUpdate)
				{
					return ['<a href="index.php?controller=pjAdminListings&action=pjActionUpdate&id=', obj.id ,'"><img src="', src, '"/></a>'].join("");	
				}else{
					return '<img src="' + src + '"/>';
				}
			}
			function formatStatus(val, obj) {
				var status = [];
				if(val == 'T' || val == 'E')
				{
					status.push('<div class="btn btn-primary btn-xs no-margin"><i class="fa fa-check"></i> '+myLabel.active+'</div>');
					if(obj.active_until == 'set_date')
					{
						if(obj.is_expired == 1)
						{
							status.push('<span class="text-danger">' + myLabel.until + ' ' + obj.expire + '</span>');	
						}else{
							status.push(myLabel.until + ' ' + obj.expire);	
						}
					}
				}else {
					status.push('<div class="btn btn-default btn-xs no-margin"><i class="fa fa-times"></i> '+myLabel.inactive+'</div>');
				}
				if(pjGrid.isOwner && obj.active_until == 'set_date')
				{
					status.push('<a clas="btn btn-primary btn-xs no-margin" href="index.php?controller=pjAdminListings&action=pjActionPayment&id='+obj.id+'">'+myLabel.extend_exp_date+'</a>');
				}
				return status.join("<br/>");
			}
			function formatFeatured(val, obj) {
				var feature = [];
				if(val == 'T')
				{
					feature.push('<div class="btn btn-primary btn-xs no-margin"><i class="fa fa-check"></i> '+myLabel.yes+'</div>');
					if(obj.featured_until == 'set_date')
					{
						if(obj.is_featured_expired == 1)
						{
							feature.push('<span class="text-danger">' + myLabel.until + ' ' + obj.featured_expire + '</span>');	
						}else{
							feature.push(myLabel.until + ' ' + obj.featured_expire);	
						}
					}
				}else {
					feature.push('<div class="btn btn-default btn-xs no-margin"><i class="fa fa-times"></i> '+myLabel.no+'</div>');
				}
				return feature.join("<br/>");
			}
			
			var $grid = $("#grid").datagrid({
				buttons: buttonOpts,
				columns: [{text: myLabel.image, type: "text", sortable: false, editable: false, renderer: formatImage},
					      {text: myLabel.property, type: "text", sortable: true, editable: false},
					      {text: myLabel.ref_id, type: "text", sortable: true, editable: false},
					      {text: myLabel.latest_reservation, type: "text", sortable: false, editable: false},
					      {text: myLabel.is_featured, type: "text", sortable: true, editable: false, renderer: formatFeatured},
					      {text: myLabel.status, type: "text", sortable: true, editable: false, renderer: formatStatus}],
				dataUrl: "index.php?controller=pjAdminListings&action=pjActionGetListing" + pjGrid.queryString,
				dataType: "json",
				fields: ['image', 'title', 'listing_refid', 'latest', 'is_featured', 'status'],
				paginator: {
					actions: actionOpts,
					gotoPage: true,
					paginate: true,
					total: true,
					rowCount: true
				},
				saveUrl: "index.php?controller=pjAdminLocations&action=pjActionSave&id={:id}",
				select: select
			});
		}
		
		$(document).on("submit", ".frm-filter", function (e) {
			if (e && e.preventDefault) {
				e.preventDefault();
			}
			var $this = $(this),
				content = $grid.datagrid("option", "content"),
				cache = $grid.datagrid("option", "cache");
			$.extend(cache, {
				q: $this.find("input[name='q']").val(),
				status: $this.find("select[name='status']").val(),
				page: 1
			});
			$grid.datagrid("option", "cache", cache);
			$grid.datagrid("load", "index.php?controller=pjAdminListings&action=pjActionGetListing", content.column, content.direction, content.page, content.rowCount);
			return false;
		}).on("reset", ".frm-filter-advanced", function (e) {
			if (e && e.preventDefault) {
				e.preventDefault();
			}
			var $frm = $('.frm-filter-advanced');
			$frm.find("input[name='listing_refid']").val('');
			$frm.find("input[name='location']").val('');
			$frm.find("select[name='owner_id']").val('').trigger("change");
			$frm.find("input[name='guests_from']").val('');
			$frm.find("input[name='guests_to']").val('');
			$frm.find("select[name='type_id']").val('').trigger("change");
			$frm.find("input[name='bedrooms_from']").val('');
			$frm.find("input[name='bedrooms_to']").val('');
			$frm.find("input[name='bathrooms_from']").val('');
			$frm.find("input[name='bathrooms_to']").val('');
			$frm.find("input[name='floor_area_from']").val('');
			$frm.find("input[name='floor_area_to']").val('');
			$(".btn-advance-search").trigger("click");
			$('.frm-filter-advanced').submit();
			return false;
		}).on("submit", ".frm-filter-advanced", function (e) {
			if (e && e.preventDefault) {
				e.preventDefault();
			}
			var obj = {},
				$this = $(this),
				arr = $this.serializeArray(),
				content = $grid.datagrid("option", "content"),
				cache = $grid.datagrid("option", "cache");
			for (var i = 0, iCnt = arr.length; i < iCnt; i++) {
				obj[arr[i].name] = arr[i].value;
			}
			$.extend(cache, obj);
			$.extend(cache, {
				page: 1
			});
			$grid.datagrid("option", "cache", cache);
			$grid.datagrid("load", "index.php?controller=pjAdminListings&action=pjActionGetListing", content.column, content.direction, content.page, content.rowCount);
			return false;
		}).on("change", "#filter_status", function (e) {
			$('.frm-filter').submit();
		}).on("change", "#rating_type_id", function (e) {
			var $this = $(this),
				content = $reviews_grid.datagrid("option", "content"),
				cache = $reviews_grid.datagrid("option", "cache");
			
			$.extend(cache, {
				q: $this.find("input[name='q']").val(),
				rating_type_id: $this.val(),
				page: 1
			});
			$reviews_grid.datagrid("option", "cache", cache);
			$reviews_grid.datagrid("load", "index.php?controller=pjAdminListings&action=pjActionGetRating" + pjGrid.queryString, content.column, content.direction, content.page, content.rowCount);
			return false;
		}).on("change", "#status", function (e) {
			if($(this).is(':checked'))
			{
				$('#active_until_container').removeClass('hidden');
				if(!$('#active_until').is(':checked'))
				{
					$('#expire').addClass('required');
				}
			}else{
				$('#active_until_container').addClass('hidden');
				$('#expire').removeClass('required');
			}
		}).on("change", "#active_until", function (e) {
			if($(this).is(':checked'))
			{
				$('#active_until_date').addClass('hidden');
				$('#expire').removeClass('required');
			}else{
				$('#active_until_date').removeClass('hidden');
				$('#expire').addClass('required');
			}
		}).on("change", "#is_featured", function (e) {
			if($(this).is(':checked'))
			{
				$('#featured_until_container').removeClass('hidden');
				if(!$('#featured_until').is(':checked'))
				{
					$('#featured_expire').addClass('required');
				}
			}else{
				$('#featured_until_container').addClass('hidden');
				$('#featured_expire').removeClass('required');
			}
		}).on("change", "#featured_until", function (e) {
			if($(this).is(':checked'))
			{
				$('#featured_until_date').addClass('hidden');
				$('#featured_expire').removeClass('required');
			}else{
				$('#featured_until_date').removeClass('hidden');
				$('#featured_expire').addClass('required');
			}
		}).on("click", 'a[data-toggle="tab"]', function (e) {
			if (e && e.preventDefault) {
				e.preventDefault();
			}
			var tab = $(this).attr('data-tab');
			$frmUpdateListing.find('input[name="tab"]').val($(this).attr('data-tab'));
			if(tab == 'address')
			{
				if($('#lat').val() != '' && $('#lng').val() != '')
				{
					initGMap(parseFloat($('#lat').val()), parseFloat($('#lng').val()));
				}
			}else if(tab == 'emails'){
				$('input[name="recipient"]:checked').trigger("change");
			}
			return false;
		}).on("click", ".btnAddPrice", function (e) {
			var $tr,
				$tbody = $("#tblPrices tbody"),
				h = $tbody.find("tr:last").find("td:first").html(),
				i = (h === null) ? 0 : parseInt(h, 10);
			i = !isNaN(i) ? i : 0;
			$tr = $("#tblPricesClone").find("tbody").clone();
			$tbody.find(".notFound").remove();
			$tbody.append($tr.html().replace(/\{INDEX\}/g, i + 1));
			priceDatePickerTrigger();
		}).on("click", ".btnRemovePrice", function (e) {
			if (e && e.preventDefault) {
				e.preventDefault();
			}
			var $tr = $(this).closest("tr");
			$tr.css("backgroundColor", "#FFB4B4").fadeOut("slow", function () {
				$tr.remove();
			});
			return false;
		}).on("click", ".paymentLink", function (e) {
			if (e && e.preventDefault) {
				e.preventDefault();
			}
			var select_locale_id = null;
			var payment_method = $(this).attr('data-method');
			var listing_id = $frmUpdateListing.find('input[name="id"]').val();
			$('.pj-form-langbar-item').each(function(){
				if($(this).hasClass('btn-primary'))
				{
					select_locale_id = $(this).attr('data-index');
				}
			});
			$.get("index.php?controller=pjAdminListings&action=pjActionPaymentOptions", {
				"listing_id": listing_id,
				"payment_method": payment_method
			}).done(function (data) {
				$('#modalContent').html(data);
				if (multilang && typeof pjBaseLocale != "undefined")
				{
					var $multilangWrap = $('#modalContent').find('.pj-multilang-wrap');
					$multilangWrap.each(function(e){
						var locale_id = $(this).attr('data-index');
						if(locale_id == select_locale_id)
						{
							$(this).show();
						}else{
							$(this).hide();
						}
					})
				}
				if(payment_method == 'mollie')
				{
					$('#modalContent').find('.checkbox').each(function(){
						$(this).addClass('pjcheckbox').removeClass('checkbox');
					});
				}
				$('#paymentModal').modal('show');
			});
			return false;
		}).on("click", "#btnSavePaymentOptions", function (e) {
			if (e && e.preventDefault) {
				e.preventDefault();
			}
			var listing_id = $frmUpdateListing.find('input[name="id"]').val();
			$.post("index.php?controller=pjAdminListings&action=pjActionPaymentOptions&listing_id=" + listing_id, $('#frmPaymentOptions').serialize()).done(function (data) {
				$('#paymentModal').modal('hide');
				window.location.href = "index.php?controller=pjAdminListings&action=pjActionUpdate&id=" + listing_id + "&tab=payments";
			});
			return false;
		}).on( 'change', '#enablePayment', function (e) {
			if ($(this).prop('checked')) {
                $('.hidden-area').show();
                $('#payment_is_active').val(1);
                $("#enableTestMode").trigger("change");
            }else {
                $('.hidden-area').hide();
                $('#payment_is_active').val(0);
            }
		}).on("change", "#enableTestMode", function (e) {
			if ($(this).is(":checked")) {
                $(".test-area").show();
                $(".live-area").hide();
                $("#payment_is_test_mode").val(1);
            } else {
                $(".test-area").hide();
                $(".live-area").show();
                $("#payment_is_test_mode").val(0);
            }
		}).on("click", ".copy-terms", function (e) {
			if (e && e.preventDefault) {
				e.preventDefault();
			}
			var $form = $(this).closest('form');
			var src_listing_id = $('#from_term_id').val();
			var dst_listing_id = $form.find('input[name="id"]').val();
			if(src_listing_id != '')
			{
				$.get("index.php?controller=pjAdminListings&action=pjActionCopyTerms&src_listing_id=" + src_listing_id + "&dst_listing_id=" + dst_listing_id).done(function (data) {
					window.location.href = "index.php?controller=pjAdminListings&action=pjActionUpdate&id=" + dst_listing_id + "&tab=terms";
				});
			}
			return false;
		}).on("click", ".copy-notifications", function (e) {
			if (e && e.preventDefault) {
				e.preventDefault();
			}
			var $form = $(this).closest('form');
			var src_listing_id = $('#from_notification_id').val();
			var dst_listing_id = $form.find('input[name="id"]').val();
			if(src_listing_id != '')
			{
				$.get("index.php?controller=pjAdminListings&action=pjActionCopyNotifications&src_listing_id=" + src_listing_id + "&dst_listing_id=" + dst_listing_id).done(function (data) {
					window.location.href = "index.php?controller=pjAdminListings&action=pjActionUpdate&id=" + dst_listing_id + "&tab=emails";
				});
			}
			return false;
		}).on("click", ".copy-prices", function (e) {
			if (e && e.preventDefault) {
				e.preventDefault();
			}
			var $form = $(this).closest('form');
			var src_listing_id = $('#from_price_id').val();
			var dst_listing_id = $form.find('input[name="id"]').val();
			if(src_listing_id != '')
			{
				$.get("index.php?controller=pjAdminListings&action=pjActionCopyPrices&src_listing_id=" + src_listing_id + "&dst_listing_id=" + dst_listing_id).done(function (data) {
					window.location.href = "index.php?controller=pjAdminListings&action=pjActionUpdate&id=" + dst_listing_id + "&tab=prices";
				});
			}
			return false;
		}).on("click", ".copy-booking-options", function (e) {
			if (e && e.preventDefault) {
				e.preventDefault();
			}
			var $form = $(this).closest('form');
			var src_listing_id = $('#from_booking_id').val();
			var dst_listing_id = $form.find('input[name="id"]').val();
			if(src_listing_id != '')
			{
				$.get("index.php?controller=pjAdminListings&action=pjActionCopyBookingOptions&src_listing_id=" + src_listing_id + "&dst_listing_id=" + dst_listing_id).done(function (data) {
					window.location.href = "index.php?controller=pjAdminListings&action=pjActionUpdate&id=" + dst_listing_id + "&tab=bookings";
				});
			}
			return false;
		}).on("click", ".copy-contact", function (e) {
			if (e && e.preventDefault) {
				e.preventDefault();
			}
			var $form = $(this).closest('form');
			var src_listing_id = $('#from_contact_id').val();
			var dst_listing_id = $form.find('input[name="id"]').val();
			if(src_listing_id != '')
			{
				$.get("index.php?controller=pjAdminListings&action=pjActionCopyContact&src_listing_id=" + src_listing_id + "&dst_listing_id=" + dst_listing_id).done(function (data) {
					window.location.href = "index.php?controller=pjAdminListings&action=pjActionUpdate&id=" + dst_listing_id + "&tab=contact";
				});
			}
			return false;
		}).on("click.vr", ".pjVrCalendarInlineAction", function (e) {
			if (e && e.preventDefault) {
				e.preventDefault();
			}
			var get = $(this).attr('data-get'),
				listing_id = $(this).attr('data-listing_id'),
				cdate = $('#pjVrViewDate').html(),
				date = calendarDate(get, cdate, 1);
			
			$.get(["index.php?controller=pjAdminListings&action=pjActionGetAvailability", "&listing_id=", listing_id, "&get=", get, "&date=", date].join("")).done(function (data) {
			        	   
				$('#pjVrCalendar').html(data);
				$('#pjVrViewDate').html(date);
			}).fail(function () {
				log("Deferred is rejected");
			});
		});
		function calendarDate(get, date, num) {
			var d = date.split("-");
			var n = new Date(d[0], d[1] - 1, d[2]);
			switch (get) {
				case 'prev':
					var newDate = new Date(new Date(n).setMonth(n.getMonth() - num));
				break;
				case 'next':
				default:
					var newDate = new Date(new Date(n).setMonth(n.getMonth() + num));
				break;
			}		
			return newDate.getFullYear() + "-" + (newDate.getMonth() + 1) + "-" + newDate.getDate();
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
			params.listing_id = $frmUpdateListing.find('input[name="id"]').val();
			
			$.get("index.php?controller=pjAdminListings&action=pjActionNotificationsGetMetaData", params).done(function (data) {
				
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
			
			$.get("index.php?controller=pjAdminListings&action=pjActionNotificationsGetContent", {
				recipient: $('input[name="recipient"]:checked').val(),
				variant: $checked.val(),
				transport: $checked.data("transport"),
				listing_id: $frmUpdateListing.find('input[name="id"]').val()
			}).done(function (data) {
				
				$box.html(data);
				
				myTinyMceDestroy.call(null);
				myTinyMceInit.call(null, 'textarea.mceEditor');
				
				var index = $(".pj-form-langbar-item.btn-primary").data("index");
				if (index !== undefined) {
					$box.find('.pj-multilang-wrap[data-index!="' + index + '"]').hide();
					$box.find('.pj-multilang-wrap[data-index="' + index + '"]').show();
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
				$form = $('#pjNotificationContent');
			
			if (toggle) {
				postData = $.param({
					is_active: ($form.find("#is_active").is(":checked") ? 1 : 0),
					notify_id: $form.find('input[name="notify_id"]').val()
				});
			} else {
				postData = $form.find('input, textarea').serialize();
				postData = postData.replace(/&?is_active=(\w+)?/, "");
				
				var l = Ladda.create($form.find(".pjVrBtnSaveNotify").get(0));
				l.start();
			}
			
			$.post("index.php?controller=pjAdminListings&action=pjActionNotificationsSetContent", postData).done(function (data) {
				
				if (data && data.status && data.status === "OK") {
					
					notificationsGetMetaData.call(null);
					
				}
				
			});
		}
		
		$("#boxNotificationsWrapper").on("change", 'input[name="recipient"]', function () {
			var listing_id = $frmUpdateListing.find('input[name="id"]').val();
			var search = window.location.search,
				recipient = search.match(/&?recipient=(\w+)/),
				variant = search.match(/&?variant=(\w+)/),
				transport = search.match(/&?transport=(\w+)/);
			var arr = [];
			arr.push("index.php?controller=pjAdminListings&action=pjActionUpdate&id="+listing_id+"&tab=emails&recipient=");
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
			var listing_id = $frmUpdateListing.find('input[name="id"]').val();
			var url = ["index.php?controller=pjAdminListings&action=pjActionUpdate","&id=", listing_id, "&tab=emails", "&recipient=" , $('input[name="recipient"]:checked').val(), "&transport=", $this.data("transport"), "&variant=", $this.val()].join("");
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
			
		}).on("click", ".pjVrBtnSaveNotify", function (e) {
			e.preventDefault();
			
			notificationsSetContent.call(null, false);
			
			return false;
		});
		if($frmUpdateListing.find('input[name="tab"]').val() == 'emails')
		{
			$('input[name="recipient"]:checked').trigger("change");
		}
		$(window).on("popstate", function (e) {
			var state = e.originalEvent.state;
			if (state !== null) {
				//load
			} else {
				//empty
			}
		});
		// ---------------------------------------------------------------------
		
		//--------------iCal Feeds--------------------------------------
		var $feed_grid = $("#feed_grid");
		if($feed_grid.length > 0)
		{
			function formatProperties(val, obj) {
	            if (parseInt(obj.listing_id, 10) > 0) {
	                return ['<a href="index.php?controller=pjAdminListings&amp;action=pjActionUpdate&amp;id=', obj.listing_id,'">', val,'</a>'].join('');
	            } else {
	                return val;
	            }
	        }
	        
	        function formatProvider(str, obj) {
	        	return obj.provider;
	        }
	        var actionOptions = [];
	        actionOptions.push({text: myLabel.delete_selected, url: "index.php?controller=pjAdminListings&action=pjActionDeleteFeedBulk", render: true, confirmation: myLabel.delete_confirmation});
			$feed_grid.datagrid({
				buttons: [
                	{type: "eye", url: "index.php?controller=pjAdminListings&action=pjActionViewFeed&id={:id}", target: "_blank"},
                	{type: "refresh", url: "index.php?controller=pjAdminListings&action=pjActionRefreshFeed&listing_id={:listing_id}&id={:id}"},
                	{type: "edit", url: "index.php?controller=pjAdminListings&action=pjActionUpdateFeed&id={:id}"},
                    {type: "delete", url: "index.php?controller=pjAdminListings&action=pjActionDeleteFeed&id={:id}"}
                ],
				columns: [
                    {text: myLabel.property, type: "text", sortable: true, editable: false, renderer: formatProperties,},
                    {text: myLabel.provider, type: "text", sortable: true, editable: false, renderer: formatProvider},
                    {text: myLabel.cnt, type: "text", sortable: true, editable: false}
                ],
                dataUrl: "index.php?controller=pjAdminListings&action=pjActionGetFeed" + pjGrid.queryString,
                dataFeed: "json",
                fields: ['property', 'provider_id', 'cnt'],
                paginator: {
                	actions: actionOptions,
                    gotoPage: true,
                    paginate: true,
                    total: true,
                    rowCount: true
                },
                saveUrl: "index.php?controller=pjAdminListings&action=pjActionSaveFeed&id={:id}",
                select: {
					field: "id",
					name: "record[]",
					cellClass: 'cell-width-2'
					
				},
			}).on("click", ".pj-table-icon-refresh", function(e) {
    			
            	e.preventDefault();
            	var url = $(this).attr("href");
            	swal({
					title: myLabel.import_title,
					text: myLabel.import_desc,
					type: "warning",
					showCancelButton: true,
					showConfirmButton: true,
					confirmButtonColor: "#29b0e6",
					confirmButtonText: myLabel.alert_btn_import,
					cancelButtonText: myLabel.alert_btn_close,
					closeOnConfirm: false,
					showLoaderOnConfirm: true
				}, function () {
	            	$.get(url, function (data) {
	            		if (data.code == 200) {
		                	swal({
		    					title: myLabel.import_title,
		    					text: myLabel.import_success_desc,
		    					type: "success",
		    					confirmButtonColor: "#29b0e6"
		    				}, function () {
								swal.close();
								var listing_id = $frmUpdateListing.find('input[name="id"]').val();
		                		window.location.href = 'index.php?controller=pjAdminListings&action=pjActionUpdate&id='+listing_id+'&tab=feeds';
							});
		                	
	            		} else {
	            			swal({
		    					title: myLabel.import_title,
		    					text: myLabel.import_error_desc,
		    					type: "warning",
		    					confirmButtonColor: "#29b0e6"
		    				});
	            		}
	                });
				});
            }).on("click", ".pj-table-icon-edit", function(e) {
	        	e.preventDefault();
	        	var url = $(this).attr('href');
	        	$.get(url, function (data) {
            		if (data.code == 200) {
            			$pjVrFeedWrapper.find('input[name="listing_id"]').val(data.feed.listing_id);
            			$pjVrFeedWrapper.find('input[name="provider_id"]').val(data.feed.provider_id);
            			$pjVrFeedWrapper.find('input[name="url"]').val(data.feed.url);
            			$pjVrFeedWrapper.find('input[name="feed_id"]').val(data.feed.id);
            		}
                });
	        });
		}
		if($pjVrFeedWrapper.length > 0)
		{
			$(document).on('click', '#pjVrImportFeed', function(e){
				if($('#feed_url').val() != '')
				{
					var l = Ladda.create( $(this).get(0) );
					l.start();
					$.post('index.php?controller=pjAdminListings&action=pjActionSaveFeed', $pjVrFeedWrapper.find('input').serialize(), function (data) {
	                	
	                	if (data && data.provider_id && data.provider_id == 1) {
	                		swal({
	        					title: myLabel.import_standard_title,
	        					text: myLabel.import_standard_desc,
	        					type: "warning",
	        					showCancelButton: false,
	        					showConfirmButton: myLabel.show_confirm_button,
	        					confirmButtonColor: "#29b0e6",
	        					confirmButtonText: myLabel.alert_btn_upgrade
	        				});	                    		
	                	}
	                	
	                	if (data && data.status && data.status === "OK") {
	                		var listing_id = $frmUpdateListing.find('input[name="id"]').val();
	                		window.location.href = 'index.php?controller=pjAdminListings&action=pjActionUpdate&id='+listing_id+'&tab=feeds';
	                	}
	                	
	                }).always(function() {
	                	l.stop();
	                });
				}
                return false;
			});
		}
		
		//--------------Reviews--------------------------------------
		var $reviews_grid = $("#reviews_grid");
		if($reviews_grid.length > 0)
		{
			function formatReviewStatus (str, obj) {
				switch (obj.status)
	            {
	                case 'T':
	                    return '<i class="fa fa-check"></i> ' + str;
	                    break;
	                case 'F':
	                    return '<i class="fa fa-times"></i> ' + str;
	                    break;
	            }

				return str;
			}
			
			$reviews_grid.datagrid({
				buttons: [
                	{type: "edit", url: "index.php?controller=pjAdminListings&action=pjActionUpdateRating&id={:id}&listing_id={:listing_id}"},
                    {type: "delete", url: "index.php?controller=pjAdminListings&action=pjActionDeleteRating&id={:id}"}
                ],
				columns: [
                    {text: myLabel.name, type: "text", sortable: true, editable: false},
                    {text: myLabel.email, type: "text", sortable: true, editable: false},
                    {text: myLabel.date_time, type: "text", sortable: true, editable: false},
                    {text: myLabel.user_type, type: "text", sortable: true, editable: false},
                    {text: myLabel.rating, type: "text", sortable: true, editable: false},
                    {text: myLabel.rating_score, type: "text", sortable: true, editable: false},
                    {text: myLabel.status, type: "select", sortable: true, editable: true, renderer: formatReviewStatus, options: [
                        {label: myLabel.show, value: "T"}, 
                        {label: myLabel.hide, value: "F"},
                        ], applyClass: "btn btn-xs no-margin bg"}
                ],
                dataUrl: "index.php?controller=pjAdminListings&action=pjActionGetRating" + pjGrid.queryString,
                dataFeed: "json",
                fields: ['name', 'email', 'created', 'user_types', 'rating', 'avg', 'status'],
                paginator: {
                    actions: [{text: myLabel.delete_selected, url: "index.php?controller=pjAdminListings&action=pjActionDeleteRatingBulk", render: true, confirmation: myLabel.delete_confirm}],
                    gotoPage: true,
                    paginate: true,
                    total: true,
                    rowCount: true
                },
                saveUrl: "index.php?controller=pjAdminListings&action=pjActionSaveRating&id={:id}",
                select: {
					field: "id",
					name: "record[]",
					cellClass: 'cell-width-2'
					
				},
			});
		}
		function starHover(star, id)
		{
			for(var i = 1; i <= 5; i++)
			{
				if(i <= star)
				{	
					$('#star_'+id+'_' + i).addClass('star-hover');
				}else{
					$('#star_'+id+'_' + i).removeClass('star-hover');
				}
			}
		}
		if($('#frmUpdateRating').length > 0)
		{
			$('span.star').hover(
				function () {
					var star = $(this).attr("lang"),
						id = $(this).parent().attr('data-id');
					starHover.apply(null, [star, id]);
				}, 
				function () {
					var id = $(this).parent().attr('data-id'),
						star = $("#rating_value_" + id).val();
					starHover.apply(null, [star, id]);
				}
			);
			$('span.star').on('click', function(e){
				e.preventDefault();
				var star = $(this).attr("lang"),
					id = $(this).parent().attr('data-id');
				$("#rating_value_" + id).val(star);
			});
			if($('.rating-value').length > 0)
			{
				$('.rating-value').each(function(index, e){
					var star = $(this).val(),
						id = $(this).attr('data-id');
					starHover.apply(null, [star, id]);
				});
			}
			if($('.i-checks').length > 0)
			{
				$('.i-checks').iCheck({
		            checkboxClass: 'icheckbox_square-green',
		            radioClass: 'iradio_square-green'
		        });
				$('input').on('ifChanged', function (event) { $(event.target).trigger('change'); });
			}
		}
		
		if($pjVrPaymentWrapper.length > 0)
		{
			$(document).on("click", ".btnPaymentRenew", function(e) {
	        	e.preventDefault();
	        	var postData;
	        	var $tr = $(this).closest('tr');
	        	var payment_method = $tr.find('select[name="payment_method"]').val();
	        	if(payment_method != '')
	        	{
	        		postData = $.param({
						listing_id: $(this).attr('data-listing_id'),
						period_id: $(this).attr('data-period_id'),
						payment_method: payment_method
					});
		        	$.post("index.php?controller=pjAdminListings&action=pjActionPayment", postData).done(function (data) {
						if(data.status == 'ERR')
						{
							swal({
				    			title: "",
								text: data.text,
								type: "warning",
								confirmButtonColor: "#DD6B55",
								confirmButtonText: "OK",
								closeOnConfirm: false,
								showLoaderOnConfirm: false
							}, function () {
								swal.close();
							});
						}else{
							$.get("index.php?controller=pjAdminListings&action=pjActionGetPaymentForm&payment_id=" + data.payment_id).done(function (data) {
								$('#pjVrPaymentWrapper').html(data);
								var $payment_form = $pjVrPaymentWrapper.find("form[name='pjOnlinePaymentForm']").first();
								if ($payment_form.length > 0) {
									$payment_form.trigger('submit');
								}
							});
						}
					});
	        	}
	        });
		}
	});
})(jQuery_1_8_2);