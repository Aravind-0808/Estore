@extends('admin.layouts.app')

@php
    $title = 'Categories Table';
    $header = 'Categories Management';
    $tableTitle = 'Categories List';
    $addButton = 'Add New Category';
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
    $data = $Categories;
    $routes = [
        'create' => 'categories.store',
        'edit'   => 'categories.update',
        'view'   => 'categories.show',
        'delete' => 'categories.destroy',
    ];
    
    $actions = [
        'add' => true,     
        'view' => true,
        'edit' => true,
        'delete' => true
    ];

    $allowedActions = [];
    foreach ($actions as $action => $isAllowed) {
        if ($isAllowed) {
            $allowedActions[] = $action;
        }
    }
@endphp
