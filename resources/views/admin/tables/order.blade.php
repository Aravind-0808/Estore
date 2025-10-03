@extends('admin.layouts.app')

@php
    $title = 'Orders Table';
    $header = 'Orders Management';
    $tableTitle = 'Orders List';
    $addButton = 'Add New Order';
    $columns = ['ID', 'User ID', 'Address ID', 'Quantity', 'Total Amount', 'Status'];
    $fields = [
        'id' => 'text',
        'user_id' => 'text',
        'address_id' => 'text',
        'quantity' => 'text',
        'total_amount' => 'text',
        'status' => 'text',
    ];
    $data = $Orders;
    $routes = [
        'create' => 'orders.store',
        'edit'   => 'orders.update',
        'view'   => 'orders.show',
        'delete' => 'orders.destroy',
    ];
@endphp
