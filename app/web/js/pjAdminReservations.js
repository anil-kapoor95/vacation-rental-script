var jQuery_1_8_2 = jQuery_1_8_2 || $.noConflict();
(function ($, undefined) {
	$(function () {
		var $frmCreateReservation = $("#frmCreateReservation"),
			$frmUpdateReservation = $("#frmUpdateReservation"),
			$frmExportReservations = $("#frmExportReservations"),
			$frmScheduler = $("#frmScheduler"),
			validator,
			validate = ($.fn.validate !== undefined),
			datepicker = ($.fn.datepicker !== undefined),
			datagrid = ($.fn.datagrid !== undefined);

		if ($(".select-item").length) {
            $(".select-item").select2({
                placeholder: '-- ' + myLabel.choose + ' --',
                allowClear: true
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
	        }).on('changeDate', function (selected) {
	        	var $input = $(this).find('input');
	        	$input.valid();
	        	var elementName = $input.attr('name');
	        	var $form = $input.closest('form');
	        	if(elementName == 'date_from')
	        	{
	        		var $toElement = $('#date_to').parent();
	        		var date_to_value = $toElement.datepicker("getUTCDate");
	        		if(date_to_value < selected.date)
					{
    					$toElement.find('input').val($input.val());
					}
	        	}else if(elementName == 'date_to'){
	        		var $fromElement = $("#date_from").parent();
	        		var $toElement = $('#date_to').parent();
	        		if($fromElement.length > 0 && $toElement.length > 0)
        			{
        				var date_from_value = $fromElement.datepicker("getUTCDate");
        				if(date_from_value > selected.date)
    					{
        					$fromElement.find('input').val($input.val());
    					}
        			}
	        	}
	        	if($frmCreateReservation.length > 0 || $frmUpdateReservation.length > 0)
	        	{
	        		checkDays($form);	
	        	}
			});
        };
        
		if ($frmExportReservations.length > 0 && validate) {
			if($('.i-checks').length > 0)
			{
				$('.i-checks').iCheck({
		            checkboxClass: 'icheckbox_square-green',
		            radioClass: 'iradio_square-green'
		        });
				$('input').on('ifChanged', function (event) { 
					$(event.target).trigger('change'); 
					if($(this).val() == 'file')
					{
						$('#tsSubmitButton').html(myLabel.btn_export);
						$('.tsFeedContainer').hide();
						$('.tsPassowrdContainer').hide();
					}else if($(this).val() == 'feed'){
						$('.tsPassowrdContainer').show();
						$('#tsSubmitButton').html(myLabel.btn_get_url);
					}
				});
			}
			if ($("#export_listing_id").length) {
				$("#export_listing_id").select2({
	                placeholder: '-- ' + myLabel.choose + ' --',
	                allowClear: true
	            });
	        }
			$frmExportReservations.validate({
				rules: {
					"password": {
						required: function(){
							if($('#feed').is(':checked'))
							{
								return true;
							}else{
								return false;
							}
						}
					}
				},
				onkeyup: false,
				ignore: ".ignore",
				submitHandler: function (form) {
				    var ladda_buttons = $(form).find('.ladda-button');
				    if(ladda_buttons.length > 0)
                    {
                        var l = ladda_buttons.ladda();
                        l.ladda('start');
                        
                        setTimeout(function() {
                        	l.ladda('stop');
                        }, 1000);
                    }
                    return true;
                }
			});
		}
		if ($frmCreateReservation.length > 0 && validate) {
			$frmCreateReservation.validate({
				rules: {
					"dates": "validDates",
					"days": "numDays",
					"rates": "hasRates"
				},
				onkeyup: false,
				ignore: ".ignore"
			});
		}
		if ($frmUpdateReservation.length > 0 && validate) {
			$frmUpdateReservation.validate({
				rules: {
					"dates": "validDates",
					"days": "numDays",
					"rates": "hasRates",
					"uuid": {
						remote: "index.php?controller=pjAdminReservations&action=pjActionCheckUuid&id=" + $frmUpdateReservation.find("input[name='id']").val()
					}
				},
				errorPlacement: function (error, element) {
					console.log(element.attr('name'));
				},
				onkeyup: false,
				ignore: ".ignore"
			});
		}
		if ($frmCreateReservation.length || $frmUpdateReservation.length > 0) {
        	if (validate) {
    			$.validator.addMethod("validDates", function (value, element) {
    				if($('#date_from').val() != '' && $('#date_to').val() != '' && $('#listing_id').val() != '')
    				{
    					return parseInt(value, 10) === 1;
    				}else{
    					return true;
    				}
    			}, myLabel.dateRangeValidation);
    			
    			$.validator.addMethod("hasRates", function (value, element) {
    				// no (or incomplete) rates for the selected dates: the reservation would get a wrong total
    				if($('#date_from').val() != '' && $('#date_to').val() != '' && $('#listing_id').val() != '' && $('select[name="status"]').val() != 'Cancelled')
    				{
    					return parseInt(value, 10) === 1;
    				}else{
    					return true;
    				}
    			}, myLabel.noRatesValidation);
    			
    			$.validator.addMethod("numDays", function (value, element) {
    				if($('#date_from').val() != '' && $('#date_to').val() != '' && $('#listing_id').val() != '')
    				{
    					return parseInt(value, 10) === 1;
    				}else{
    					return true;
    				}
    			}, myLabel.numDaysValidation);
    		}
        }
		
		var $vchBox = $("#vch-box");
		function vchMsg(msg) {
			$vchBox.find(".vch-feedback").text(msg || "");
			$vchBox.toggleClass("has-error", !!msg);
		}
		function vchView(applied, code, orig_f, discount_f) {
			$vchBox.find(".vch-entry").toggle(!applied);
			$vchBox.find(".vch-applied").toggle(!!applied);
			$vchBox.find(".vch-applied-code").text(applied ? code : "");
			$vchBox.find(".vch-applied-disc").text(applied ? "-" + discount_f : "");
			$vchBox.find(".vch-sum").toggle(!!applied);
			$("#vch-orig").text(applied ? orig_f : "");
			$("#vch-discount").text(applied ? "-" + discount_f : "");
		}
		function getPrices($form)
		{
			$.post("index.php?controller=pjAdminReservations&action=pjActionCalcPrices", $form.serialize()).done(function (data) {
				if (data.amount === undefined) {
					return;
				}
				$('input#rates').val(data.rates_ok ? '1' : '0').valid();
				$('#amount').val(data.amount);
				$('#deposit').val(data.deposit);
				$('#security').val(data.security);
				$('#tax').val(data.tax);
				if ($vchBox.length) {
					if (data.voucher_asked && data.voucher_status == 'OK') {
						$('#voucher_code').val(data.voucher_code);
						vchView(true, data.voucher_code, data.amount_orig_f, data.discount_f);
						vchMsg('');
					} else if (data.voucher_asked) {
						$('#voucher_code').val('');
						vchView(false);
						vchMsg(data.voucher_message);
					} else {
						vchView(false);
					}
				}
			}).always(function () {
				$vchBox.find(".vch-apply").prop("disabled", false);
			});
		}
		if ($vchBox.length) {
			$vchBox.on("click", ".vch-apply", function (e) {
				e.preventDefault();
				var $form = $frmCreateReservation.length ? $frmCreateReservation : $frmUpdateReservation,
					code = $.trim($vchBox.find(".vch-code").val()).toUpperCase();
				$vchBox.find(".vch-code").val(code);
				if (code === '') {
					vchMsg($vchBox.attr("data-msg-empty"));
					return;
				}
				if (!/^[A-Z0-9_.\-]+$/.test(code)) {
					vchMsg($vchBox.attr("data-msg-invalid"));
					return;
				}
				if ($('#listing_id').val() == '' || $('#date_from').val() == '' || $('#date_to').val() == '') {
					vchMsg($vchBox.attr("data-msg-dates"));
					return;
				}
				vchMsg('');
				$('#voucher_code').val(code);
				$(this).prop("disabled", true);
				getPrices($form);
			}).on("click", ".vch-remove", function (e) {
				e.preventDefault();
				var $form = $frmCreateReservation.length ? $frmCreateReservation : $frmUpdateReservation;
				$('#voucher_code').val('');
				$vchBox.find(".vch-code").val('');
				vchMsg('');
				vchView(false);
				if ($('#listing_id').val() != '' && $('#date_from').val() != '' && $('#date_to').val() != '') {
					getPrices($form);
				}
			}).on("keydown", ".vch-code", function (e) {
				if (e.which === 13) {
					e.preventDefault();
					$vchBox.find(".vch-apply").trigger("click");
				}
			}).on("input", ".vch-code", function () {
				vchMsg('');
			});
			// capture phase: runs before jquery-validate's own submit handler
			$("form#frmCreateReservation, form#frmUpdateReservation").each(function () {
				this.addEventListener("submit", function (e) {
					if ($.trim($('#voucher_code').val()) === '' && $.trim($vchBox.find(".vch-code").val()) !== '') {
						e.preventDefault();
						e.stopImmediatePropagation();
						vchMsg($vchBox.attr("data-msg-unapplied"));
						$vchBox.find(".vch-code").trigger("focus");
					}
				}, true);
			});
		}
		function checkAvailability($form) {
			$.post("index.php?controller=pjAdminReservations&action=pjActionCheckAvailability", $form.serialize()).done(function (data) {
				if (data.code === undefined) {
					return;
				}
				switch (data.code) {
				case 200:
					$("input#dates").val('1').valid();
					break;
				case 100:
					$("input#dates").val('0').valid();
					break;
				}
				if($("input#days").val() == '1' && $("input#dates").val() == '1')
				{
					getPrices($form);
				}
			});
		}
		function checkDays($form) {
			$.post("index.php?controller=pjAdminReservations&action=pjActionCheckDays", $form.serialize()).done(function (data) {
				if (data.code === undefined) {
					return;
				}
				switch (data.code) {
				case 200:
					$("input#days").val('1').valid();
					break;
				case 100:
					$("input#days").val('0').valid();
					break;
				}
				checkAvailability($form);
			});
		}
		
		if ($("#grid").length > 0 && datagrid) {

			function formatListing (val, obj) {
				if(pjGrid.hasUpdateProperty)
				{
					return ['<a href="index.php?controller=pjAdminListings&action=pjActionUpdate&id=', obj.listing_id,'">', val, '</a>'].join("");	
				}else{
					return val;
				}
			}
			function formatDateTime (val, obj) {
				return [obj.date_from, obj.date_to].join("<br/>")
			}
			function formatNameEmail (val, obj) {
				return [obj.name, '<br/><a href="mailto:',obj.email,'">',obj.email,'</a>'].join("")
			}
			function formatStatus(val, obj) {
				if(val == 'Confirmed')
				{
					return '<div class="btn bg-confirmed btn-xs no-margin"><i class="fa fa-check"></i> ' + myLabel.confirmed + '</div>';
				}else if(val == 'Cancelled'){
					return '<div class="btn bg-cancelled btn-xs no-margin"><i class="fa fa-times"></i> ' + myLabel.cancelled + '</div>';
				}else if(val == 'Pending'){
					return '<div class="btn bg-pending btn-xs no-margin"><i class="fa fa-exclamation-triangle"></i> ' + myLabel.pending + '</div>';
				}
			}
			
			var buttonOpts = [];
			var columnOpts = [];
			var actionOpts = [];
			var select = false;
			if(pjGrid.hasUpdate)
			{
				buttonOpts.push({type: "edit", url: "index.php?controller=pjAdminReservations&action=pjActionUpdate&id={:id}"});
			}
			if(pjGrid.hasDeleteSingle)
			{
				buttonOpts.push({type: "delete", url: "index.php?controller=pjAdminReservations&action=pjActionDeleteReservation&id={:id}"});
			}
			columnOpts.push({text: myLabel.property, type: "text", sortable: true, editable: false});
			columnOpts.push({text: myLabel.date_fromto, type: "text", sortable: true, editable: false, renderer: formatDateTime});
			columnOpts.push({text: myLabel.name_email, type: "text", sortable: true, editable: false, renderer: formatNameEmail});
			columnOpts.push({text: myLabel.nights, type: "text", sortable: false, editable: false});
			columnOpts.push({text: myLabel.uuid, type: "text", sortable: true, editable: false});
			columnOpts.push({text: myLabel.status, type: "text", sortable: true, editable: false, renderer: formatStatus});
			
			if(pjGrid.hasDeleteMulti)
			{
				actionOpts.push({text: myLabel.delete_selected, url: "index.php?controller=pjAdminReservations&action=pjActionDeleteReservationBulk", render: true, confirmation: myLabel.delete_confirmation});
			}
			
			if (actionOpts.length) {
				select = {
					field: "id",
					name: "record[]"
				};
			}
			var $grid = $("#grid").datagrid({
				buttons: buttonOpts,
				columns: columnOpts,
				dataUrl: "index.php?controller=pjAdminReservations&action=pjActionGetReservation" + pjGrid.queryString,
				dataType: "json",
				fields: ['listing_title', 'date_from', 'name', 'nights', 'uuid', 'status'],
				paginator: {
					actions: actionOpts,
					gotoPage: true,
					paginate: true,
					total: true,
					rowCount: true
				},
				saveUrl: "index.php?controller=pjAdminReservations&action=pjActionSaveReservation&id={:id}",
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
					listing_id: $this.find("option:selected", "select[name='listing_id']").val(),
					page: 1
				});
				$grid.datagrid("option", "cache", cache);
				$grid.datagrid("load", "index.php?controller=pjAdminReservations&action=pjActionGetReservation", content.column, content.direction, content.page, content.rowCount);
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
				$grid.datagrid("load", "index.php?controller=pjAdminReservations&action=pjActionGetReservation", content.column, content.direction, content.page, content.rowCount);
				return false;
			}).on("reset", ".frm-filter-advanced", function (e) {
				if (e && e.preventDefault) {
					e.preventDefault();
				}
				var $frm = $('.frm-filter-advanced');
				$frm.find("select[name='status']").val('');
				$frm.find("select[name='listing_id']").val('').trigger("change");
				$frm.find("input[name='uuid']").val('');
				$frm.find("input[name='date_from']").val('');
				$frm.find("input[name='date_to']").val('');
				$(".btn-advance-search").trigger("click");
				$('.frm-filter-advanced').submit();
				return false;
			}).on("change", "#filter_status", function (e) {
				var $this = $(this),
					content = $grid.datagrid("option", "content"),
					cache = $grid.datagrid("option", "cache");
				$.extend(cache, {
					status: $this.val(),
					page: 1
				});
				$grid.datagrid("option", "cache", cache);
				$grid.datagrid("load", "index.php?controller=pjAdminReservations&action=pjActionGetReservation", content.column, content.direction, content.page, content.rowCount);
				return false;
			});
			
		}
		
		if($frmScheduler.length > 0)
		{
			function getScheduler()
			{
				var params = '';
				if($frmScheduler.find('input[name="date"]').length > 0)
				{
					params += "&date=" + $frmScheduler.find('input[name="date"]').val();
					params += "&page=" + $frmScheduler.find('input[name="page"]').val();
					params += "&rowCount=" + $frmScheduler.find('select[name="rowCount"]').val();
				}
				$.get("index.php?controller=pjAdminReservations&action=pjActionGetScheduler" + params).done(function (data) {
					$frmScheduler.html(data);
				});
			}
			
			getScheduler();
			
			$frmScheduler.on('click', '.pjVrMonthNav', function(e){
				if (e && e.preventDefault) {
					e.preventDefault();
				}
				var date = $(this).attr('data-date');
				$frmScheduler.find('input[name="date"]').val(date);
				getScheduler();
			}).on('click', '.pj-paginator', function(e){
				if (e && e.preventDefault) {
					e.preventDefault();
				}
				var page = $(this).attr('data-page');
				$frmScheduler.find('input[name="page"]').val(page);
				getScheduler();
			}).on('change', '.pj-selector-row-count', function(e){
				if (e && e.preventDefault) {
					e.preventDefault();
				}
				getScheduler();
			}).on('change', '.pj-selector-goto', function(e){
				var page = $(this).val();
				page = Number(page);
				var min = parseInt($(this).attr('data-min'), 10);
				var max = parseInt($(this).attr('data-max'), 10);
				if (page >= min && page <= max) {
					getScheduler();
				}
			});
		}
		
		if ($("#export_grid").length > 0 && datagrid) 
		{
			var $grid = $("#export_grid").datagrid({
				buttons: [{type: "eye", url: "index.php?controller=pjFront&action=pjActionExportFeed{:params}", 'target' : "_blank"},
				          {type: "delete", url: "index.php?controller=pjAdminReservations&action=pjActionDeletePassword&id={:id}"}
				          ],
				columns: [{text: myLabel.format, type: "text", sortable: false, editable: false},
				          {text: myLabel.reservations, type: "text", sortable: false, editable: false},
				          {text: myLabel.period, type: "text", sortable: false, editable: false}
				          ],
				dataUrl: "index.php?controller=pjAdminReservations&action=pjActionGetPassword" + pjGrid.queryString,
				dataType: "json",
				fields: ['format', 'type', 'period'],
				paginator: {
					actions: [
					   {text: myLabel.delete_selected, url: "index.php?controller=pjAdminReservations&action=pjActionDeletePasswordBulk", render: true, confirmation: myLabel.delete_confirmation}
					],
					gotoPage: true,
					paginate: true,
					total: true,
					rowCount: true
				},
				saveUrl: "index.php?controller=pjAdminReservations&action=pjActionSavePassword&id={:id}",
				select: {
					field: "id",
					name: "record[]",
					cellClass: 'cell-width-2'
					
				}
			});
		}
		
		$(document).on("click", ".pj-form-field-icon-date", function (e) {
			$(this).parent().siblings("input[type='text']").datepicker("show");
		}).on("change", "#listing_id", function (e) {
			var $form = $(this).closest("form");
			checkDays($form);
			$.get("index.php?controller=pjAdminReservations&action=pjActionGetPMs&listing_id=" + $(this).val()).done(function (data) {
				$('#payment-method-wrapper').html(data);
			});
			return false;
		}).on("click", ".reminder-email", function (e) {
			if (e && e.preventDefault) {
				e.preventDefault();
			}
			var reservation_id = $(this).attr('data-id');
			var document_id = 0;
			var $emailContentWrapper = $('#emailContentWrapper');
			
			$('#btnSendEmailConfirm').attr('data-reservation_id', reservation_id);
			
			$emailContentWrapper.html("");
			$.get("index.php?controller=pjAdminReservations&action=pjActionEmailConfirmation", {
				"reservation_id": reservation_id
			}).done(function (data) {
				$emailContentWrapper.html(data);
				if(data.indexOf("pjResendAlert") == -1)
				{
					myTinyMceInit.call(null, 'textarea#mceEditor', 'mceEditor');
					validator = $emailContentWrapper.find("form").validate({});
					$('#btnSendEmailConfirm').show();
				}else{
					$('#btnSendEmailConfirm').hide();
				}	
				$('#confirmEmailModal').modal('show');
			});
			return false;
		}).on("click", "#btnSendEmailConfirm", function (e) {
			if (e && e.preventDefault) {
				e.preventDefault();
			}
			var $this = $(this);
			var $emailContentWrapper = $('#emailContentWrapper');
			if (validator.form()) {
				$('#mceEditor').html( tinymce.get('mceEditor').getContent() );
				$(this).attr("disabled", true);
				var l = Ladda.create(this);
			 	l.start();
				$.post("index.php?controller=pjAdminReservations&action=pjActionEmailConfirmation", $emailContentWrapper.find("form").serialize()).done(function (data) {
					if (data.status == "OK") {
						$('#confirmEmailModal').modal('hide');
					} else {
						$('#confirmEmailModal').modal('hide');
					}
					$this.attr("disabled", false);
					l.stop();
				});
			}
			return false;
		}).on("click", ".reminder-sms", function (e) {
			if (e && e.preventDefault) {
				e.preventDefault();
			}
			var reservation_id = $(this).attr('data-id');
			var document_id = 0;
			var $smsContentWrapper = $('#smsContentWrapper');
			
			$('#btnSendSmsConfirm').attr('data-reservation_id', reservation_id);
			
			$smsContentWrapper.html("");
			$.get("index.php?controller=pjAdminReservations&action=pjActionSmsConfirmation", {
				"reservation_id": reservation_id
			}).done(function (data) {
				$smsContentWrapper.html(data);				
				if(data.indexOf("pjResendSmsAlert") == -1)
				{
					validator = $smsContentWrapper.find("form").validate({});
					$('#btnSendSmsConfirm').show();
				}else{
					$('#btnSendSmsConfirm').hide();
				}	
				$('#confirmSmsModal').modal('show');
			});
			return false;
		}).on("click", "#btnSendSmsConfirm", function (e) {
			if (e && e.preventDefault) {
				e.preventDefault();
			}
			var $this = $(this);
			var $smsContentWrapper = $('#smsContentWrapper');
			if (validator.form()) {
				$(this).attr("disabled", true);
				var l = Ladda.create(this);
			 	l.start();
				$.post("index.php?controller=pjAdminReservations&action=pjActionSmsConfirmation", $smsContentWrapper.find("form").serialize()).done(function (data) {
					if (data.status == "OK") {
						$('#confirmSmsModal').modal('hide');
					} else {
						$('#confirmSmsModal').modal('hide');
					}
					$this.attr("disabled", false);
					l.stop();
				});
			}
			return false;
		}).on("change", "#export_period", function (e) {
			var period = $(this).val();
			if(period == 'last')
			{
				$('#last_label').show();
				$('#next_label').hide();
			}else{
				$('#last_label').hide();
				$('#next_label').show();
			}
		}).on("focus", "#reservations_feed", function (e) {
			$(this).select();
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
		
		function myTinyMceInit(pSelector, pValue) {
			tinymce.init({
				relative_urls : false,
				remove_script_host : false,
				convert_urls : true,
				browser_spellcheck : true,
			    contextmenu: false,
			    selector: pSelector,
			    theme: "modern",
			    height: 300,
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
			if (tinymce.editors.length) {							
				tinymce.execCommand('mceAddEditor', true, pValue);
			}
		}
		$("#confirmEmailModal").on("hidden.bs.modal", function () {
        	if (tinymce.editors.length > 0) 
			{
		        tinymce.execCommand('mceRemoveEditor',true, "mceEditor");
		    }
        });
	});
})(jQuery_1_8_2);