@extends('admin.layouts.app')

@php
    $title = 'Products Table';
    $header = 'Products Management';
    $tableTitle = 'Products List';
    $addButton = 'Add New Product';
    $columns = ['ID', 'Name', 'Primary Image', 'Secondary Images', 'Short Description', 'Long Description', 'Category', 'Brand', 'Original Price', 'Discount %', 'Discounted Price'];
    $fields = [
        'id' => 'text',
        'name' => 'text',
        'primary_img_url' => 'file',
        'secondary_img_url_json' => 'file-multiple',
        'short_description' => 'textarea',
        'long_description' => 'textarea',
        'category_id' => 'select',
        'brand_id' => 'select',
        'original_price' => 'text',
        'discount_percentage' => 'text',
        'discounted_price' => 'text',
    ];
    $selectOptions = [
        'category_id' => $Categories->pluck('name', 'id')->toArray(),
        'brand_id' => $Brands->pluck('name', 'id')->toArray(),
    ];
    $data = $Products;
    $routes = [
        'create' => 'products.store',
        'edit'   => 'products.update',
        'view'   => 'products.show',
        'delete' => 'products.destroy',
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
