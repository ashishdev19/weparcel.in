<?php

return [
    'title' => 'Gestion des Colis',
    'create' => 'Créer un Colis',
    'create_parcel' => 'Créer un Colis',
    'edit_title' => 'Modifier le Colis',
    'edit_parcel' => 'Modifier le Colis',
    'clone_parcel' => 'Cloner le Colis',
    'update' => 'Mettre à Jour le Colis',
    'cancel' => 'Annuler',
    'save' => 'Enregistrer le Colis',
    'delete' => 'Supprimer le Colis',
    
    // Form fields
    'hub' => 'Centre',
    'sender_name' => 'Nom de l\'Expéditeur',
    'sender_phone' => 'Téléphone de l\'Expéditeur',
    'sender_pincode' => 'Code Postal de l\'Expéditeur',
    'sender_city' => 'Ville de l\'Expéditeur',
    'sender_address' => 'Adresse de l\'Expéditeur',
    'receiver_name' => 'Nom du Destinataire',
    'receiver_phone' => 'Téléphone du Destinataire',
    'receiver_pincode' => 'Code Postal du Destinataire',
    'receiver_city' => 'Ville du Destinataire',
    'receiver_address' => 'Adresse du Destinataire',
    'invoice_no' => 'Numéro de Facture',
    'category' => 'Catégorie',
    'weight' => 'Poids (kg)',
    'quantity' => 'Quantité',
    'dimensions' => 'Dimensions',
    'delivery_charge' => 'Frais de Livraison',
    'liquid_fragile' => 'Liquide/Fragile',
    'priority' => 'Priorité',
    'normal' => 'Normal',
    'urgent' => 'Urgent',
    'packaging' => 'Emballage',
    'payment_method' => 'Méthode de Paiement',
    'cash_collection' => 'Encaissement',
    'note' => 'Note',
    
    // Table columns
    'tracking_id' => 'ID de Suivi',
    'status' => 'Statut',
    'amount' => 'Montant',
    'created_at' => 'Créé le',
    'actions' => 'Actions',
    
    // Messages
    'parcel_created' => 'Colis créé avec succès !',
    'parcel_updated' => 'Colis mis à jour avec succès !',
    'parcel_deleted' => 'Colis supprimé avec succès !',
    'confirm_delete' => 'Êtes-vous sûr de vouloir supprimer ce colis ?',
    'no_parcels' => 'Aucun colis trouvé',
    'create_first' => 'Commencez par créer votre premier colis.',
    
    // Validation messages
    'sender_name_required' => 'Le nom de l\'expéditeur est requis.',
    'sender_phone_required' => 'Le téléphone de l\'expéditeur est requis.',
    'sender_phone_invalid' => 'Le téléphone de l\'expéditeur doit contenir 10 chiffres.',
    'sender_pincode_required' => 'Le code postal de l\'expéditeur est requis.',
    'sender_pincode_invalid' => 'Le code postal de l\'expéditeur doit contenir 6 chiffres.',
    'sender_city_required' => 'La ville de l\'expéditeur est requise.',
    'sender_address_required' => 'L\'adresse de l\'expéditeur est requise.',
    'receiver_name_required' => 'Le nom du destinataire est requis.',
    'receiver_phone_required' => 'Le téléphone du destinataire est requis.',
    'receiver_phone_invalid' => 'Le téléphone du destinataire doit contenir 10 chiffres.',
    'receiver_pincode_required' => 'Le code postal du destinataire est requis.',
    'receiver_pincode_invalid' => 'Le code postal du destinataire doit contenir 6 chiffres.',
    'receiver_city_required' => 'La ville du destinataire est requise.',
    'receiver_address_required' => 'L\'adresse du destinataire est requise.',
    'category_required' => 'La catégorie est requise.',
    'weight_required' => 'Le poids est requis.',
    'weight_min' => 'Le poids doit être supérieur à 0.',
    'quantity_required' => 'La quantité est requise.',
    'quantity_min' => 'La quantité doit être au moins 1.',
    'length_required' => 'La longueur est requise.',
    'length_min' => 'La longueur doit être supérieure à 0.',
    'breadth_required' => 'La largeur est requise.',
    'breadth_min' => 'La largeur doit être supérieure à 0.',
    'height_required' => 'La hauteur est requise.',
    'height_min' => 'La hauteur doit être supérieure à 0.',
    'payment_method_required' => 'La méthode de paiement est requise.',
    'priority_required' => 'La priorité est requise.',
    
    // Status
    'active' => 'Actif',
    'inactive' => 'Inactif',
    
    // Payment methods
    'cod' => 'Paiement à la Livraison',
    'prepaid' => 'Prépayé',
    
    // Details page
    'details_title' => 'Détails du Colis',
    'sender_info' => 'Informations de l\'Expéditeur',
    'receiver_info' => 'Informations du Destinataire',
    'parcel_details' => 'Détails du Colis',
    'payment_info' => 'Informations de Paiement',
    'fragile_liquid' => 'Fragile/Liquide',
    'yes' => 'Oui',
    'no' => 'Non',
    
    // Logs page
    'logs_title' => 'Journaux du Colis',
    'parcel_info' => 'Informations du Colis',
    'creation_info' => 'Informations de Création',
    'activity_logs' => 'Journaux d\'Activité',
    'logs_note' => 'Note',
    'logs_description' => 'Ceci est un espace réservé pour la fonctionnalité de journalisation future. Le système suivra toutes les activités du colis ici.',
    'parcel_created' => 'Colis Créé',
    'parcel_created_description' => 'Le colis a été créé avec succès dans le système.',
    'parcel_updated' => 'Colis Mis à Jour',
    'parcel_updated_description' => 'Les informations du colis ont été modifiées.',
    
    // Table columns
    'sender_info' => 'Info Expéditeur',
    'receiver_info' => 'Info Destinataire',
    'updated_at' => 'Mis à jour le',
    
    // Print labels
    'print_label' => 'Imprimer l\'Étiquette',
    'multiple_print_label' => 'Imprimer Plusieurs Étiquettes',
    
    // Export
    'export_xlsx' => 'Exporter Excel',
    'export_csv' => 'Exporter CSV',
    
    // Messages
    'no_parcels_found' => 'Aucun colis trouvé',
    'start_creating' => 'Commencez par créer votre premier colis.',
    'create_first_parcel' => 'Créer le Premier Colis',
    
    // Progress bar labels
    'pending' => 'En Attente',
    'in_progress' => 'En Cours',
    'warehouse' => 'Entrepôt',
    'deliveryman_assigned' => 'Livreur Assigné',
    'delivered' => 'Livré',
    
    // Table headers
    'sl_no' => 'N° SL',
    'event' => 'Événement',
    'description' => 'Description',
]; 