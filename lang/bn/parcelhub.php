<?php

return [
    'title' => 'পার্সেল ব্যবস্থাপনা',
    'create' => 'পার্সেল তৈরি করুন',
    'create_parcel' => 'পার্সেল তৈরি করুন',
    'edit_title' => 'পার্সেল সম্পাদনা করুন',
    'edit_parcel' => 'পার্সেল সম্পাদনা করুন',
    'clone_parcel' => 'পার্সেল ক্লোন করুন',
    'update' => 'পার্সেল আপডেট করুন',
    'cancel' => 'বাতিল করুন',
    'save' => 'পার্সেল সংরক্ষণ করুন',
    'delete' => 'পার্সেল মুছুন',
    
    // Form fields
    'hub' => 'হাব',
    'sender_name' => 'প্রেরকের নাম',
    'sender_phone' => 'প্রেরকের ফোন',
    'sender_pincode' => 'প্রেরকের পিনকোড',
    'sender_city' => 'প্রেরকের শহর',
    'sender_address' => 'প্রেরকের ঠিকানা',
    'receiver_name' => 'প্রাপকের নাম',
    'receiver_phone' => 'প্রাপকের ফোন',
    'receiver_pincode' => 'প্রাপকের পিনকোড',
    'receiver_city' => 'প্রাপকের শহর',
    'receiver_address' => 'প্রাপকের ঠিকানা',
    'invoice_no' => 'চালান নম্বর',
    'category' => 'বিভাগ',
    'weight' => 'ওজন (কেজি)',
    'quantity' => 'পরিমাণ',
    'dimensions' => 'মাত্রা',
    'delivery_charge' => 'ডেলিভারি চার্জ',
    'liquid_fragile' => 'তরল/ভঙ্গুর',
    'priority' => 'অগ্রাধিকার',
    'normal' => 'সাধারণ',
    'urgent' => 'জরুরি',
    'packaging' => 'প্যাকেজিং',
    'payment_method' => 'পেমেন্ট পদ্ধতি',
    'cash_collection' => 'নগদ সংগ্রহ',
    'note' => 'নোট',
    
    // Table columns
    'tracking_id' => 'ট্র্যাকিং আইডি',
    'status' => 'অবস্থা',
    'amount' => 'পরিমাণ',
    'created_at' => 'তৈরির তারিখ',
    'actions' => 'কর্ম',
    
    // Messages
    'parcel_created' => 'পার্সেল সফলভাবে তৈরি হয়েছে!',
    'parcel_updated' => 'পার্সেল সফলভাবে আপডেট হয়েছে!',
    'parcel_deleted' => 'পার্সেল সফলভাবে মুছে ফেলা হয়েছে!',
    'confirm_delete' => 'আপনি কি নিশ্চিত যে আপনি এই পার্সেলটি মুছতে চান?',
    'no_parcels' => 'কোন পার্সেল পাওয়া যায়নি',
    'create_first' => 'আপনার প্রথম পার্সেল তৈরি করে শুরু করুন।',
    
    // Validation messages
    'sender_name_required' => 'প্রেরকের নাম প্রয়োজন।',
    'sender_phone_required' => 'প্রেরকের ফোন প্রয়োজন।',
    'sender_phone_invalid' => 'প্রেরকের ফোন ১০ ডিজিটের হতে হবে।',
    'sender_pincode_required' => 'প্রেরকের পিনকোড প্রয়োজন।',
    'sender_pincode_invalid' => 'প্রেরকের পিনকোড ৬ ডিজিটের হতে হবে।',
    'sender_city_required' => 'প্রেরকের শহর প্রয়োজন।',
    'sender_address_required' => 'প্রেরকের ঠিকানা প্রয়োজন।',
    'receiver_name_required' => 'প্রাপকের নাম প্রয়োজন।',
    'receiver_phone_required' => 'প্রাপকের ফোন প্রয়োজন।',
    'receiver_phone_invalid' => 'প্রাপকের ফোন ১০ ডিজিটের হতে হবে।',
    'receiver_pincode_required' => 'প্রাপকের পিনকোড প্রয়োজন।',
    'receiver_pincode_invalid' => 'প্রাপকের পিনকোড ৬ ডিজিটের হতে হবে।',
    'receiver_city_required' => 'প্রাপকের শহর প্রয়োজন।',
    'receiver_address_required' => 'প্রাপকের ঠিকানা প্রয়োজন।',
    'category_required' => 'বিভাগ প্রয়োজন।',
    'weight_required' => 'ওজন প্রয়োজন।',
    'weight_min' => 'ওজন ০ এর চেয়ে বেশি হতে হবে।',
    'quantity_required' => 'পরিমাণ প্রয়োজন।',
    'quantity_min' => 'পরিমাণ কমপক্ষে ১ হতে হবে।',
    'length_required' => 'দৈর্ঘ্য প্রয়োজন।',
    'length_min' => 'দৈর্ঘ্য ০ এর চেয়ে বেশি হতে হবে।',
    'breadth_required' => 'প্রস্থ প্রয়োজন।',
    'breadth_min' => 'প্রস্থ ০ এর চেয়ে বেশি হতে হবে।',
    'height_required' => 'উচ্চতা প্রয়োজন।',
    'height_min' => 'উচ্চতা ০ এর চেয়ে বেশি হতে হবে।',
    'payment_method_required' => 'পেমেন্ট পদ্ধতি প্রয়োজন।',
    'priority_required' => 'অগ্রাধিকার প্রয়োজন।',
    
    // Status
    'active' => 'সক্রিয়',
    'inactive' => 'নিষ্ক্রিয়',
    
    // Payment methods
    'cod' => 'সিওডি (ক্যাশ অন ডেলিভারি)',
    'prepaid' => 'প্রিপেইড',
    
    // Details page
    'details_title' => 'পার্সেল বিবরণ',
    'sender_info' => 'প্রেরকের তথ্য',
    'receiver_info' => 'প্রাপকের তথ্য',
    'parcel_details' => 'পার্সেল বিবরণ',
    'payment_info' => 'পেমেন্ট তথ্য',
    'fragile_liquid' => 'ভঙ্গুর/তরল',
    'yes' => 'হ্যাঁ',
    'no' => 'না',
    
    // Logs page
    'logs_title' => 'পার্সেল লগ',
    'parcel_info' => 'পার্সেল তথ্য',
    'creation_info' => 'তৈরির তথ্য',
    'activity_logs' => 'কার্যকলাপ লগ',
    'logs_note' => 'নোট',
    'logs_description' => 'এটি ভবিষ্যতের লগিং কার্যকারিতার জন্য একটি স্থানধারক। সিস্টেম এখানে সমস্ত পার্সেল কার্যকলাপ ট্র্যাক করবে।',
    'parcel_created' => 'পার্সেল তৈরি হয়েছে',
    'parcel_created_description' => 'পার্সেল সফলভাবে সিস্টেমে তৈরি হয়েছে।',
    'parcel_updated' => 'পার্সেল আপডেট হয়েছে',
    'parcel_updated_description' => 'পার্সেল তথ্য পরিবর্তন করা হয়েছে।',
    
    // Table columns
    'sender_info' => 'প্রেরকের তথ্য',
    'receiver_info' => 'প্রাপকের তথ্য',
    'updated_at' => 'আপডেটের তারিখ',
    
    // Print labels
    'print_label' => 'লেবেল প্রিন্ট করুন',
    'multiple_print_label' => 'একাধিক লেবেল প্রিন্ট করুন',
    
    // Export
    'export_xlsx' => 'এক্সেল এক্সপোর্ট করুন',
    'export_csv' => 'সিএসভি এক্সপোর্ট করুন',
    
    // Messages
    'no_parcels_found' => 'কোন পার্সেল পাওয়া যায়নি',
    'start_creating' => 'আপনার প্রথম পার্সেল তৈরি করে শুরু করুন।',
    'create_first_parcel' => 'প্রথম পার্সেল তৈরি করুন',
    
    // Progress bar labels
    'pending' => 'অপেক্ষমান',
    'in_progress' => 'প্রক্রিয়াধীন',
    'warehouse' => 'গুদাম',
    'deliveryman_assigned' => 'ডেলিভারি ম্যান নিয়োগ',
    'delivered' => 'বিতরণকৃত',
    
    // Table headers
    'sl_no' => 'ক্রমিক নং',
    'event' => 'ঘটনা',
    'description' => 'বিবরণ',
]; 