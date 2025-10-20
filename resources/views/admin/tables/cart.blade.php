@extends('admin.layouts.app')

@php
    $title = 'Carts Table';
    $header = 'Carts Management';
    $tableTitle = 'Carts List';
    $addButton = 'Add New Cart';
    $columns = ['ID', 'User ID', 'Product ID','Variant ID', 'Quantity'];
    $fields = [
        'id' => 'text',
        'user_id' => 'text',
        'product_id' => 'text',
        'variant_id' => 'text',
        'quantity' => 'text',
    ];
    $data = $Carts;
    $routes = [
        'create' => 'carts.store',
        'edit'   => 'carts.update',
        'view'   => 'carts.show',
        'delete' => 'carts.destroy',
    ];
    
    $actions = [
        'add' => false,     
        'view' => true,
        'edit' => false,
        'delete' => true
    ];

    $allowedActions = [];
    foreach ($actions as $action => $isAllowed) {
        if ($isAllowed) {
            $allowedActions[] = $action;
        }
    }
@endphp
