@extends('admin.layouts.app')

@php
    $title = 'Brands Table';
    $header = 'Brands Management';
    $tableTitle = 'Brands List';
    $addButton = 'Add New Brand';

    $columns = ['ID', 'Name', 'Image', 'Active'];

    $fields = [
        'id' => 'text',
        'name' => 'text',
        'img_url' => 'file',
        'is_active' => 'select',
    ];

    $selectOptions = [
        'is_active' => [
            1 => 'Active',
            0 => 'Inactive',
        ],
    ];

    $data = $Brands;

    $routes = [
        'create' => 'brands.store',
        'edit'   => 'brands.update',
        'view'   => 'brands.show',
        'delete' => 'brands.destroy',
    ];
@endphp
