
"use strict";
$(document).ready(function(){
    
    // Mobile navigation fix for parcel menu
    function fixMobileParcelMenu() {
        if ($(window).width() <= 768) {
            // Ensure parcel menu toggle works properly on mobile
            $('[data-target="#parcel-menu"]').off('click.parcelMobile').on('click.parcelMobile', function(e) {
                e.preventDefault();
                e.stopPropagation();
                
                var $target = $($(this).attr('data-target'));
                var $this = $(this);
                
                if ($target.hasClass('show')) {
                    $target.removeClass('show').addClass('collapsing');
                    $this.attr('aria-expanded', 'false');
                    setTimeout(function() {
                        $target.removeClass('collapsing').addClass('collapse');
                    }, 300);
                } else {
                    $target.removeClass('collapse').addClass('collapsing');
                    $this.attr('aria-expanded', 'true');
                    setTimeout(function() {
                        $target.removeClass('collapsing').addClass('collapse show');
                    }, 300);
                }
            });
        } else {
            // Remove mobile specific handlers on desktop
            $('[data-target="#parcel-menu"]').off('click.parcelMobile');
        }
    }
    
    // Initialize on load
    fixMobileParcelMenu();
    
    // Reinitialize on window resize
    $(window).on('resize', function() {
        fixMobileParcelMenu();
    });
    
    // Parcel status update confarmation
    $(".parcel_status_update_button").on('click',function(e){
        e.preventDefault();
        var self = $(this);
        Swal.fire({
        text: 'Do you want to update this?',
        position: 'top',
        showOkButton: true,
        showCancelButton: true,
        confirmButtonText: 'Yes',
        denyButtonText: `Cancel`,
        }).then((result) => {
        if (result.isConfirmed) {
            location.href = self.attr('href');
        }
        })
    });

    $(".default_shop_button").on('click',function(e){
        e.preventDefault();
        var self = $(this);
        Swal.fire({
            text: 'Do you want to update this?',
            position: 'top',
            showOkButton: true,
            showCancelButton: true,
            confirmButtonText: 'Yes',
            denyButtonText: `Cancel`,
        }).then((result) => {
            if (result.isConfirmed) {
                location.href = self.attr('href');
            }
        })
    });

  // start
  $('form#delete').on('submit', function (e) {
    var title = $(this).data('title');
    e.preventDefault();
    var form = this;

    Swal.fire({
      text: title,
      position: 'top',
      showOkButton: true,
      showCancelButton: true,
      confirmButtonText: yes,
      cancelButtonText: cancel,
    }).then((result) => {
      if (result.isConfirmed){
        form.submit();
      }
    })
  });
  // end

  $('[data-toggle="datepicker"]').datepicker({
    format: 'yyyy-mm-dd'
  });
  $("#merchant_registration_submit").prop('disabled', true);

  $('#merchant_registration_checkbox').on('change', function() {
    if($(this).is(":checked"))
      $("#merchant_registration_submit").prop('disabled', false);
    else
      $("#merchant_registration_submit").prop('disabled', true);
  });
  $(".select2").select2();
});

