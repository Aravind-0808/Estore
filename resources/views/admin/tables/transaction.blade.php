@extends('admin.layouts.app')

@php
    $title = 'Transactions Table';
    $header = 'Transactions Management';
    $tableTitle = 'Transactions List';
    $addButton = 'Add New Transaction';

    $columns = ['ID', 'Order Number', 'Payment Method', 'Amount', 'Status', 'Reference ID', 'Created At'];

    $fields = [
        'id' => 'text',
        'order_id' => 'text',
        'payment_method_id' => 'text',
        'amount' => 'text',
        'status' => 'text',
        'ref_id' => 'text',
        'created_at' => 'text',
    ];

    $selectOptions = [
        'status' => [
            'pending' => 'Pending',
            'completed' => 'Completed',
            'failed' => 'Failed',
        ],
    ];

    $data = $Transactions;

    $routes = [
        'create' => 'transactions.store',
        'edit'   => 'transactions.update',
        'view'   => 'transactions.show',
        'delete' => 'transactions.destroy',
    ];

    $actions = [
        'add' => false,
        'view' => true,
        'edit' => false,
        'delete' => false
    ];

    $allowedActions = [];
    foreach ($actions as $action => $isAllowed) {
        if ($isAllowed) {
            $allowedActions[] = $action;
        }
    }
@endphp
