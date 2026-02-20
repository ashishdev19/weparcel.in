"use strict";
$(document).ready(function(){

    $( "#shopID" ).select2();
    $( "#category_id" ).select2();
    $( "#weightID" ).select2();

    // Form submission handler
    $('#basicform').on('submit', function(e) {
        e.preventDefault();
        
        // Required fields
        const requiredFields = {
            'merchant_id': 'Merchant',
            'category_id': 'Category',
            'customer_name': 'Customer Name',
            'customer_address': 'Customer Address',
            'customer_phone': 'Customer Phone',
            'parcel_payment_method': 'Payment Method'
        };

        let isValid = true;
        let firstError = null;

        // Check each required field
        Object.keys(requiredFields).forEach(field => {
            const value = $(`[name="${field}"]`).val();
            if (!value || value.trim() === '') {
                isValid = false;
                const errorMsg = `${requiredFields[field]} is required`;
                if (!firstError) firstError = errorMsg;
                
                // Show error message
                const input = $(`[name="${field}"]`);
                input.addClass('is-invalid');
                if (!input.next('.invalid-feedback').length) {
                    input.after(`<div class="invalid-feedback">${errorMsg}</div>`);
                }
            } else {
                $(`[name="${field}"]`).removeClass('is-invalid').next('.invalid-feedback').remove();
            }
        });

        if (!isValid) {
            toastr.error(firstError);
            return false;
        }

        // If all validations pass, submit the form
        this.submit();
    });

    $( "#merchant_id" ).select2({
        ajax: {
            url: merchantUrl,
            type: "POST",
            dataType: 'json',
            delay: 250,
            data: function (params) {
                return {
                    search: params.term,
                    searchQuery: true
                };
            },
            processResults: function (response) {
                return {
                    results: response
                };
            },
            cache: true
        }
    });

});

$(document).on('change', '#merchant_id', function () {

    var url = $(this).data('url');
    $.ajax({
        type : 'POST',
        url : url,
        data : {'id': $(this).val(),'shop':true},
        dataType : "html",
        success : function (data) {
            $('#shopID').html(data);
            shop(url);
            deliveryCharge();

        }
    });

    cod();
});


//cod charge dynamic
 function cod() {

    $.ajax({
        type : 'POST',
        url : $('#merchanturl').data('url'),
        data : {'merchant_id': $('#merchant_id').val()},
        dataType : "json",
        success : function (data) {
            $('#inside_city').val(data.inside_city);
            $('#sub_city').val(data.sub_city);
            $('#outside_city').val(data.outside_city);

        }
    });
 }
 //end cod charge dynamic

$(document).on('change', '#shopID', function () {
    var url = $(this).data('url');
    shop(url)
});

function shop(url){
    var shop_id = $("select#shopID option").filter(":selected").val();
    $.ajax({
        type : 'POST',
        url : url,
        data : {'id': shop_id,'shop':false},
        dataType : "html",
        success : function (data) {
            var shop = JSON.parse(data);
            $('#pickup_phone').val(shop.contact_no);
            $('#pickup_address').val(shop.address);
            $('#pickup_lat').val(shop.merchant_lat);
            $('#pickup_long').val(shop.merchant_long);
        }
    });
}
$('#categoryWeight').hide();
$('#weightID').hide();
$(document).on('change', '#category_id', function () {
    console.log($(this).val());
    var category_id = $(this).val();
    if(category_id !==''){
        $.ajax({
            type : 'POST',
            url : $(this).data('url'),
            data : {'category_id': $(this).val()},
            dataType : "html",
            success : function (data) {
                if(category_id == '1'){
                    $('#categoryWeight').show();
                    $('#weightID').show();
                    $('#weightID').html(data);
                    $( "#weightID" ).select2();
                    $('#weightID').attr('required');
                }else {
                    $('#categoryWeight').hide();
                    $('#weightID').hide();
                }
                deliveryCharge();
            }
        });

    }
});

$(document).on('change', '#weightID', function () {
    deliveryCharge();
});

$('#packagingShow').hide();
$(document).on('change', '#packaging_id', function () {
    var amount = parseFloat($("select#packaging_id option").filter(":selected").data('packagingamount'));
    console.log(amount);
    if(isNaN(amount) || amount === ''){
        $('#packagingShow').hide();
        amount = 0;
    }else{
        $('#packagingShow').show();
    }

    $('#packagingAmount').text(amount);
    totalSum();

});

$('.hideShowLiquidFragile').hide();
function processCheck(event) {
    var liquidFragileAmount = 0;
    if($('#fragileLiquid').is(':checked')) {
        $('.hideShowLiquidFragile').show();
        liquidFragileAmount = parseFloat($('#fragileLiquid').data('amount'));
        $('#liquidFragileAmount').text(liquidFragileAmount.toFixed(2));
    } else {
        $('.hideShowLiquidFragile').hide();
        liquidFragileAmount = 0;
        $('#liquidFragileAmount').text(liquidFragileAmount.toFixed(2));
    }
    totalSum();
}


function percentage(totalAmount,percentageAmount) {
     return totalAmount * (percentageAmount / 100);
}

$(document).on('keyup change', '#cash_collection', function () {
    var cash_collection =  parseFloat($(this).val());
    if(cash_collection === '' || isNaN(cash_collection)){
        $('#totalCashCollection').text('0.00');
        $('#codChargeAmount').text('0.00');
    }else {
        var codAmount = percentage(cash_collection, 0);
        $('#codChargeAmount').text(codAmount.toFixed(2));
        $('#totalCashCollection').text(cash_collection);
    }
    totalSum();
});

function deliveryCharge() {
    var merchant_id = $("select#merchant_id option").filter(":selected").val();
    var category_id = $("select#category_id option").filter(":selected").val();
    var weight = $("select#weightID option").filter(":selected").val();

    if(merchant_id !=='' && category_id !==''){
        $.ajax({
            type : 'POST',
            url : deliverChargeUrl,
            data : {'merchant_id': merchant_id,'category_id':category_id,'weight':weight},
            dataType : "json",
            success : function (data) {
                $('#deliveryChargeAmount').text(data);
                totalSum();
            }
        });
    }
}

function merchant(){
    var merchant_id = $("select#merchant_id option").filter(":selected").val();

    if(merchant_id !== ''){
        $.ajax({
            type : 'POST',
            url : merchantUrl,
            data : {'search': merchant_id,'searchQuery': false},
            dataType : "json",
            success : function (data) {
                var cash_collection = parseFloat($('#cash_collection').val());
                if(isNaN(cash_collection)){
                    cash_collection = 0;
                }
                var merchantCodCharge = 0;
                var codAmount = parseFloat(percentage(cash_collection, 0));
                
                $('#merchantVat').val(data[0].vat);
                document.getElementById('#merchantCodCharge').value = merchantCodCharge;
            }
        });
    }
}

function totalSum() {
    merchant();
   var totalCashCollection          =  parseFloat($('#totalCashCollection').text());
   var deliveryChargeAmount         =  parseFloat($('#deliveryChargeAmount').text());
   var codChargeAmount              =  parseFloat($('#codChargeAmount').text());
   var vatTex                       = parseFloat($('#merchantVat').val());
   var merchantCodCharge            = parseFloat( $('#merchantCodCharge').val());
   var liquidFragileAmount          =  parseFloat($('#liquidFragileAmount').text());
   var packagingAmount              =  parseFloat($('#packagingAmount').text());
   var totalAmount = (codChargeAmount+deliveryChargeAmount+liquidFragileAmount+packagingAmount);
   var vat = percentage(totalAmount, vatTex);
    $('#VatAmount').text(vat.toFixed(2));
    $('#totalDeliveryChargeAmount').text(totalAmount.toFixed(2));
    totalAmount +=vat;
   var totalCurrentAmount = (totalCashCollection-totalAmount);
   $('#netPayable').text(totalAmount.toFixed(2));
   $('#currentPayable').text(totalCurrentAmount.toFixed(2));
   var totalDeliveryChargeAmount     =  parseFloat($('#totalDeliveryChargeAmount').text());
   var currentPayable                =  parseFloat($('#currentPayable').text());
   var VatAmount                    =  parseFloat($('#VatAmount').text());
   var obj = {'vatTex':vatTex,'merchantCodCharge':merchantCodCharge,'totalCashCollection':totalCashCollection,'deliveryChargeAmount':deliveryChargeAmount,'codChargeAmount':codChargeAmount,'VatAmount':VatAmount,'liquidFragileAmount':liquidFragileAmount,'packagingAmount':packagingAmount,'totalDeliveryChargeAmount':totalDeliveryChargeAmount,'currentPayable':currentPayable}
   $('#chargeDetails').val(JSON.stringify(obj));
}


