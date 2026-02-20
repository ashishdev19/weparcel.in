<div class="container mt-5">
    <!-- Main Tabs -->
    <ul class="nav nav-tabs custom-main-tabs" id="mainTab" role="tablist">
        {{-- <li class="nav-item" role="presentation">
            <button class="nav-link active" id="price-tab" data-bs-toggle="tab" data-bs-target="#price" type="button" role="tab" aria-controls="price" aria-selected="true">Price Calculation</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="volumetric-tab" data-bs-toggle="tab" data-bs-target="#volumetric" type="button" role="tab" aria-controls="volumetric" aria-selected="false">Volumetric Weight Calculation</button>
        </li> --}}
    </ul>
    <div class="tab-content" id="mainTabContent">
        <!-- Price Calculation Tab -->
        <div class="tab-pane fade show active" id="price" role="tabpanel" aria-labelledby="price-tab">
            @include('frontend.pages.partials.price_calculator')
        </div>
        <!-- Volumetric Weight Calculation Tab -->
        {{-- <div class="tab-pane fade" id="volumetric" role="tabpanel" aria-labelledby="volumetric-tab">
            <div class="mt-4">
                <!-- Sub-tabs for Volumetric Calculator -->
                <ul class="nav nav-tabs custom-sub-tabs" id="volumetricSubTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="singlebox-tab" data-bs-toggle="tab" data-bs-target="#singlebox" type="button" role="tab" aria-controls="singlebox" aria-selected="true">Single Box Shipment</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="multipackage-tab" data-bs-toggle="tab" data-bs-target="#multipackage" type="button" role="tab" aria-controls="multipackage" aria-selected="false">Multi-Package Shipment</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="international-tab" data-bs-toggle="tab" data-bs-target="#international" type="button" role="tab" aria-controls="international" aria-selected="false">International Shipment</button>
                    </li>
                </ul>
                <div class="tab-content" id="volumetricSubTabContent">
                    <div class="tab-pane fade show active" id="singlebox" role="tabpanel" aria-labelledby="singlebox-tab">
                        @include('frontend.pages.partials.volumetric_singlebox')
                    </div>
                    <div class="tab-pane fade" id="multipackage" role="tabpanel" aria-labelledby="multipackage-tab">
                        @include('frontend.pages.partials.volumetric_multipackage')
                    </div>
                    <div class="tab-pane fade" id="international" role="tabpanel" aria-labelledby="international-tab">
                        @include('frontend.pages.partials.volumetric_international')
                    </div>
                </div>
            </div>
        </div> --}}
    </div>
</div>