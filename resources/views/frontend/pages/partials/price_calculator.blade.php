<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WeParcel | Shipping Calculator</title>
    <!-- Tailwind CSS with Inter font -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        primary: {
                            50: '#fff4ef',
                            100: '#ffe8df',
                            200: '#ffcdbf',
                            300: '#ffb099',
                            400: '#ff946d',
                            500: '#ff924a',
                            600: '#ff6c4a',
                            700: '#ff4a4a',
                            800: '#e03535',
                            900: '#b42626',
                        }
                    },
                    animation: {
                        'fade-in': 'fadeIn 0.3s ease-in-out',
                        'slide-up': 'slideUp 0.3s ease-out',
                    },
                    keyframes: {
                        fadeIn: {
                            '0%': { opacity: '0' },
                            '100%': { opacity: '1' },
                        },
                        slideUp: {
                            '0%': { transform: 'translateY(10px)', opacity: '0' },
                            '100%': { transform: 'translateY(0)', opacity: '1' },
                        }
                    }
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
            overflow: hidden;
        }
        
        .main-container {
            height: 100vh;
            width: 100vw;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0.75rem;
            box-sizing: border-box;
        }
        
        .card {
            backdrop-filter: blur(16px);
            background: rgba(255, 255, 255, 0.85);
            box-shadow: 0 8px 32px rgba(31, 38, 135, 0.05);
            max-height: calc(100vh - 1.5rem);
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }
        
        .card-header {
            flex-shrink: 0;
        }
        
        .card-body {
            flex: 1;
            overflow-y: auto;
            overflow-x: hidden;
            padding-bottom: 0.75rem;
        }
        
        .content-wrapper {
            padding-bottom: 1rem;
        }
        
        /* Custom scrollbar */
        .card-body::-webkit-scrollbar {
            width: 5px;
        }
        
        .card-body::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 8px;
        }
        
        .card-body::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 8px;
        }
        
        .card-body::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }
        
        input:focus {
            box-shadow: 0 0 0 2px rgba(14, 165, 233, 0.15);
        }
        
        .result-item {
            transition: all 0.2s ease;
        }
        
        .result-item:hover {
            transform: translateX(3px);
        }
        
        /* Hide number input arrows */
        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        input[type=number] {
            -moz-appearance: textfield;
        }
        
        /* Mobile responsive adjustments */
        @media (max-width: 768px) {
            .main-container {
                padding: 0.5rem;
            }
            
            .card {
                max-height: calc(100vh - 1rem);
                border-radius: 1rem;
            }
            
            .content-wrapper {
                padding-bottom: 0.75rem;
            }
        }
        
        @media (max-height: 600px) {
            .card {
                max-height: calc(100vh - 1rem);
            }
            
            .content-wrapper {
                padding-bottom: 0.5rem;
            }
        }
        
        /* Specific adjustments for 125% display scaling */
        @media (min-width: 1024px) {
            .main-container {
                padding: 0.8rem;
            }
        }
    </style>
</head>
<body class="font-sans antialiased text-gray-800 bg-gradient-to-r from-primary-600 to-primary-500">
    <!-- Main container with smaller sizing for 125% display -->
    <div class="main-container">
        <div class="card w-full max-w-lg rounded-xl border border-gray-100 animate-fade-in">
            <!-- Fixed Header -->
            <div class="card-header p-3 md:p-4 text-white">
                <div class="flex items-center justify-center space-x-2">
                    <img src="/public/images/202504170650403041.png" alt="We Parcel" class="mx-auto w-24 md:w-32">
                </div>
                <p class="text-center mt-2 text-black font-medium text-xs md:text-sm">Instant Shipping Cost Calculator</p>
            </div>
            <hr class="h-0.5 bg-primary-500 border-none">
            <!-- Scrollable Body with proper bottom margin -->
            <div class="card-body p-3 md:p-4">
                <div class="content-wrapper">
                    <div class="space-y-4">
                        <form id="shippingForm" class="space-y-3 md:space-y-4">
                            <!-- Pincode Row -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 md:gap-4">
                                <!-- Origin Pincode -->
                                <div class="space-y-1">
                                    <label for="origin_pincode" class="block text-xs md:text-sm font-medium text-gray-700">From Pincode</label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                            </svg>
                                        </div>
                                        <input type="number" id="origin_pincode" name="origin_pincode" required placeholder="110001"
                                               class="pl-8 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 text-xs md:text-sm py-2 md:py-2.5 border">
                                    </div>
                                </div>
                                
                                <!-- Destination Pincode -->
                                <div class="space-y-1">
                                    <label for="destination_pincode" class="block text-xs md:text-sm font-medium text-gray-700">To Pincode</label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 616 0z" />
                                            </svg>
                                        </div>
                                        <input type="number" id="destination_pincode" name="destination_pincode" required placeholder="400001"
                                               class="pl-8 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 text-xs md:text-sm py-2 md:py-2.5 border">
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Dimensions and Individual Weights -->
                            <div class="space-y-2">
                                <div class="flex items-center justify-between">
                                    <label class="block text-xs md:text-sm font-medium text-gray-700">Box Dimensions & Weight</label>
                                    <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded-full" id="dimensionCounter">1 Box</span>
                                </div>
                                
                                <!-- Dimensions Container -->
                                <div id="dimensionsContainer" class="space-y-3">
                                    <div class="dimension-group" data-dimension-index="0">
                                        <div class="flex items-center justify-between mb-2">
                                            <span class="text-xs font-medium text-gray-600">Box #1</span>
                                            <button type="button" class="remove-dimension hidden text-red-500 hover:text-red-700 transition-colors" data-index="0">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </div>
                                        
                                        <!-- Weight, Dimensions, and Quantity in one row -->
                                        <div class="grid grid-cols-12 gap-2 md:gap-3">
                                            <!-- Weight (left side) -->
                                            <div class="col-span-2">
                                                <label class="block text-xs text-gray-500 mb-1">Weight (kg)</label>
                                                <div class="relative">
                                                    <div class="absolute inset-y-0 left-0 pl-1.5 flex items-center pointer-events-none">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3" />
                                                        </svg>
                                                    </div>
                                                    <input type="number" name="dimensions[0][weight]" step="0.1" required placeholder="2.5"
                                                           class="pl-6 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 text-xs py-2 border px-1">
                                                </div>
                                            </div>
                                            
                                            <!-- Dimensions (center) -->
                                            <div class="col-span-8">
                                                <label class="block text-xs text-gray-500 mb-1">Dimensions (cm)</label>
                                                <div class="grid grid-cols-3 gap-1 md:gap-2">
                                                    <div>
                                                        <input type="number" name="dimensions[0][length]" step="0.1" required placeholder="Length"
                                                               class="dimension-input block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 text-xs py-2 border px-1">
                                                    </div>
                                                    <div>
                                                        <input type="number" name="dimensions[0][width]" step="0.1" required placeholder="Width"
                                                               class="dimension-input block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 text-xs py-2 border px-1">
                                                    </div>
                                                    <div>
                                                        <input type="number" name="dimensions[0][height]" step="0.1" required placeholder="Height"
                                                               class="dimension-input block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 text-xs py-2 border px-1">
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <!-- No of boxes (right side) -->
                                            <div class="col-span-2">
                                                <label class="block text-xs text-gray-500 mb-1">Boxes</label>
                                                <div class="relative">
                                                    <div class="absolute inset-y-0 left-0 pl-1.5 flex items-center pointer-events-none">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                                        </svg>
                                                    </div>
                                                    <input type="number" name="dimensions[0][quantity]" min="1" required placeholder="1" value="1"
                                                           class="pl-6 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 text-xs py-2 border px-1">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Add More Button -->
                                <button type="button" id="addMoreDimensions" 
                                        class="w-full py-2 px-3 border-2 border-dashed border-primary-300 rounded-lg text-primary-600 font-medium hover:bg-primary-50 hover:border-primary-400 transition-all duration-150 text-xs md:text-sm flex items-center justify-center space-x-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                    </svg>
                                    <span>Add More Boxes</span>
                                </button>
                                
                                <!-- Info message -->
                                <div class="text-xs text-gray-500 text-center bg-blue-50 p-2 rounded-lg border border-blue-200">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 inline mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    Fill in weight, dimensions, and quantity for each box type, then click Calculate
                                </div>
                            </div>
                            
                            <!-- Submit Button -->
                            <button type="submit" id="submitBtn"
                                    class="w-full flex items-center justify-center py-2 md:py-2.5 px-3 md:px-4 border border-transparent rounded-lg shadow-sm text-sm md:text-base font-semibold text-black bg-gradient-to-r from-primary-600 to-primary-500 hover:from-primary-700 hover:to-primary-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transition-all duration-200 transform hover:scale-[1.01]">
                                Calculate Shipping Cost
                                <svg xmlns="http://www.w3.org/2000/svg" class="ml-2 h-3 w-3 md:h-4 md:w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </button>
                        </form>
                        
                        <!-- Loading Indicator -->
                        <div id="loadingIndicator" class="hidden flex flex-col items-center justify-center py-4 md:py-6 space-y-2">
                            <div class="w-8 h-8 md:w-10 md:h-10 border-4 border-primary-500 border-t-transparent rounded-full animate-spin"></div>
                            <p class="text-primary-600 font-medium text-xs md:text-sm">Calculating your shipping cost...</p>
                        </div>
                        
                        <!-- Error Message -->
                        <div id="errorMessage" class="hidden p-2.5 md:p-3 rounded-lg bg-red-50 border border-red-200 text-red-700 font-medium text-center">
                            <div class="flex items-center justify-center space-x-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 md:h-4 md:w-4" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                </svg>
                                <span class="text-xs md:text-sm">An error occurred. Please check your inputs and try again.</span>
                            </div>
                        </div>
                        
                        <!-- Results Display -->
                        <div id="results" class="hidden animate-slide-up">
                            <div class="bg-gradient-to-r from-primary-50 to-primary-100 rounded-lg p-3 md:p-4 border border-primary-200">
                                <h3 class="text-sm md:text-lg font-bold text-primary-800 mb-2 md:mb-3 flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 md:h-5 md:w-5 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    Shipping Calculation Results
                                </h3>
                                
                                <div class="space-y-2">
                                    <!-- Total Shipping Cost -->
                                    <div class="result-item bg-white p-4 rounded-lg border border-gray-100 shadow-xs">
                                        <div class="flex justify-between items-start">
                                            <div class="flex-1">
                                                <p class="text-sm text-gray-500">Total Shipping Cost</p>
                                                <div class="flex items-baseline space-x-2">
                                                    <p class="text-2xl font-bold text-primary-600" id="total_shipping_cost_max">₹0.00</p>
                                                </div>
                                                <span class="text-sm text-gray-400">Min. Cost</span>
                                                <p class="text-lg font-bold text-primary-600" id="total_shipping_cost_min">₹0.00</p>
                                                <!-- <p class="text-xs text-orange-600 font-medium mt-1">* Price is negotiable</p> -->
                                            </div>
                                            <div class="ml-4">
                                                <p class="text-xs text-gray-500">Delivery Type</p>
                                                <p class="font-medium text-gray-800 text-xs md:text-sm" id="delivery_type">Standard</p>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Full width grid for other details -->
                                    <div class="grid grid-cols-2 md:grid-cols-2 gap-2">

                                        
                                        <div class="result-item bg-white p-2 md:p-2.5 rounded-lg border border-gray-100">
                                            <p class="text-xs text-gray-500">Chargeable Weight</p>
                                            <p class="font-medium text-gray-800 text-xs md:text-sm" id="chargeable_weight_kg">0 kg</p>
                                        </div>
                                        
                                        <div class="result-item bg-white p-2 md:p-2.5 rounded-lg border border-gray-100">
                                            <p class="text-xs text-gray-500">Volumetric Weight</p>
                                            <p class="font-medium text-gray-800 text-xs md:text-sm" id="volumetric_weight_cubic_cm">0 cm³</p>
                                        </div>
                                        
                                        <div class="result-item bg-white p-2 md:p-2.5 rounded-lg border border-gray-100">
                                            <p class="text-xs text-gray-500">Origin Zone</p>
                                            <p class="font-medium text-gray-800 text-xs md:text-sm" id="origin_zone">-</p>
                                        </div>
                                        
                                        <div class="result-item bg-white p-2 md:p-2.5 rounded-lg border border-gray-100">
                                            <p class="text-xs text-gray-500">Destination Zone</p>
                                            <p class="font-medium text-gray-800 text-xs md:text-sm" id="destination_zone">-</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="mt-2 md:mt-3 grid grid-cols-1 md:grid-cols-2 gap-2">
                                    <div class="result-item bg-white p-2 md:p-2.5 rounded-lg border border-gray-100">
                                        <p class="text-xs text-gray-500">Origin Circle</p>
                                        <p class="font-medium text-gray-800 text-xs md:text-sm" id="origin_circle">-</p>
                                    </div>
                                    
                                    <div class="result-item bg-white p-2 md:p-2.5 rounded-lg border border-gray-100">
                                        <p class="text-xs text-gray-500">Destination Circle</p>
                                        <p class="font-medium text-gray-800 text-xs md:text-sm" id="destination_circle">-</p>
                                    </div>
                                </div>
                                
                                <button id="recalculateBtn" class="mt-3 md:mt-4 w-full py-1.5 px-3 border border-primary-300 rounded-lg text-primary-600 font-medium hover:bg-primary-50 transition-colors duration-150 text-xs md:text-sm">
                                    Calculate Another Shipment
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // DOM elements
        const shippingForm = document.getElementById('shippingForm');
        const resultsDiv = document.getElementById('results');
        const loadingIndicator = document.getElementById('loadingIndicator');
        const errorMessage = document.getElementById('errorMessage');
        const submitBtn = document.getElementById('submitBtn');
        const recalculateBtn = document.getElementById('recalculateBtn');
        const cardBody = document.querySelector('.card-body');
        const dimensionsContainer = document.getElementById('dimensionsContainer');
        const addMoreBtn = document.getElementById('addMoreDimensions');
        const dimensionCounter = document.getElementById('dimensionCounter');
        
        let dimensionIndex = 0;
        
        // Smooth scroll to results within the card body
        function scrollToResults() {
            if (resultsDiv && cardBody) {
                const resultsTop = resultsDiv.offsetTop;
                cardBody.scrollTo({
                    top: resultsTop - 20,
                    behavior: 'smooth'
                });
            }
        }
        
        // Update dimension counter
        function updateDimensionCounter() {
            const count = dimensionsContainer.querySelectorAll('.dimension-group').length;
            dimensionCounter.textContent = count === 1 ? '1 Box' : `${count} Boxes`;
        }
        
        // Update dimension group labels
        function updateDimensionLabels() {
            const groups = dimensionsContainer.querySelectorAll('.dimension-group');
            groups.forEach((group, index) => {
                const label = group.querySelector('.text-gray-600');
                if (label) {
                    label.textContent = `Box #${index + 1}`;
                }
                
                // Update field names to maintain proper indexing
                const inputs = group.querySelectorAll('input');
                inputs.forEach(input => {
                    const name = input.getAttribute('name');
                    if (name) {
                        const newName = name.replace(/\[\d+\]/, `[${index}]`);
                        input.setAttribute('name', newName);
                    }
                });
                
                // Update remove button data-index
                const removeBtn = group.querySelector('.remove-dimension');
                if (removeBtn) {
                    removeBtn.setAttribute('data-index', index);
                }
                
                // Update data-dimension-index
                group.setAttribute('data-dimension-index', index);
            });
            
            // Show/hide remove buttons
            updateRemoveButtons();
        }
        
        // Update visibility of remove buttons
        function updateRemoveButtons() {
            const removeButtons = dimensionsContainer.querySelectorAll('.remove-dimension');
            const hasMultipleGroups = removeButtons.length > 1;
            
            removeButtons.forEach(btn => {
                if (hasMultipleGroups) {
                    btn.classList.remove('hidden');
                } else {
                    btn.classList.add('hidden');
                }
            });
        }
        
        // Add new dimension group
        function addDimensionGroup() {
            dimensionIndex++;
            const newGroup = document.createElement('div');
            newGroup.className = 'dimension-group';
            newGroup.setAttribute('data-dimension-index', dimensionIndex);
            
            newGroup.innerHTML = `
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-medium text-gray-600">Box #${dimensionIndex + 1}</span>
                    <button type="button" class="remove-dimension text-red-500 hover:text-red-700 transition-colors" data-index="${dimensionIndex}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                    </button>
                </div>
                
                <div class="grid grid-cols-12 gap-2 md:gap-3">
                    <div class="col-span-2">
                        <label class="block text-xs text-gray-500 mb-1">Weight (kg)</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-1.5 flex items-center pointer-events-none">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3" />
                                </svg>
                            </div>
                            <input type="number" name="dimensions[${dimensionIndex}][weight]" step="0.1" required placeholder="2.5"
                                   class="pl-6 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 text-xs py-2 border px-1">
                        </div>
                    </div>
                    
                    <div class="col-span-8">
                        <label class="block text-xs text-gray-500 mb-1">Dimensions (cm)</label>
                        <div class="grid grid-cols-3 gap-1 md:gap-2">
                            <div>
                                <input type="number" name="dimensions[${dimensionIndex}][length]" step="0.1" required placeholder="Length"
                                       class="dimension-input block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 text-xs py-2 border px-1">
                            </div>
                            <div>
                                <input type="number" name="dimensions[${dimensionIndex}][width]" step="0.1" required placeholder="Width"
                                       class="dimension-input block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 text-xs py-2 border px-1">
                            </div>
                            <div>
                                <input type="number" name="dimensions[${dimensionIndex}][height]" step="0.1" required placeholder="Height"
                                       class="dimension-input block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 text-xs py-2 border px-1">
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-span-2">
                        <label class="block text-xs text-gray-500 mb-1">Boxes</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-1.5 flex items-center pointer-events-none">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                </svg>
                            </div>
                            <input type="number" name="dimensions[${dimensionIndex}][quantity]" min="1" required placeholder="1" value="1"
                                   class="pl-6 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 text-xs py-2 border px-1">
                        </div>
                    </div>
                </div>
            `;
            
            dimensionsContainer.appendChild(newGroup);
            updateDimensionCounter();
            updateRemoveButtons();
            
            // Add animation
            newGroup.style.opacity = '0';
            newGroup.style.transform = 'translateY(-10px)';
            setTimeout(() => {
                newGroup.style.transition = 'all 0.3s ease';
                newGroup.style.opacity = '1';
                newGroup.style.transform = 'translateY(0)';
            }, 10);
        }
        
        // Remove dimension group
        function removeDimensionGroup(index) {
            const groups = dimensionsContainer.querySelectorAll('.dimension-group');
            if (groups.length > 1) {
                const groupToRemove = document.querySelector(`[data-dimension-index="${index}"]`);
                if (groupToRemove) {
                    groupToRemove.style.transition = 'all 0.3s ease';
                    groupToRemove.style.opacity = '0';
                    groupToRemove.style.transform = 'translateY(-10px)';
                    
                    setTimeout(() => {
                        groupToRemove.remove();
                        updateDimensionLabels();
                        updateDimensionCounter();
                    }, 300);
                }
            }
        }
        
        // Reset form to single dimension group
        function resetToSingleDimension() {
            const groups = dimensionsContainer.querySelectorAll('.dimension-group');
            // Remove all groups except the first one
            for (let i = 1; i < groups.length; i++) {
                groups[i].remove();
            }
            
            // Reset the first group
            const firstGroup = groups[0];
            if (firstGroup) {
                const inputs = firstGroup.querySelectorAll('input');
                inputs.forEach(input => {
                    input.value = '';
                    if (input.getAttribute('name') === 'dimensions[0][quantity]') {
                        input.value = '1';
                    }
                });
                
                // Update field names to use index 0
                inputs.forEach(input => {
                    const name = input.getAttribute('name');
                    if (name) {
                        const newName = name.replace(/\[\d+\]/, '[0]');
                        input.setAttribute('name', newName);
                    }
                });
                
                firstGroup.setAttribute('data-dimension-index', '0');
                const label = firstGroup.querySelector('.text-gray-600');
                if (label) {
                    label.textContent = 'Box #1';
                }
            }
            
            dimensionIndex = 0;
            updateDimensionCounter();
            updateRemoveButtons();
        }
        
        // Collect form data for API submission
        function collectFormData() {
            console.log('Collecting form data...');
            
            const originPincode = document.getElementById('origin_pincode').value;
            const destinationPincode = document.getElementById('destination_pincode').value;
            
            if (!originPincode || !destinationPincode) {
                throw new Error('Please enter both origin and destination pincodes');
            }
            
            const dimensionGroups = dimensionsContainer.querySelectorAll('.dimension-group');
            const dimensions = [];
            let totalVolumetricWeight = 0;
            let totalQuantity = 0;
            let largestDimensions = { length: 0, width: 0, height: 0 };
            
            dimensionGroups.forEach((group, index) => {
                const weight = parseFloat(group.querySelector(`[name="dimensions[${index}][weight]"]`).value);
                const length = parseFloat(group.querySelector(`[name="dimensions[${index}][length]"]`).value);
                const width = parseFloat(group.querySelector(`[name="dimensions[${index}][width]"]`).value);
                const height = parseFloat(group.querySelector(`[name="dimensions[${index}][height]"]`).value);
                const quantity = parseInt(group.querySelector(`[name="dimensions[${index}][quantity]"]`).value);
                
                if (!weight || !length || !width || !height || !quantity) {
                    throw new Error(`Please fill all fields for Box #${index + 1}`);
                }
                
                if (weight <= 0 || length <= 0 || width <= 0 || height <= 0 || quantity <= 0) {
                    throw new Error(`All values for Box #${index + 1} must be greater than 0`);
                }
                
                // Calculate volumetric weight for this group
                const volumetricWeight = (length * width * height) / 5000; // Standard volumetric divisor
                totalVolumetricWeight += volumetricWeight * quantity;
                totalQuantity += quantity;
                
                // Track largest dimensions
                if (length > largestDimensions.length) largestDimensions.length = length;
                if (width > largestDimensions.width) largestDimensions.width = width;
                if (height > largestDimensions.height) largestDimensions.height = height;
                
                dimensions.push({
                    weight,
                    length,
                    width,
                    height,
                    quantity
                });
            });
            
            console.log('Collected dimensions:', dimensions);
            console.log('Total volumetric weight:', totalVolumetricWeight);
            console.log('Total quantity:', totalQuantity);
            console.log('Largest dimensions:', largestDimensions);
            
            // Prepare payload using largest dimensions and total quantities for API compatibility
            const payload = {
                origin_pincode: parseInt(originPincode),
                destination_pincode: parseInt(destinationPincode),
                weight_of_each_box: dimensions.reduce((sum, dim) => sum + (dim.weight * dim.quantity), 0) / totalQuantity, // Average weight
                no_of_boxes: totalQuantity,
                length: largestDimensions.length,
                width: largestDimensions.width,
                height: largestDimensions.height,
                dimensions: dimensions // Include full dimensions for future API enhancement
            };
            
            console.log('API Payload:', payload);
            return payload;
        }
        
        // Validate form inputs
        function validateForm() {
            const originPincode = document.getElementById('origin_pincode').value;
            const destinationPincode = document.getElementById('destination_pincode').value;
            
            if (!originPincode || originPincode.length !== 6) {
                throw new Error('Please enter a valid 6-digit origin pincode');
            }
            
            if (!destinationPincode || destinationPincode.length !== 6) {
                throw new Error('Please enter a valid 6-digit destination pincode');
            }
            
            const dimensionGroups = dimensionsContainer.querySelectorAll('.dimension-group');
            if (dimensionGroups.length === 0) {
                throw new Error('Please add at least one box dimension');
            }
            
            dimensionGroups.forEach((group, index) => {
                const inputs = group.querySelectorAll('input[required]');
                inputs.forEach(input => {
                    if (!input.value || input.value.trim() === '') {
                        throw new Error(`Please fill all required fields for Box #${index + 1}`);
                    }
                    
                    const value = parseFloat(input.value);
                    if (isNaN(value) || value <= 0) {
                        throw new Error(`Please enter valid positive numbers for Box #${index + 1}`);
                    }
                });
            });
        }
        
        // Event listeners
        addMoreBtn?.addEventListener('click', addDimensionGroup);
        
        // Event delegation for remove buttons
        dimensionsContainer?.addEventListener('click', (e) => {
            if (e.target.closest('.remove-dimension')) {
                e.preventDefault();
                const btn = e.target.closest('.remove-dimension');
                const index = parseInt(btn.getAttribute('data-index'));
                removeDimensionGroup(index);
            }
        });
        
        // Recalculate button handler
        recalculateBtn?.addEventListener('click', () => {
            console.log('Recalculate button clicked');
            resultsDiv.classList.add('hidden');
            resetToSingleDimension();
            shippingForm.classList.remove('hidden');
            cardBody.scrollTo({ top: 0, behavior: 'smooth' });
        });
        
        // Form submission handler with enhanced functionality
        shippingForm.addEventListener('submit', async (event) => {
            event.preventDefault();
            event.stopPropagation();
            
            console.log('Form submission started');
            
            // UI state changes
            submitBtn.disabled = true;
            const originalButtonText = submitBtn.innerHTML;
            submitBtn.innerHTML = `
                <svg class="animate-spin -ml-1 mr-2 h-3 w-3 md:h-4 md:w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Processing...
            `;
            
            shippingForm.classList.add('hidden');
            errorMessage.classList.add('hidden');
            loadingIndicator.classList.remove('hidden');
            resultsDiv.classList.add('hidden');
            
            try {
                console.log('Validating form...');
                validateForm();
                
                console.log('Collecting form data...');
                const payload = collectFormData();
                
                // API endpoint
                const apiUrl = '/api/v10/calculate-price';
                
                console.log('Making API call to:', apiUrl);
                console.log('Payload:', JSON.stringify(payload, null, 2));
                
                // API call
                const response = await fetch(apiUrl, {
                    method: 'POST',
                    headers: {
                        'accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(payload)
                });
                
                console.log('API Response status:', response.status);
                
                if (!response.ok) {
                    const errorData = await response.json();
                    console.error('API Error:', errorData);
                    throw new Error(errorData.detail || errorData.message || 'Failed to calculate shipping cost');
                }
                
                const data = await response.json();
                console.log('API Response data:', data);
                
                // Calculate total quantities for display
                const dimensionGroups = dimensionsContainer.querySelectorAll('.dimension-group');
                let totalPackages = 0;
                let totalVolumetricWeight = 0;
                
                dimensionGroups.forEach((group, index) => {
                    const quantity = parseInt(group.querySelector(`[name="dimensions[${index}][quantity]"]`).value);
                    const length = parseFloat(group.querySelector(`[name="dimensions[${index}][length]"]`).value);
                    const width = parseFloat(group.querySelector(`[name="dimensions[${index}][width]"]`).value);
                    const height = parseFloat(group.querySelector(`[name="dimensions[${index}][height]"]`).value);
                    
                    totalPackages += quantity;
                    totalVolumetricWeight += (length * width * height * quantity);
                });
                
                // Populate results with enhanced display
                document.getElementById('total_shipping_cost_max').textContent = `₹${data.total_shipping_cost_max?.toFixed(2) || '0.00'}`;
                document.getElementById('total_shipping_cost_min').textContent = `₹${data.total_shipping_cost_min?.toFixed(2) || '0.00'}`;
                
                // Enhanced volumetric weight display
                const volumetricDisplay = totalPackages > 1 
                    ? `${data.volumetric_weight_cubic_cm || '0'} cm³ (${totalPackages} packages)`
                    : `${data.volumetric_weight_cubic_cm || '0'} cm³`;
                document.getElementById('volumetric_weight_cubic_cm').textContent = volumetricDisplay;
                
                // Enhanced chargeable weight display
                const chargeableDisplay = totalPackages > 1 
                    ? `${data.chargeable_weight_kg || '0'} kg (total across ${totalPackages} packages)`
                    : `${data.chargeable_weight_kg || '0'} kg`;
                document.getElementById('chargeable_weight_kg').textContent = chargeableDisplay;
                
                document.getElementById('delivery_type').textContent = data.delivery_type || '-';
                document.getElementById('origin_zone').textContent = data.origin_zone || '-';
                document.getElementById('destination_zone').textContent = data.destination_zone || '-';
                document.getElementById('origin_circle').textContent = data.origin_circle || '-';
                document.getElementById('destination_circle').textContent = data.destination_circle || '-';
                
                // Show results
                loadingIndicator.classList.add('hidden');
                resultsDiv.classList.remove('hidden');
                setTimeout(scrollToResults, 100);
                
                console.log('Results displayed successfully');
                
            } catch (error) {
                console.error('Form submission error:', error);
                errorMessage.querySelector('span').textContent = error.message || 'An error occurred. Please try again.';
                loadingIndicator.classList.add('hidden');
                errorMessage.classList.remove('hidden');
                shippingForm.classList.remove('hidden');
            } finally {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalButtonText;
            }
        });

        // Handle window resize
        window.addEventListener('resize', () => {
            // Ensure the container stays centered and properly sized
            const card = document.querySelector('.card');
            if (card) {
                const maxHeight = window.innerHeight - 24; // Account for reduced padding
                card.style.maxHeight = `${maxHeight}px`;
            }
        });
        
        // Initialize the form
        document.addEventListener('DOMContentLoaded', () => {
            updateDimensionCounter();
            updateRemoveButtons();
        });
    </script>
</body>
</html>
