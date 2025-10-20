@extends('admin.layouts.app')

@php
    $title = 'Transaction Logs Table';
    $header = 'Transaction Logs Management';
    $tableTitle = 'Transaction Logs List';
    $addButton = 'Add New Transaction Log';

    $columns = ['ID', 'Transaction ID', 'Action', 'Details', 'Created At'];

    $fields = [
        'id' => 'text',
        'transaction_id' => 'text',
        'action' => 'text',
        'details' => 'textarea',
        'created_at' => 'text',
    ];

    $data = $TransactionLogs;

    $routes = [
        'create' => 'transaction-logs.store',
        'edit'   => 'transaction-logs.update',
        'view'   => 'transaction-logs.show',
        'delete' => 'transaction-logs.destroy',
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
