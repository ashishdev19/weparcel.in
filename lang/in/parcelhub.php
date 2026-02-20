<?php

return [
    'title' => 'पार्सल प्रबंधन',
    'create' => 'पार्सल बनाएं',
    'create_parcel' => 'पार्सल बनाएं',
    'edit_title' => 'पार्सल संपादित करें',
    'edit_parcel' => 'पार्सल संपादित करें',
    'clone_parcel' => 'पार्सल क्लोन करें',
    'update' => 'पार्सल अपडेट करें',
    'cancel' => 'रद्द करें',
    'save' => 'पार्सल सहेजें',
    'delete' => 'पार्सल हटाएं',
    
    // Form fields
    'hub' => 'हब',
    'sender_name' => 'प्रेषक का नाम',
    'sender_phone' => 'प्रेषक का फोन',
    'sender_pincode' => 'प्रेषक का पिनकोड',
    'sender_city' => 'प्रेषक का शहर',
    'sender_address' => 'प्रेषक का पता',
    'receiver_name' => 'प्राप्तकर्ता का नाम',
    'receiver_phone' => 'प्राप्तकर्ता का फोन',
    'receiver_pincode' => 'प्राप्तकर्ता का पिनकोड',
    'receiver_city' => 'प्राप्तकर्ता का शहर',
    'receiver_address' => 'प्राप्तकर्ता का पता',
    'invoice_no' => 'चालान संख्या',
    'category' => 'श्रेणी',
    'weight' => 'वजन (किलो)',
    'quantity' => 'मात्रा',
    'dimensions' => 'आयाम',
    'delivery_charge' => 'डिलीवरी शुल्क',
    'liquid_fragile' => 'तरल/नाजुक',
    'priority' => 'प्राथमिकता',
    'normal' => 'सामान्य',
    'urgent' => 'जरूरी',
    'packaging' => 'पैकेजिंग',
    'payment_method' => 'भुगतान विधि',
    'cash_collection' => 'नकद संग्रह',
    'note' => 'नोट',
    
    // Table columns
    'tracking_id' => 'ट्रैकिंग आईडी',
    'status' => 'स्थिति',
    'amount' => 'राशि',
    'created_at' => 'बनाया गया',
    'actions' => 'कार्रवाई',
    
    // Messages
    'parcel_created' => 'पार्सल सफलतापूर्वक बनाया गया!',
    'parcel_updated' => 'पार्सल सफलतापूर्वक अपडेट किया गया!',
    'parcel_deleted' => 'पार्सल सफलतापूर्वक हटाया गया!',
    'confirm_delete' => 'क्या आप वाकई इस पार्सल को हटाना चाहते हैं?',
    'no_parcels' => 'कोई पार्सल नहीं मिला',
    'create_first' => 'अपना पहला पार्सल बनाकर शुरू करें।',
    
    // Validation messages
    'sender_name_required' => 'प्रेषक का नाम आवश्यक है।',
    'sender_phone_required' => 'प्रेषक का फोन आवश्यक है।',
    'sender_phone_invalid' => 'प्रेषक का फोन 10 अंकों का होना चाहिए।',
    'sender_pincode_required' => 'प्रेषक का पिनकोड आवश्यक है।',
    'sender_pincode_invalid' => 'प्रेषक का पिनकोड 6 अंकों का होना चाहिए।',
    'sender_city_required' => 'प्रेषक का शहर आवश्यक है।',
    'sender_address_required' => 'प्रेषक का पता आवश्यक है।',
    'receiver_name_required' => 'प्राप्तकर्ता का नाम आवश्यक है।',
    'receiver_phone_required' => 'प्राप्तकर्ता का फोन आवश्यक है।',
    'receiver_phone_invalid' => 'प्राप्तकर्ता का फोन 10 अंकों का होना चाहिए।',
    'receiver_pincode_required' => 'प्राप्तकर्ता का पिनकोड आवश्यक है।',
    'receiver_pincode_invalid' => 'प्राप्तकर्ता का पिनकोड 6 अंकों का होना चाहिए।',
    'receiver_city_required' => 'प्राप्तकर्ता का शहर आवश्यक है।',
    'receiver_address_required' => 'प्राप्तकर्ता का पता आवश्यक है।',
    'category_required' => 'श्रेणी आवश्यक है।',
    'weight_required' => 'वजन आवश्यक है।',
    'weight_min' => 'वजन 0 से अधिक होना चाहिए।',
    'quantity_required' => 'मात्रा आवश्यक है।',
    'quantity_min' => 'मात्रा कम से कम 1 होनी चाहिए।',
    'length_required' => 'लंबाई आवश्यक है।',
    'length_min' => 'लंबाई 0 से अधिक होनी चाहिए।',
    'breadth_required' => 'चौड़ाई आवश्यक है।',
    'breadth_min' => 'चौड़ाई 0 से अधिक होनी चाहिए।',
    'height_required' => 'ऊंचाई आवश्यक है।',
    'height_min' => 'ऊंचाई 0 से अधिक होनी चाहिए।',
    'payment_method_required' => 'भुगतान विधि आवश्यक है।',
    'priority_required' => 'प्राथमिकता आवश्यक है।',
    
    // Status
    'active' => 'सक्रिय',
    'inactive' => 'निष्क्रिय',
    
    // Payment methods
    'cod' => 'कैश ऑन डिलीवरी',
    'prepaid' => 'प्रीपेड',
    
    // Details page
    'details_title' => 'पार्सल विवरण',
    'sender_info' => 'प्रेषक की जानकारी',
    'receiver_info' => 'प्राप्तकर्ता की जानकारी',
    'parcel_details' => 'पार्सल विवरण',
    'payment_info' => 'भुगतान जानकारी',
    'fragile_liquid' => 'नाजुक/तरल',
    'yes' => 'हाँ',
    'no' => 'नहीं',
    
    // Logs page
    'logs_title' => 'पार्सल लॉग',
    'parcel_info' => 'पार्सल जानकारी',
    'creation_info' => 'बनाने की जानकारी',
    'activity_logs' => 'गतिविधि लॉग',
    'logs_note' => 'नोट',
    'logs_description' => 'यह भविष्य की लॉगिंग कार्यक्षमता के लिए एक प्लेसहोल्डर है। सिस्टम यहां सभी पार्सल गतिविधियों को ट्रैक करेगा।',
    'parcel_created' => 'पार्सल बनाया गया',
    'parcel_created_description' => 'पार्सल सफलतापूर्वक सिस्टम में बनाया गया।',
    'parcel_updated' => 'पार्सल अपडेट किया गया',
    'parcel_updated_description' => 'पार्सल की जानकारी संशोधित की गई।',
    
    // Table columns
    'sender_info' => 'प्रेषक जानकारी',
    'receiver_info' => 'प्राप्तकर्ता जानकारी',
    'updated_at' => 'अपडेट किया गया',
    
    // Print labels
    'print_label' => 'लेबल प्रिंट करें',
    'multiple_print_label' => 'कई लेबल प्रिंट करें',
    
    // Export
    'export_xlsx' => 'एक्सेल निर्यात करें',
    'export_csv' => 'CSV निर्यात करें',
    
    // Messages
    'no_parcels_found' => 'कोई पार्सल नहीं मिला',
    'start_creating' => 'अपना पहला पार्सल बनाकर शुरू करें।',
    'create_first_parcel' => 'पहला पार्सल बनाएं',
    
    // Progress bar labels
    'pending' => 'लंबित',
    'in_progress' => 'प्रगति में',
    'warehouse' => 'गोदाम',
    'deliveryman_assigned' => 'डिलीवरी मैन असाइन',
    'delivered' => 'पहुंचाया गया',
    
    // Table headers
    'sl_no' => 'क्रम संख्या',
    'event' => 'घटना',
    'description' => 'विवरण',
]; 