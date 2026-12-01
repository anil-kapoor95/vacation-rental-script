var jQuery_1_8_2 = jQuery_1_8_2 || jQuery.noConflict();
(function ($, undefined) {
	$(function () {
		var validate = ($.fn.validate !== undefined),
			datagrid = ($.fn.datagrid !== undefined),
			$frmCreate = $("#frmCreateVoucher"),
			$frmUpdate = $("#frmUpdateVoucher");
		
		function bindForm($frm, withId) {
			if (!$frm.length || !validate) {
				return;
			}
			$.validator.addMethod("vchFormat", function (value, element) {
				return this.optional(element) || /^[A-Za-z0-9_.\-]+$/.test($.trim(value));
			}, myLabel.code_format);
			$frm.find("input[name='code']").on("blur", function () {
				$(this).val($.trim($(this).val()).toUpperCase());
			});
			var codeRule = {
				required: true,
				vchFormat: true,
				remote: {
					url: "index.php?controller=pjAdminVouchers&action=pjActionCheckCode",
					data: {
						listing_id: function () {
							var ids = $frm.find("input[name='listing_id[]']").map(function () { return this.value; }).get();
							return ids.join(",");
						},
						code: function () { return $.trim($frm.find("input[name='code']").val()); },
						id: function () { return withId ? $frm.find("input[name='id']").val() : 0; }
					}
				}
			};
			$frm.validate({
				rules: {
					"code": codeRule,
					"discount": {number: true, min: 0.01}
				},
				messages: {
					"code": {remote: myLabel.code_exists}
				},
				onkeyup: false,
				submitHandler: function (form) {
					$(form).find("input[name='code']").val($.trim($(form).find("input[name='code']").val()).toUpperCase());
					if (!$(form).find("input[name='listing_id[]']").length) {
						$(form).find(".vch-props-error").show();
						return false;
					}
					var lb = $(form).find('.ladda-button');
					if (lb.length > 0) {
						lb.ladda().ladda('start');
					}
					form.submit();
				}
			});
			$frm.find("select[name='listing_id']").on("change", function () {
				$frm.find("input[name='code']").valid();
			});
			$frm.on("vch:change", function () {
				$frm.find("input[name='code']").valid();
			});
			$frm.find("select[name='type']").on("change", function () {
				var pct = $(this).val() == 'percent';
				$frm.find(".voucher-addon-pct").toggle(pct);
				$frm.find(".voucher-addon-amt").toggle(!pct);
				var $d = $frm.find("input[name='discount']");
				if (pct) { $d.attr("max", 100); } else { $d.removeAttr("max"); }
			}).trigger("change");
			$frm.find("select[name='valid']").on("change", function () {
				var val = $(this).val();
				$frm.find(".voucher-box-recurring").toggle(val == 'recurring');
				$frm.find(".voucher-box-range").toggle(val != 'fixed');
				$frm.find(".voucher-label-from").toggle(val != 'fixed');
				$frm.find(".voucher-label-date").toggle(val == 'fixed');
				$frm.find("input[name='valid_from']").prop("required", val == 'fixed');
			}).trigger("change");
		}
		bindForm($frmCreate, false);
		bindForm($frmUpdate, true);
		
		if ($("#grid").length > 0 && datagrid) {
			var editable = false, buttons = [];
			if (pjGrid.has_update) {
				editable = true;
				buttons.push({type: "edit", url: "index.php?controller=pjAdminVouchers&action=pjActionUpdate&id={:id}"});
			}
			if (pjGrid.has_delete) {
				buttons.push({type: "delete", url: "index.php?controller=pjAdminVouchers&action=pjActionDeleteVoucher&id={:id}"});
			}
			var actions = [];
			if (pjGrid.has_delete_bulk) {
				actions.push({text: myLabel.delete_selected, url: "index.php?controller=pjAdminVouchers&action=pjActionDeleteVoucherBulk", render: true, confirmation: myLabel.delete_confirmation});
			}
			if (pjGrid.has_update) {
				actions.push({text: myLabel.revert_status, url: "index.php?controller=pjAdminVouchers&action=pjActionStatusVoucher", render: true});
			}
			var select = false;
			if (actions.length) {
				select = {field: "id", name: "record[]", cellClass: 'cell-width-2'};
			}
			function esc(v) { return $("<div/>").text(v == null ? "" : v).html(); }
			function fmtCode(val) { return '<span class="vch-code-chip"><i class="fa fa-ticket"></i> ' + esc(val) + '</span>'; }
			function fmtProps(val) {
				return $.map(String(val || "").split(", "), function (t) { return t === "" ? "" : '<span class="vch-prop-chip">' + esc(t) + '</span>'; }).join("");
			}
			function fmtDiscount(val) { return '<span class="vch-disc-badge">' + esc(val) + '</span>'; }
			function fmtValidity(val) { return '<span class="vch-valid-text"><i class="fa fa-calendar-o"></i> ' + esc(val) + '</span>'; }
			var columns = [{text: myLabel.code, type: "text", sortable: true, editable: false, renderer: fmtCode},
			               {text: myLabel.property, type: "text", sortable: true, editable: false, renderer: fmtProps}],
				fields = ['code', 'listing_title'];
			if (pjGrid.is_admin) {
				columns.push({text: myLabel.owner, type: "text", sortable: true, editable: false});
				fields.push('owner_name');
			}
			columns.push({text: myLabel.discount, type: "text", sortable: true, editable: false, renderer: fmtDiscount});
			columns.push({text: myLabel.validity, type: "text", sortable: true, editable: false, renderer: fmtValidity});
			columns.push({text: myLabel.status, type: "toggle", sortable: true, editable: editable, positiveLabel: myLabel.active, positiveValue: "T", negativeLabel: myLabel.inactive, negativeValue: "F"});
			fields.push('discount_text', 'validity', 'status');
			
			var $grid = $("#grid").datagrid({
				buttons: buttons,
				columns: columns,
				dataUrl: "index.php?controller=pjAdminVouchers&action=pjActionGetVoucher",
				dataType: "json",
				fields: fields,
				paginator: {actions: actions, gotoPage: true, paginate: true, total: true, rowCount: true},
				saveUrl: "index.php?controller=pjAdminVouchers&action=pjActionSaveVoucher&id={:id}",
				select: select
			});
			
			function reload(extra) {
				var content = $grid.datagrid("option", "content"),
					cache = $grid.datagrid("option", "cache");
				$.extend(cache, extra, {page: 1});
				$grid.datagrid("option", "cache", cache);
				$grid.datagrid("load", $grid.data('datagrid').settings.dataUrl, content.column, content.direction, 1, content.rowCount);
			}
			$(document).on("click", ".btn-all", function (e) {
				e.preventDefault();
				$(this).addClass("btn-primary active").removeClass("btn-default").siblings(".btn").removeClass("btn-primary active").addClass("btn-default");
				$(".frm-filter").find("input[name='q']").val("");
				$(".frm-filter select").val("");
				reload({status: "", q: "", listing_id: "", owner_id: ""});
			}).on("click", ".btn-filter", function (e) {
				e.preventDefault();
				var $this = $(this), obj = {status: ""};
				$this.addClass("btn-primary active").removeClass("btn-default").siblings(".btn").removeClass("btn-primary active").addClass("btn-default");
				obj[$this.data("column")] = $this.data("value");
				reload(obj);
			}).on("submit", ".frm-filter", function (e) {
				e.preventDefault();
				reload({q: $(this).find("input[name='q']").val()});
				return false;
			}).on("change", "#filter_listing_id, #filter_owner_id", function () {
				reload({listing_id: $("#filter_listing_id").val() || "", owner_id: $("#filter_owner_id").val() || ""});
			});
		}
	});
})(jQuery_1_8_2);
