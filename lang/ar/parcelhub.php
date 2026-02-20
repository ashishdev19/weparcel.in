<?php

return [
    'title' => 'إدارة الطرود',
    'create' => 'إنشاء طرد',
    'create_parcel' => 'إنشاء طرد',
    'edit_title' => 'تعديل الطرد',
    'edit_parcel' => 'تعديل الطرد',
    'clone_parcel' => 'نسخ الطرد',
    'update' => 'تحديث الطرد',
    'cancel' => 'إلغاء',
    'save' => 'حفظ الطرد',
    'delete' => 'حذف الطرد',
    
    // Form fields
    'hub' => 'المركز',
    'sender_name' => 'اسم المرسل',
    'sender_phone' => 'هاتف المرسل',
    'sender_pincode' => 'رمز البريد للمرسل',
    'sender_city' => 'مدينة المرسل',
    'sender_address' => 'عنوان المرسل',
    'receiver_name' => 'اسم المستلم',
    'receiver_phone' => 'هاتف المستلم',
    'receiver_pincode' => 'رمز البريد للمستلم',
    'receiver_city' => 'مدينة المستلم',
    'receiver_address' => 'عنوان المستلم',
    'invoice_no' => 'رقم الفاتورة',
    'category' => 'الفئة',
    'weight' => 'الوزن (كجم)',
    'quantity' => 'الكمية',
    'dimensions' => 'الأبعاد',
    'delivery_charge' => 'رسوم التوصيل',
    'liquid_fragile' => 'سائل/هش',
    'priority' => 'الأولوية',
    'normal' => 'عادي',
    'urgent' => 'عاجل',
    'packaging' => 'التغليف',
    'payment_method' => 'طريقة الدفع',
    'cash_collection' => 'تحصيل النقد',
    'note' => 'ملاحظة',
    
    // Table columns
    'tracking_id' => 'معرف التتبع',
    'status' => 'الحالة',
    'amount' => 'المبلغ',
    'created_at' => 'تاريخ الإنشاء',
    'actions' => 'الإجراءات',
    
    // Messages
    'parcel_created' => 'تم إنشاء الطرد بنجاح!',
    'parcel_updated' => 'تم تحديث الطرد بنجاح!',
    'parcel_deleted' => 'تم حذف الطرد بنجاح!',
    'confirm_delete' => 'هل أنت متأكد من أنك تريد حذف هذا الطرد؟',
    'no_parcels' => 'لم يتم العثور على طرود',
    'create_first' => 'ابدأ بإنشاء طردك الأول.',
    
    // Validation messages
    'sender_name_required' => 'اسم المرسل مطلوب.',
    'sender_phone_required' => 'هاتف المرسل مطلوب.',
    'sender_phone_invalid' => 'هاتف المرسل يجب أن يكون 10 أرقام.',
    'sender_pincode_required' => 'رمز البريد للمرسل مطلوب.',
    'sender_pincode_invalid' => 'رمز البريد للمرسل يجب أن يكون 6 أرقام.',
    'sender_city_required' => 'مدينة المرسل مطلوبة.',
    'sender_address_required' => 'عنوان المرسل مطلوب.',
    'receiver_name_required' => 'اسم المستلم مطلوب.',
    'receiver_phone_required' => 'هاتف المستلم مطلوب.',
    'receiver_phone_invalid' => 'هاتف المستلم يجب أن يكون 10 أرقام.',
    'receiver_pincode_required' => 'رمز البريد للمستلم مطلوب.',
    'receiver_pincode_invalid' => 'رمز البريد للمستلم يجب أن يكون 6 أرقام.',
    'receiver_city_required' => 'مدينة المستلم مطلوبة.',
    'receiver_address_required' => 'عنوان المستلم مطلوب.',
    'category_required' => 'الفئة مطلوبة.',
    'weight_required' => 'الوزن مطلوب.',
    'weight_min' => 'الوزن يجب أن يكون أكبر من 0.',
    'quantity_required' => 'الكمية مطلوبة.',
    'quantity_min' => 'الكمية يجب أن تكون 1 على الأقل.',
    'length_required' => 'الطول مطلوب.',
    'length_min' => 'الطول يجب أن يكون أكبر من 0.',
    'breadth_required' => 'العرض مطلوب.',
    'breadth_min' => 'العرض يجب أن يكون أكبر من 0.',
    'height_required' => 'الارتفاع مطلوب.',
    'height_min' => 'الارتفاع يجب أن يكون أكبر من 0.',
    'payment_method_required' => 'طريقة الدفع مطلوبة.',
    'priority_required' => 'الأولوية مطلوبة.',
    
    // Status
    'active' => 'نشط',
    'inactive' => 'غير نشط',
    
    // Payment methods
    'cod' => 'الدفع عند الاستلام',
    'prepaid' => 'مدفوع مسبقاً',
    
    // Details page
    'details_title' => 'تفاصيل الطرد',
    'sender_info' => 'معلومات المرسل',
    'receiver_info' => 'معلومات المستلم',
    'parcel_details' => 'تفاصيل الطرد',
    'payment_info' => 'معلومات الدفع',
    'fragile_liquid' => 'هش/سائل',
    'yes' => 'نعم',
    'no' => 'لا',
    
    // Logs page
    'logs_title' => 'سجلات الطرد',
    'parcel_info' => 'معلومات الطرد',
    'creation_info' => 'معلومات الإنشاء',
    'activity_logs' => 'سجلات النشاط',
    'logs_note' => 'ملاحظة',
    'logs_description' => 'هذا مكان مؤقت لوظيفة التسجيل المستقبلية. سيتتبع النظام جميع أنشطة الطرود هنا.',
    'parcel_created' => 'تم إنشاء الطرد',
    'parcel_created_description' => 'تم إنشاء الطرد بنجاح في النظام.',
    'parcel_updated' => 'تم تحديث الطرد',
    'parcel_updated_description' => 'تم تعديل معلومات الطرد.',
    
    // Table columns
    'sender_info' => 'معلومات المرسل',
    'receiver_info' => 'معلومات المستلم',
    'updated_at' => 'تاريخ التحديث',
    
    // Print labels
    'print_label' => 'طباعة الملصق',
    'multiple_print_label' => 'طباعة ملصقات متعددة',
    
    // Export
    'export_xlsx' => 'تصدير إكسل',
    'export_csv' => 'تصدير CSV',
    
    // Messages
    'no_parcels_found' => 'لم يتم العثور على طرود',
    'start_creating' => 'ابدأ بإنشاء طردك الأول.',
    'create_first_parcel' => 'إنشاء أول طرد',
    
    // Progress bar labels
    'pending' => 'قيد الانتظار',
    'in_progress' => 'قيد المعالجة',
    'warehouse' => 'المستودع',
    'deliveryman_assigned' => 'تم تعيين الموصل',
    'delivered' => 'تم التوصيل',
    
    // Table headers
    'sl_no' => 'الرقم التسلسلي',
    'event' => 'الحدث',
    'description' => 'الوصف',
]; 