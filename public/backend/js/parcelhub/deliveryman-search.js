"use strict";

$(document).ready(function(){
    
    // Set up CSRF token for AJAX requests
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    
    // Initialize Select2 for delivery man assignment modal
    $("#deliveryman").select2({
        ajax: {
            url: $("#deliveryman").data('url'),
            type: "POST",
            dataType: 'json',
            delay: 250,
            data: function (params) {
                return {
                    search: params.term,
                    searchQuery: true,
                    _token: $('meta[name="csrf-token"]').attr('content')
                };
            },
            processResults: function (response) {
                console.log('Delivery man search response:', response);
                return {
                    results: response
                };
            },
            cache: true
        }
    });

    // Initialize Select2 for pickup man assignment modal  
    $("#delivery_man_search_assign").select2({
        ajax: {
            url: $("#delivery_man_search_assign").data('url'),
            type: "POST",
            dataType: 'json',
            delay: 250,
            data: function (params) {
                return {
                    search: params.term,
                    searchQuery: true,
                    _token: $('meta[name="csrf-token"]').attr('content')
                };
            },
            processResults: function (response) {
                console.log('Pickup man search response:', response);
                return {
                    results: response
                };
            },
            cache: true
        }
    });

    // Reinitialize Select2 when modals are shown
    $('#delivery_man_assign_modal').on('shown.bs.modal', function () {
        $("#deliveryman").select2({
            dropdownParent: $('#delivery_man_assign_modal'),
            ajax: {
                url: $("#deliveryman").data('url'),
                type: "POST",
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return {
                        search: params.term,
                        searchQuery: true,
                        _token: $('meta[name="csrf-token"]').attr('content')
                    };
                },
                processResults: function (response) {
                    console.log('Delivery man modal search response:', response);
                    return {
                        results: response
                    };
                },
                cache: true
            }
        });
    });

    $('#pickup_assign_modal').on('shown.bs.modal', function () {
        var $select = $("#delivery_man_search_assign");
        
        // Check if the field already has a value (pre-populated)
        var hasPreSelectedValue = $select.val() && $select.find('option:selected').length > 0;
        
        if (!hasPreSelectedValue) {
            // Initialize Select2 only if no pre-selected value
            $select.select2({
                dropdownParent: $('#pickup_assign_modal'),
                ajax: {
                    url: $select.data('url'),
                    type: "POST",
                    dataType: 'json',
                    delay: 250,
                    data: function (params) {
                        return {
                            search: params.term,
                            searchQuery: true,
                            _token: $('meta[name="csrf-token"]').attr('content')
                        };
                    },
                    processResults: function (response) {
                        console.log('Pickup man modal search response:', response);
                        return {
                            results: response
                        };
                    },
                    cache: true
                }
            });
        } else {
            // Reinitialize Select2 with existing data but maintain the selected value
            $select.select2({
                dropdownParent: $('#pickup_assign_modal'),
                ajax: {
                    url: $select.data('url'),
                    type: "POST",
                    dataType: 'json',
                    delay: 250,
                    data: function (params) {
                        return {
                            search: params.term,
                            searchQuery: true,
                            _token: $('meta[name="csrf-token"]').attr('content')
                        };
                    },
                    processResults: function (response) {
                        console.log('Pickup man modal search response:', response);
                        return {
                            results: response
                        };
                    },
                    cache: true
                }
            });
            console.log('✅ Select2 initialized with pre-selected value:', $select.val());
        }
    });

    $('#pickup_re_schedule_modal').on('shown.bs.modal', function () {
        var $select = $("#delivery_man_search_reschedule");
        
        // Check if the field already has a value (pre-populated)
        var hasPreSelectedValue = $select.val() && $select.find('option:selected').length > 0;
        
        if (!hasPreSelectedValue) {
            // Initialize Select2 only if no pre-selected value
            $select.select2({
                dropdownParent: $('#pickup_re_schedule_modal'),
                ajax: {
                    url: $select.data('url'),
                    type: "POST",
                    dataType: 'json',
                    delay: 250,
                    data: function (params) {
                        return {
                            search: params.term,
                            searchQuery: true,
                            _token: $('meta[name="csrf-token"]').attr('content')
                        };
                    },
                    processResults: function (response) {
                        console.log('Pickup reschedule search response:', response);
                        return {
                            results: response
                        };
                    },
                    cache: true
                }
            });
        } else {
            // Reinitialize Select2 with existing data but maintain the selected value
            $select.select2({
                dropdownParent: $('#pickup_re_schedule_modal'),
                ajax: {
                    url: $select.data('url'),
                    type: "POST",
                    dataType: 'json',
                    delay: 250,
                    data: function (params) {
                        return {
                            search: params.term,
                            searchQuery: true,
                            _token: $('meta[name="csrf-token"]').attr('content')
                        };
                    },
                    processResults: function (response) {
                        console.log('Pickup reschedule search response:', response);
                        return {
                            results: response
                        };
                    },
                    cache: true
                }
            });
            console.log('✅ Select2 initialized with pre-selected value:', $select.val());
        }
    });

    $('#transfer_to_hub_modal').on('shown.bs.modal', function () {
        $("#transfer_delivery_man").select2({
            dropdownParent: $('#transfer_to_hub_modal'),
            ajax: {
                url: $("#transfer_delivery_man").data('url'),
                type: "POST",
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return {
                        search: params.term,
                        searchQuery: true,
                        _token: $('meta[name="csrf-token"]').attr('content')
                    };
                },
                processResults: function (response) {
                    console.log('Transfer delivery man search response:', response);
                    return {
                        results: response
                    };
                },
                cache: true
            }
        });
    });
});
