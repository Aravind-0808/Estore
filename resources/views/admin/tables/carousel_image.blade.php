@extends('admin.layouts.app')

@php
    $title = 'Carousel Images Table';
    $header = 'Carousel Images Management';
    $tableTitle = 'Carousel Images List';
    $addButton = 'Add New Carousel Image';
    $columns = ['ID', 'Title', 'Image', 'Alt Text', 'Is Active', 'Order'];
    $fields = [
        'id' => 'text',
        'title' => 'text',
        'image_url' => 'file',
        'alt_text' => 'text',
        'is_active' => 'select',
        'order' => 'text',
    ];
    $selectOptions = [
        'is_active' => [
            1 => 'Active',
            0 => 'Inactive',
        ],
    ];
    $data = $CarouselImages;
    $routes = [
        'create' => 'carousel-images.store',
        'edit'   => 'carousel-images.update',
        'view'   => 'carousel-images.show',
        'delete' => 'carousel-images.destroy',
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