@extends('admin.layouts.app')

@php
    $title = 'Orders Table';
    $header = 'Orders Management';
    $tableTitle = 'Orders List';
    $addButton = 'Add New Order';
    $columns = ['Order Number', 'User ID', 'Address ID', 'Subtotal', 'Discount', 'Total Amount', 'Order Status','Payment Status'];
    $fields = [
        'order_number' => 'text',
        'user_id' => 'text',
        'address_id' => 'text',
        'subtotal' => 'text',
        'discount' => 'text',
        'total_amount' => 'text',
        'order_status' => 'text',
        'payment_status' => 'text',
    ];
    $data = $Orders;
    $routes = [
        'create' => 'orders.store',
        'edit'   => 'orders.update',
        'view'   => 'orders.show',
        'delete' => 'orders.destroy',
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
