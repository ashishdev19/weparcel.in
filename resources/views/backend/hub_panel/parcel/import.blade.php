@extends('backend.layouts.app')
@section('title', __('parcel.import_export'))
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-6">
                                <h4 class="card-title">{{ __('parcel.import_export') }}</h4>
                            </div>
                            <div class="col-md-6 text-end">
                                <a href="{{ route('hub-panel.parcel.index') }}" class="btn btn-secondary">
                                    <i class="fa fa-arrow-left"></i> {{ __('parcel.back_to_list') }}
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <!-- Import Section -->
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="card-title">{{ __('parcel.import_parcels') }}</h5>
                                    </div>
                                    <div class="card-body">
                                        <form action="{{ route('hub-panel.parcel.import') }}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            <div class="form-group">
                                                <label for="file">{{ __('parcel.select_file') }} <span class="text-danger">*</span></label>
                                                <input type="file" name="file" id="file" class="form-control" accept=".xlsx,.xls,.csv" required>
                                                <small class="form-text text-muted">{{ __('parcel.file_format_help') }}</small>
                                                @error('file')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>

                                            <div class="form-group">
                                                <label for="delivery_category_id">{{ __('parcel.delivery_category') }}</label>
                                                <select name="delivery_category_id" id="delivery_category_id" class="form-control">
                                                    <option value="">{{ __('parcel.select_category') }}</option>
                                                    @foreach($deliveryCategories as $category)
                                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <button type="submit" class="btn btn-primary">
                                                <i class="fa fa-upload"></i> {{ __('parcel.import') }}
                                            </button>
                                        </form>

                                        @if(isset($importErrors))
                                            <div class="mt-3">
                                                <h6 class="text-danger">{{ __('parcel.import_errors') }}</h6>
                                                <div class="alert alert-danger">
                                                    @foreach($importErrors as $row => $errors)
                                                        <strong>{{ __('parcel.row') }} {{ $row }}:</strong>
                                                        <ul>
                                                            @foreach($errors as $error)
                                                                <li>{{ $error }}</li>
                                                            @endforeach
                                                        </ul>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Export Section -->
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="card-title">{{ __('parcel.export_parcels') }}</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="form-group">
                                            <label>{{ __('parcel.export_format') }}</label>
                                            <div class="mt-2">
                                                <a href="{{ route('hub-panel.parcel.export') }}" class="btn btn-success">
                                                    <i class="fa fa-download"></i> {{ __('parcel.export_excel') }}
                                                </a>
                                            </div>
                                        </div>

                                        <div class="mt-3">
                                            <h6>{{ __('parcel.export_help') }}</h6>
                                            <ul class="list-unstyled">
                                                <li><i class="fa fa-check text-success"></i> {{ __('parcel.export_all_parcels') }}</li>
                                                <li><i class="fa fa-check text-success"></i> {{ __('parcel.export_with_details') }}</li>
                                                <li><i class="fa fa-check text-success"></i> {{ __('parcel.export_excel_format') }}</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Sample Template -->
                        <div class="row mt-4">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="card-title">{{ __('parcel.sample_template') }}</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th>{{ __('parcel.customer_name') }}</th>
                                                        <th>{{ __('parcel.customer_phone') }}</th>
                                                        <th>{{ __('parcel.customer_address') }}</th>
                                                        <th>{{ __('parcel.pickup_address') }}</th>
                                                        <th>{{ __('parcel.pickup_phone') }}</th>
                                                        <th>{{ __('parcel.weight') }}</th>
                                                        <th>{{ __('parcel.cash_collection') }}</th>
                                                        <th>{{ __('parcel.invoice_no') }}</th>
                                                        <th>{{ __('parcel.note') }}</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>John Doe</td>
                                                        <td>+1234567890</td>
                                                        <td>123 Main St, City</td>
                                                        <td>456 Pickup St, City</td>
                                                        <td>+1234567891</td>
                                                        <td>2.5</td>
                                                        <td>100</td>
                                                        <td>INV001</td>
                                                        <td>Fragile item</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="mt-3">
                                            <p class="text-muted">
                                                <strong>{{ __('parcel.important_notes') }}:</strong>
                                            </p>
                                            <ul>
                                                <li>{{ __('parcel.customer_name_required') }}</li>
                                                <li>{{ __('parcel.customer_phone_required') }}</li>
                                                <li>{{ __('parcel.customer_address_required') }}</li>
                                                <li>{{ __('parcel.weight_numeric') }}</li>
                                                <li>{{ __('parcel.cash_collection_numeric') }}</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // File validation
    $('#file').change(function() {
        var file = this.files[0];
        var allowedTypes = ['application/vnd.ms-excel', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'text/csv'];
        
        if (file && !allowedTypes.includes(file.type)) {
            alert('{{ __("parcel.invalid_file_type") }}');
            this.value = '';
        }
    });
});
</script>
@endpush 