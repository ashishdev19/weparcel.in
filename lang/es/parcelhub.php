<?php

return [
    'title' => 'Gestión de Paquetes',
    'create' => 'Crear Paquete',
    'create_parcel' => 'Crear Paquete',
    'edit_title' => 'Editar Paquete',
    'edit_parcel' => 'Editar Paquete',
    'clone_parcel' => 'Clonar Paquete',
    'update' => 'Actualizar Paquete',
    'cancel' => 'Cancelar',
    'save' => 'Guardar Paquete',
    'delete' => 'Eliminar Paquete',
    
    // Form fields
    'hub' => 'Centro',
    'sender_name' => 'Nombre del Remitente',
    'sender_phone' => 'Teléfono del Remitente',
    'sender_pincode' => 'Código Postal del Remitente',
    'sender_city' => 'Ciudad del Remitente',
    'sender_address' => 'Dirección del Remitente',
    'receiver_name' => 'Nombre del Destinatario',
    'receiver_phone' => 'Teléfono del Destinatario',
    'receiver_pincode' => 'Código Postal del Destinatario',
    'receiver_city' => 'Ciudad del Destinatario',
    'receiver_address' => 'Dirección del Destinatario',
    'invoice_no' => 'Número de Factura',
    'category' => 'Categoría',
    'weight' => 'Peso (kg)',
    'quantity' => 'Cantidad',
    'dimensions' => 'Dimensiones',
    'delivery_charge' => 'Cargo de Entrega',
    'liquid_fragile' => 'Líquido/Frágil',
    'priority' => 'Prioridad',
    'normal' => 'Normal',
    'urgent' => 'Urgente',
    'packaging' => 'Empaque',
    'payment_method' => 'Método de Pago',
    'cash_collection' => 'Cobro en Efectivo',
    'note' => 'Nota',
    
    // Table columns
    'tracking_id' => 'ID de Seguimiento',
    'status' => 'Estado',
    'amount' => 'Monto',
    'created_at' => 'Creado el',
    'actions' => 'Acciones',
    
    // Messages
    'parcel_created' => '¡Paquete creado exitosamente!',
    'parcel_updated' => '¡Paquete actualizado exitosamente!',
    'parcel_deleted' => '¡Paquete eliminado exitosamente!',
    'confirm_delete' => '¿Está seguro de que desea eliminar este paquete?',
    'no_parcels' => 'No se encontraron paquetes',
    'create_first' => 'Comience creando su primer paquete.',
    
    // Validation messages
    'sender_name_required' => 'El nombre del remitente es requerido.',
    'sender_phone_required' => 'El teléfono del remitente es requerido.',
    'sender_phone_invalid' => 'El teléfono del remitente debe tener 10 dígitos.',
    'sender_pincode_required' => 'El código postal del remitente es requerido.',
    'sender_pincode_invalid' => 'El código postal del remitente debe tener 6 dígitos.',
    'sender_city_required' => 'La ciudad del remitente es requerida.',
    'sender_address_required' => 'La dirección del remitente es requerida.',
    'receiver_name_required' => 'El nombre del destinatario es requerido.',
    'receiver_phone_required' => 'El teléfono del destinatario es requerido.',
    'receiver_phone_invalid' => 'El teléfono del destinatario debe tener 10 dígitos.',
    'receiver_pincode_required' => 'El código postal del destinatario es requerido.',
    'receiver_pincode_invalid' => 'El código postal del destinatario debe tener 6 dígitos.',
    'receiver_city_required' => 'La ciudad del destinatario es requerida.',
    'receiver_address_required' => 'La dirección del destinatario es requerida.',
    'category_required' => 'La categoría es requerida.',
    'weight_required' => 'El peso es requerido.',
    'weight_min' => 'El peso debe ser mayor que 0.',
    'quantity_required' => 'La cantidad es requerida.',
    'quantity_min' => 'La cantidad debe ser al menos 1.',
    'length_required' => 'La longitud es requerida.',
    'length_min' => 'La longitud debe ser mayor que 0.',
    'breadth_required' => 'El ancho es requerido.',
    'breadth_min' => 'El ancho debe ser mayor que 0.',
    'height_required' => 'La altura es requerida.',
    'height_min' => 'La altura debe ser mayor que 0.',
    'payment_method_required' => 'El método de pago es requerido.',
    'priority_required' => 'La prioridad es requerida.',
    
    // Status
    'active' => 'Activo',
    'inactive' => 'Inactivo',
    
    // Payment methods
    'cod' => 'Contra Reembolso',
    'prepaid' => 'Prepago',
    
    // Details page
    'details_title' => 'Detalles del Paquete',
    'sender_info' => 'Información del Remitente',
    'receiver_info' => 'Información del Destinatario',
    'parcel_details' => 'Detalles del Paquete',
    'payment_info' => 'Información de Pago',
    'fragile_liquid' => 'Frágil/Líquido',
    'yes' => 'Sí',
    'no' => 'No',
    
    // Logs page
    'logs_title' => 'Registros del Paquete',
    'parcel_info' => 'Información del Paquete',
    'creation_info' => 'Información de Creación',
    'activity_logs' => 'Registros de Actividad',
    'logs_note' => 'Nota',
    'logs_description' => 'Este es un marcador de posición para la funcionalidad de registro futura. El sistema rastreará todas las actividades del paquete aquí.',
    'parcel_created' => 'Paquete Creado',
    'parcel_created_description' => 'El paquete fue creado exitosamente en el sistema.',
    'parcel_updated' => 'Paquete Actualizado',
    'parcel_updated_description' => 'La información del paquete fue modificada.',
    
    // Table columns
    'sender_info' => 'Info del Remitente',
    'receiver_info' => 'Info del Destinatario',
    'updated_at' => 'Actualizado el',
    
    // Print labels
    'print_label' => 'Imprimir Etiqueta',
    'multiple_print_label' => 'Imprimir Múltiples Etiquetas',
    
    // Export
    'export_xlsx' => 'Exportar Excel',
    'export_csv' => 'Exportar CSV',
    
    // Messages
    'no_parcels_found' => 'No se encontraron paquetes',
    'start_creating' => 'Comience creando su primer paquete.',
    'create_first_parcel' => 'Crear Primer Paquete',
    
    // Progress bar labels
    'pending' => 'Pendiente',
    'in_progress' => 'En Progreso',
    'warehouse' => 'Almacén',
    'deliveryman_assigned' => 'Repartidor Asignado',
    'delivered' => 'Entregado',
    
    // Table headers
    'sl_no' => 'No. SL',
    'event' => 'Evento',
    'description' => 'Descripción',
]; 