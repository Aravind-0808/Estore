@extends('admin.layouts.app')

@php
    $title = 'Coupons Table';
    $header = 'Coupons Management';
    $tableTitle = 'Coupons List';
    $addButton = 'Add New Coupon';
    $columns = ['ID', 'Code', 'Type', 'Value', 'Expiry Date', 'Active'];
    $fields = [
        'id' => 'text',
        'code' => 'text',
        'type_id' => 'text',
        'value' => 'text',
        'expiry_date' => 'date',
        'is_active' => 'select',
    ];
    $selectOptions = [
        'is_active' => [
            1 => 'Active',
            0 => 'Inactive',
        ],
    ];
    $data = $Coupons;
    $routes = [
        'create' => 'coupons.store',
        'edit'   => 'coupons.update',
        'view'   => 'coupons.show',
        'delete' => 'coupons.destroy',
    ];
@endphp
