<?php

return [
    'title' => '包裹管理',
    'create' => '创建包裹',
    'create_parcel' => '创建包裹',
    'edit_title' => '编辑包裹',
    'edit_parcel' => '编辑包裹',
    'clone_parcel' => '克隆包裹',
    'update' => '更新包裹',
    'cancel' => '取消',
    'save' => '保存包裹',
    'delete' => '删除包裹',
    
    // Form fields
    'hub' => '中心',
    'sender_name' => '发件人姓名',
    'sender_phone' => '发件人电话',
    'sender_pincode' => '发件人邮编',
    'sender_city' => '发件人城市',
    'sender_address' => '发件人地址',
    'receiver_name' => '收件人姓名',
    'receiver_phone' => '收件人电话',
    'receiver_pincode' => '收件人邮编',
    'receiver_city' => '收件人城市',
    'receiver_address' => '收件人地址',
    'invoice_no' => '发票号码',
    'category' => '类别',
    'weight' => '重量 (公斤)',
    'quantity' => '数量',
    'dimensions' => '尺寸',
    'delivery_charge' => '配送费',
    'liquid_fragile' => '液体/易碎',
    'priority' => '优先级',
    'normal' => '普通',
    'urgent' => '紧急',
    'packaging' => '包装',
    'payment_method' => '付款方式',
    'cash_collection' => '现金收款',
    'note' => '备注',
    
    // Table columns
    'tracking_id' => '跟踪编号',
    'status' => '状态',
    'amount' => '金额',
    'created_at' => '创建时间',
    'actions' => '操作',
    
    // Messages
    'parcel_created' => '包裹创建成功！',
    'parcel_updated' => '包裹更新成功！',
    'parcel_deleted' => '包裹删除成功！',
    'confirm_delete' => '您确定要删除这个包裹吗？',
    'no_parcels' => '未找到包裹',
    'create_first' => '开始创建您的第一个包裹。',
    
    // Validation messages
    'sender_name_required' => '发件人姓名是必需的。',
    'sender_phone_required' => '发件人电话是必需的。',
    'sender_phone_invalid' => '发件人电话必须是10位数字。',
    'sender_pincode_required' => '发件人邮编是必需的。',
    'sender_pincode_invalid' => '发件人邮编必须是6位数字。',
    'sender_city_required' => '发件人城市是必需的。',
    'sender_address_required' => '发件人地址是必需的。',
    'receiver_name_required' => '收件人姓名是必需的。',
    'receiver_phone_required' => '收件人电话是必需的。',
    'receiver_phone_invalid' => '收件人电话必须是10位数字。',
    'receiver_pincode_required' => '收件人邮编是必需的。',
    'receiver_pincode_invalid' => '收件人邮编必须是6位数字。',
    'receiver_city_required' => '收件人城市是必需的。',
    'receiver_address_required' => '收件人地址是必需的。',
    'category_required' => '类别是必需的。',
    'weight_required' => '重量是必需的。',
    'weight_min' => '重量必须大于0。',
    'quantity_required' => '数量是必需的。',
    'quantity_min' => '数量必须至少为1。',
    'length_required' => '长度是必需的。',
    'length_min' => '长度必须大于0。',
    'breadth_required' => '宽度是必需的。',
    'breadth_min' => '宽度必须大于0。',
    'height_required' => '高度是必需的。',
    'height_min' => '高度必须大于0。',
    'payment_method_required' => '付款方式是必需的。',
    'priority_required' => '优先级是必需的。',
    
    // Status
    'active' => '活跃',
    'inactive' => '非活跃',
    
    // Payment methods
    'cod' => '货到付款',
    'prepaid' => '预付',
    
    // Details page
    'details_title' => '包裹详情',
    'sender_info' => '发件人信息',
    'receiver_info' => '收件人信息',
    'parcel_details' => '包裹详情',
    'payment_info' => '付款信息',
    'fragile_liquid' => '易碎/液体',
    'yes' => '是',
    'no' => '否',
    
    // Logs page
    'logs_title' => '包裹日志',
    'parcel_info' => '包裹信息',
    'creation_info' => '创建信息',
    'activity_logs' => '活动日志',
    'logs_note' => '备注',
    'logs_description' => '这是未来日志功能的占位符。系统将在此跟踪所有包裹活动。',
    'parcel_created' => '包裹已创建',
    'parcel_created_description' => '包裹在系统中成功创建。',
    'parcel_updated' => '包裹已更新',
    'parcel_updated_description' => '包裹信息已修改。',
    
    // Table columns
    'sender_info' => '发件人信息',
    'receiver_info' => '收件人信息',
    'updated_at' => '更新时间',
    
    // Print labels
    'print_label' => '打印标签',
    'multiple_print_label' => '打印多个标签',
    
    // Export
    'export_xlsx' => '导出Excel',
    'export_csv' => '导出CSV',
    
    // Messages
    'no_parcels_found' => '未找到包裹',
    'start_creating' => '开始创建您的第一个包裹。',
    'create_first_parcel' => '创建第一个包裹',
    
    // Progress bar labels
    'pending' => '待处理',
    'in_progress' => '处理中',
    'warehouse' => '仓库',
    'deliveryman_assigned' => '已分配配送员',
    'delivered' => '已送达',
    
    // Table headers
    'sl_no' => '序号',
    'event' => '事件',
    'description' => '描述',
]; 