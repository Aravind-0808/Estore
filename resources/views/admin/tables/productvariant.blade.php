@extends('admin.layouts.app')

@php
    $title = 'Product Variants Table';
    $header = 'Product Variants Management';
    $tableTitle = 'Product Variants List';
    $addButton = 'Add New Product Variant';
    $columns = ['ID', 'Product ID', 'Color', 'Size', 'Stock Quantity'];
    $fields = [
        'id' => 'text',
        'product_id' => 'select',
        'color' => 'text',
        'size' => 'text',
        'stock_quantity' => 'text',
    ];
    $selectOptions = [
        'product_id' => $Products->pluck('name', 'id')->toArray(),
    ];
    $data = $ProductVariants;
    $routes = [
        'create' => 'product-variants.store',
        'edit'   => 'product-variants.update',
        'view'   => 'product-variants.show',
        'delete' => 'product-variants.destroy',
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
