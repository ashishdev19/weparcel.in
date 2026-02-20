@extends('backend.partials.master')
@section('title')
    {{ __('parcelhub.title') }} {{ __('levels.list') }}
@endsection
@section('maincontent')
    <!-- wrapper  -->
    <div class="container-fluid dashboard-content">
        <!-- page header -->
        <div class="row">
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="page-header">
                    <div class="page-breadcrumb">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('hub-panel.dashboard') }}" class="breadcrumb-link">{{ __('menus.dashboard') }}</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('hub-panel.parcelhub.index') }}" class="breadcrumb-link">{{ __('parcelhub.title') }}</a></li>
                                <li class="breadcrumb-item"><a href="#" class="breadcrumb-link active">{{ __('levels.list') }}</a></li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
        <!-- end page header -->
        
        <div class="row">
            <!-- data table  -->
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                
                <div class="card">
                    <div class="row pl-4 pr-4 pt-4">
                        <div class="col-12 col-xl-6">
                            <form action="{{ route('hub-panel.parcelhub.search') }}" method="get">
                                @csrf
                                <div class="d-flex parcelsearchFlex">
                                    <p class="h3">{{ __('parcelhub.title') }}</p>
                                    <input id="Psearch" class="form-control parcelSearch group-input" name="search" type="text" placeholder="{{ __('levels.search') }}..." value="{{ $request->search }}">
                                    <button type="submit" class="btn btn-sm btn-space btn-primary group-btn" style="margin-bottom: 0px;margin-left:0px!important"><i class="fa fa-filter"></i> {{ __('levels.search') }}</button>
                                </div>
                            </form>
                        </div>
                        <div class="col-12 col-xl-6 mt-2 mt-lg-2 mt-xl-0">
                            <div class="text-right d-flex justify-content-end parcel-index-bulk">
                                {{-- multiple parcel label print --}}
                                <form action="{{ route('hub-panel.parcelhub.multiple.print-label') }}" method="get" target="_blank" id="print_label_form">
                                    @csrf
                                    <div id="print_label_content"></div>
                                    <button type="submit" class="btn btn-sm btn-primary mr-2 multiplelabelprint" data-parcels='' style="display: none">{{ __('levels.print_label') }}</button>
                                </form>
                                {{-- end multiple parcel label print --}}

                                <a href="{{ route('hub-panel.parcelhub.export', ['format' => 'xlsx']) }}" class="btn btn-sm btn-success ml-1" data-toggle="tooltip" data-placement="top" title="Export Excel"><i class="fa fa-download"></i> {{ __('parcel.export_xlsx') }}</a>
                                <a href="{{ route('hub-panel.parcelhub.export', ['format' => 'csv']) }}" class="btn btn-sm btn-success ml-1" data-toggle="tooltip" data-placement="top" title="Export CSV"><i class="fa fa-download"></i> {{ __('parcel.export_csv') }}</a>
                                <a href="{{ route('hub-panel.parcelhub.create') }}" class="btn btn-sm btn-primary ml-1" data-toggle="tooltip" data-placement="top" title="Add"><i class="fa fa-plus"></i> {{ __('levels.add') }}</a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card-body">
                        @if(session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        @if($parcelhubs->count() > 0)
                            <div class="table-responsive">
                                <table id="table" class="table parcelTable" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th class="parcel-index permission-check-box">
                                                <input type="checkbox" id="tick-all" class="form-check-input"/>
                                            </th>
                                            <th>{{ __('###') }}</th>
                                            <th>{{ __('parcelhub.tracking_id') }}</th>
                                            <th>{{ __('parcelhub.sender_info') }}</th>
                                            <th>{{ __('parcelhub.receiver_info') }}</th>
                                            <th>{{ __('parcelhub.payment_method') }}</th>
                                            <th>{{ __('parcelhub.priority') }}</th>
                                            <th>{{ __('parcelhub.status') }}</th>
                                            @if(hasPermission('parcel_status_update') == true)
                                                <th>{{ __('parcel.status_update') }}</th>
                                            @endif
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $i=1;
                                        @endphp
                                        @foreach($parcelhubs as $parcelhub)
                                            <tr>
                                                <td class="parcel-index permission-check-box">
                                                    <input type="checkbox" name="parcels[][{{ $parcelhub->id }}]" value="{{ $parcelhub->id }}" class="common-key form-check-input" />
                                                </td>
                                                <td>
                                                    <div class="row">
                                                        <button tabindex="-1" data-toggle="dropdown" type="button" class="btn btn-sm ml-2 bnone">...</button>
                                                        <div class="dropdown-menu">
                                                            <a href="{{ route('hub-panel.parcelhub.details', $parcelhub->id) }}" class="dropdown-item"><i class="fa fa-eye" aria-hidden="true"></i> {{__('levels.view')}}</a>
                                                            <a href="{{ route('hub-panel.parcelhub.logs', $parcelhub->id) }}" class="dropdown-item"><i class="fas fa-history" aria-hidden="true"></i> {{__('levels.parcel_logs')}}</a>
                                                            <a href="{{ route('hub-panel.parcelhub.clone', $parcelhub->id) }}" class="dropdown-item"><i class="fas fa-clone" aria-hidden="true"></i> {{__('levels.clone')}}</a>
                                                            <a href="{{ route('hub-panel.parcelhub.print', $parcelhub->id) }}" class="dropdown-item"><i class="fas fa-print" aria-hidden="true"></i> {{__('levels.print')}}</a>
                                                            <a href="{{ route('hub-panel.parcelhub.print-label', $parcelhub->id) }}" target="_blank" class="dropdown-item"><i class="fas fa-print" aria-hidden="true"></i> {{__('levels.print_label')}}</a>
                                                            @if($parcelhub->status == 1)
                                                                <a href="{{ route('hub-panel.parcelhub.edit', $parcelhub->id) }}" class="dropdown-item"><i class="fas fa-edit" aria-hidden="true"></i> {{__('levels.edit')}}</a>
                                                                <form id="delete" action="{{ route('hub-panel.parcelhub.delete', $parcelhub->id) }}" method="POST" data-title="{{ __('delete.parcel') }}">
                                                                    @method('DELETE')
                                                                    @csrf
                                                                    <input type="hidden" name="" value="Parcel" id="deleteTitle">
                                                                    <button type="submit" class="dropdown-item"><i class="fa fa-trash" aria-hidden="true"></i> {{ __('levels.delete') }}</button>
                                                                </form>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="badge badge-info">{{ $parcelhub->tracking_id }}</span>
                                                </td>
                                                <td>
                                                    <strong>{{ $parcelhub->sender_name }}</strong><br>
                                                    <small>{{ $parcelhub->sender_phone }}</small><br>
                                                    <small class="text-muted">{{ $parcelhub->sender_city }}</small>
                                                </td>
                                                <td>
                                                    <strong>{{ $parcelhub->receiver_name }}</strong><br>
                                                    <small>{{ $parcelhub->receiver_phone }}</small><br>
                                                    <small class="text-muted">{{ $parcelhub->receiver_city }}</small>
                                                </td>
                                                <td>
                                                    <span class="badge badge-{{ $parcelhub->parcel_payment_method == 'cod' ? 'warning' : 'success' }}">
                                                        {{ $parcelhub->payment_method_name }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="badge badge-{{ $parcelhub->priority_id == 1 ? 'info' : 'danger' }}">
                                                        {{ $parcelhub->priority_name }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="badge badge-{{ $parcelhub->status == 1 ? 'success' : 'secondary' }}">
                                                        {{ $parcelhub->status_name }}
                                                    </span>
                                                    <br>
                                                    <small class="text-muted">{{ $parcelhub->created_at->format('d M Y H:i') }}</small>
                                                </td>
                                                @if(hasPermission('parcel_status_update') == true)
                                                    <td>
                                                        <div class="dropdown">
                                                            <button class="btn btn-sm btn-outline-primary dropdown-toggle" type="button" id="statusDropdown{{ $parcelhub->id }}" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                {{ __('parcel.update_status') }}
                                                            </button>
                                                            <div class="dropdown-menu" aria-labelledby="statusDropdown{{ $parcelhub->id }}">
                                                                <h6 class="dropdown-header">{{ __('parcel.pickup_status') }}</h6>
                                                                <a class="dropdown-item parcelhub-status-update" data-url="{{ route('hub-panel.parcelhub.status.update') }}" data-parcel-id="{{ $parcelhub->id }}" data-status="{{ \App\Enums\ParcelStatus::PICKUP_ASSIGN }}" href="#">
                                                                    <i class="fas fa-truck-loading"></i> {{ __('parcel.pickup_assigned') }}
                                                                </a>
                                                                <a class="dropdown-item parcelhub-status-update" data-url="{{ route('hub-panel.parcelhub.status.update') }}" data-parcel-id="{{ $parcelhub->id }}" data-status="{{ \App\Enums\ParcelStatus::PICKUP_RE_SCHEDULE }}" href="#">
                                                                    <i class="fas fa-calendar-alt"></i> {{ __('parcel.pickup_re_schedule') }}
                                                                </a>
                                                                <a class="dropdown-item parcelhub-status-update" data-url="{{ route('hub-panel.parcelhub.status.update') }}" data-parcel-id="{{ $parcelhub->id }}" data-status="{{ \App\Enums\ParcelStatus::RECEIVED_BY_PICKUP_MAN }}" href="#">
                                                                    <i class="fas fa-user-check"></i> {{ __('parcel.received_by_pickup_man') }}
                                                                </a>
                                                                
                                                                <div class="dropdown-divider"></div>
                                                                <h6 class="dropdown-header">{{ __('parcel.warehouse_status') }}</h6>
                                                                <a class="dropdown-item parcelhub-status-update" data-url="{{ route('hub-panel.parcelhub.status.update') }}" data-parcel-id="{{ $parcelhub->id }}" data-status="{{ \App\Enums\ParcelStatus::RECEIVED_WAREHOUSE }}" href="#">
                                                                    <i class="fas fa-warehouse"></i> {{ __('parcel.received_warehouse') }}
                                                                </a>
                                                                <a class="dropdown-item parcelhub-status-update" data-url="{{ route('hub-panel.parcelhub.status.update') }}" data-parcel-id="{{ $parcelhub->id }}" data-status="{{ \App\Enums\ParcelStatus::TRANSFER_TO_HUB }}" href="#">
                                                                    <i class="fas fa-exchange-alt"></i> {{ __('parcel.transfer_to_hub') }}
                                                                </a>
                                                                <a class="dropdown-item parcelhub-status-update" data-url="{{ route('hub-panel.parcelhub.status.update') }}" data-parcel-id="{{ $parcelhub->id }}" data-status="{{ \App\Enums\ParcelStatus::RECEIVED_BY_HUB }}" href="#">
                                                                    <i class="fas fa-building"></i> {{ __('parcel.received_by_hub') }}
                                                                </a>
                                                                
                                                                <div class="dropdown-divider"></div>
                                                                <h6 class="dropdown-header">{{ __('parcel.delivery_status') }}</h6>
                                                                <a class="dropdown-item parcelhub-status-update" data-url="{{ route('hub-panel.parcelhub.status.update') }}" data-parcel-id="{{ $parcelhub->id }}" data-status="{{ \App\Enums\ParcelStatus::DELIVERY_MAN_ASSIGN }}" href="#">
                                                                    <i class="fa fa-truck"></i> {{ __('parcel.deliveryman_assigned') }}
                                                                </a>
                                                                <a class="dropdown-item parcelhub-status-update" data-url="{{ route('hub-panel.parcelhub.status.update') }}" data-parcel-id="{{ $parcelhub->id }}" data-status="{{ \App\Enums\ParcelStatus::DELIVERY_RE_SCHEDULE }}" href="#">
                                                                    <i class="fas fa-calendar-alt"></i> {{ __('parcel.delivery_re_schedule') }}
                                                                </a>
                                                                <a class="dropdown-item parcelhub-status-update" data-url="{{ route('hub-panel.parcelhub.status.update') }}" data-parcel-id="{{ $parcelhub->id }}" data-status="{{ \App\Enums\ParcelStatus::DELIVERED }}" href="#">
                                                                    <i class="fas fa-handshake"></i> {{ __('parcel.delivered') }}
                                                                </a>
                                                                <a class="dropdown-item parcelhub-status-update" data-url="{{ route('hub-panel.parcelhub.status.update') }}" data-parcel-id="{{ $parcelhub->id }}" data-status="{{ \App\Enums\ParcelStatus::PARTIAL_DELIVERED }}" href="#">
                                                                    <i class="fas fa-box-open"></i> {{ __('parcel.partial_delivered') }}
                                                                </a>
                                                                
                                                                <div class="dropdown-divider"></div>
                                                                <h6 class="dropdown-header">{{ __('parcel.return_status') }}</h6>
                                                                <a class="dropdown-item parcelhub-status-update" data-url="{{ route('hub-panel.parcelhub.status.update') }}" data-parcel-id="{{ $parcelhub->id }}" data-status="{{ \App\Enums\ParcelStatus::RETURN_WAREHOUSE }}" href="#">
                                                                    <i class="fas fa-undo"></i> {{ __('parcel.return_warehouse') }}
                                                                </a>
                                                                <a class="dropdown-item parcelhub-status-update" data-url="{{ route('hub-panel.parcelhub.status.update') }}" data-parcel-id="{{ $parcelhub->id }}" data-status="{{ \App\Enums\ParcelStatus::RETURN_TO_COURIER }}" href="#">
                                                                    <i class="fas fa-share"></i> {{ __('parcel.return_to_courier') }}
                                                                </a>
                                                                <a class="dropdown-item parcelhub-status-update" data-url="{{ route('hub-panel.parcelhub.status.update') }}" data-parcel-id="{{ $parcelhub->id }}" data-status="{{ \App\Enums\ParcelStatus::RETURN_ASSIGN_TO_MERCHANT }}" href="#">
                                                                    <i class="fas fa-user-tie"></i> {{ __('parcel.return_assign_to_merchant') }}
                                                                </a>
                                                                <a class="dropdown-item parcelhub-status-update" data-url="{{ route('hub-panel.parcelhub.status.update') }}" data-parcel-id="{{ $parcelhub->id }}" data-status="{{ \App\Enums\ParcelStatus::RETURNED_MERCHANT }}" href="#">
                                                                    <i class="fas fa-check-circle"></i> {{ __('parcel.returned_merchant') }}
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                @endif
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            
                            <!-- Pagination -->
                            @if($parcelhubs->hasPages())
                                <div class="d-flex justify-content-center mt-3">
                                    {{ $parcelhubs->links() }}
                                </div>
                            @endif
                        @else
                            <div class="text-center py-4">
                                <i class="fa fa-box fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">No parcels found</h5>
                                <p class="text-muted">Start by creating your first parcel.</p>
                                <a href="{{ route('hub-panel.parcelhub.create') }}" class="btn btn-primary">
                                    <i class="fa fa-plus"></i> Create First Parcel
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.bootstrap4.min.css">
    <style>
        .table th {
            background-color: #f8f9fa;
            border-color: #dee2e6;
        }
        .badge {
            font-size: 0.75em;
        }
        .btn-group .btn {
            margin-right: 2px;
        }
        .parcelsearchFlex {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .parcelSearch {
            max-width: 300px;
        }
        .dropdown-menu {
            min-width: 200px;
        }
        .dropdown-item {
            padding: 8px 15px;
        }
        .dropdown-item i {
            margin-right: 8px;
            width: 16px;
        }
        .permission-check-box {
            width: 50px;
        }
        .bnone {
            border: none;
            background: none;
            color: #666;
        }
        .bnone:hover {
            color: #333;
        }
        
        /* Status update dropdown styling */
        .dropdown-menu {
            max-height: 400px;
            overflow-y: auto;
        }
        
        .dropdown-header {
            font-weight: bold;
            color: #495057;
            background-color: #f8f9fa;
            padding: 8px 16px;
            margin: 0;
            border-bottom: 1px solid #dee2e6;
        }
        
        .dropdown-item {
            padding: 8px 16px;
            display: flex;
            align-items: center;
        }
        
        .dropdown-item i {
            margin-right: 8px;
            width: 16px;
            text-align: center;
        }
        
        .dropdown-item:hover {
            background-color: #e9ecef;
        }
        
        .dropdown-divider {
            margin: 4px 0;
        }
        
        /* Status badge colors */
        .badge-warning {
            background-color: #ffc107 !important;
            color: #212529 !important;
        }
        
        .badge-info {
            background-color: #17a2b8 !important;
            color: #fff !important;
        }
        
        .badge-primary {
            background-color: #007bff !important;
            color: #fff !important;
        }
        
        .badge-success {
            background-color: #28a745 !important;
            color: #fff !important;
        }
        
        .badge-danger {
            background-color: #dc3545 !important;
            color: #fff !important;
        }
        
        .badge-secondary {
            background-color: #6c757d !important;
            color: #fff !important;
        }
    </style>
@endpush

@push('scripts')
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap4.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.bootstrap4.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.print.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.colVis.min.js"></script>
    
    <script>
        // Parcelhub status update functionality
        $(document).ready(function() {
            $('.parcelhub-status-update').on('click', function(e) {
                e.preventDefault();
                
                var url = $(this).data('url');
                var parcelId = $(this).data('parcel-id');
                var status = $(this).data('status');
                var button = $(this);
                
                $.ajax({
                    url: url,
                    type: 'POST',
                    data: {
                        parcel_id: parcelId,
                        status: status,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            // Update the status badge in the table
                            var statusCell = button.closest('tr').find('td:nth-child(8)'); // Status column
                            var statusBadge = statusCell.find('.badge');
                            
                            // Update badge color based on status
                            statusBadge.removeClass().addClass('badge');
                            
                            // Determine badge color based on status
                            var badgeClass = 'badge-secondary';
                            if (status == {{ \App\Enums\ParcelStatus::PENDING }}) {
                                badgeClass = 'badge-warning';
                            } else if (status == {{ \App\Enums\ParcelStatus::PICKUP_ASSIGN }} || status == {{ \App\Enums\ParcelStatus::PICKUP_RE_SCHEDULE }}) {
                                badgeClass = 'badge-info';
                            } else if (status == {{ \App\Enums\ParcelStatus::RECEIVED_BY_PICKUP_MAN }} || status == {{ \App\Enums\ParcelStatus::RECEIVED_WAREHOUSE }} || status == {{ \App\Enums\ParcelStatus::TRANSFER_TO_HUB }} || status == {{ \App\Enums\ParcelStatus::RECEIVED_BY_HUB }}) {
                                badgeClass = 'badge-primary';
                            } else if (status == {{ \App\Enums\ParcelStatus::DELIVERY_MAN_ASSIGN }} || status == {{ \App\Enums\ParcelStatus::DELIVERY_RE_SCHEDULE }}) {
                                badgeClass = 'badge-info';
                            } else if (status == {{ \App\Enums\ParcelStatus::DELIVERED }}) {
                                badgeClass = 'badge-success';
                            } else if (status == {{ \App\Enums\ParcelStatus::PARTIAL_DELIVERED }}) {
                                badgeClass = 'badge-warning';
                            } else if (status == {{ \App\Enums\ParcelStatus::RETURN_WAREHOUSE }} || status == {{ \App\Enums\ParcelStatus::RETURN_TO_COURIER }} || status == {{ \App\Enums\ParcelStatus::RETURN_ASSIGN_TO_MERCHANT }} || status == {{ \App\Enums\ParcelStatus::RETURNED_MERCHANT }}) {
                                badgeClass = 'badge-danger';
                            }
                            
                            statusBadge.addClass(badgeClass).text(response.status);
                        } else {
                            toastr.error(response.message);
                        }
                    },
                    error: function(xhr) {
                        toastr.error('Error updating status. Please try again.');
                    }
                });
            });
        });
    </script>
    
    <script>
        $(document).ready(function() {
                         // Initialize DataTable
             $('#table').DataTable({
                 "pageLength": 25,
                 "order": [[7, "desc"]], // Sort by status column (which now contains created_at) descending
                 "language": {
                     "search": "Search:",
                     "lengthMenu": "Show _MENU_ entries per page",
                     "info": "Showing _START_ to _END_ of _TOTAL_ entries",
                     "infoEmpty": "Showing 0 to 0 of 0 entries",
                     "infoFiltered": "(filtered from _MAX_ total entries)",
                     "paginate": {
                         "first": "First",
                         "last": "Last",
                         "next": "Next",
                         "previous": "Previous"
                     }
                 },
                 "dom": 'Bfrtip',
                 "buttons": [
                     
                 ],
                 "searching": false
             });

            // Checkbox functionality
            $('#tick-all').change(function() {
                $('.common-key').prop('checked', $(this).is(':checked'));
                updatePrintButton();
            });

            $('.common-key').change(function() {
                updatePrintButton();
            });

            function updatePrintButton() {
                var checkedBoxes = $('.common-key:checked');
                if (checkedBoxes.length > 0) {
                    $('.multiplelabelprint').show();
                    var parcelIds = checkedBoxes.map(function() {
                        return $(this).val();
                    }).get();
                    $('.multiplelabelprint').attr('data-parcels', JSON.stringify(parcelIds));
                } else {
                    $('.multiplelabelprint').hide();
                }
            }

            // Delete confirmation
            $('form#delete').submit(function(e) {
                e.preventDefault();
                var form = $(this);
                var title = form.attr('data-title');
                
                if (confirm('Are you sure you want to delete this ' + title + '?')) {
                    form.off('submit').submit();
                }
            });

            // Date range picker
            $('.date_range_picker').daterangepicker({
                autoUpdateInput: false,
                locale: {
                    cancelLabel: 'Clear'
                }
            });

            $('.date_range_picker').on('apply.daterangepicker', function(ev, picker) {
                $(this).val(picker.startDate.format('MM/DD/YYYY') + ' - ' + picker.endDate.format('MM/DD/YYYY'));
            });

            $('.date_range_picker').on('cancel.daterangepicker', function(ev, picker) {
                $(this).val('');
            });
        });
    </script>
@endpush 