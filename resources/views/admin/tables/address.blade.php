@extends('admin.layouts.app')

@php
    $title = 'Addresses Table';
    $header = 'Addresses Management';
    $tableTitle = 'Addresses List';
    $addButton = 'Add New Address';
    $columns = ['ID', 'User ID', 'Name', 'Email', 'Country Code', 'Phone', 'Door No', 'Street', 'City', 'State', 'Country', 'Zip Code'];
    $fields = [
        'id' => 'text',
        'user_id' => 'text',
        'name' => 'text',
        'email' => 'text',
        'country_code' => 'text',
        'phone' => 'text',
        'door_no' => 'text',
        'street' => 'text',
        'city' => 'text',
        'state' => 'text',
        'country' => 'text',
        'zip_code' => 'text',
    ];
    $data = $Addresses;
    $routes = [
        'create' => 'addresses.store',
        'edit'   => 'addresses.update',
        'view'   => 'addresses.show',
        'delete' => 'addresses.destroy',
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
