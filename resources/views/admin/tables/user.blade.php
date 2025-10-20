@extends('admin.layouts.app')

@php
    $title = 'Users Table';
    $header = 'Users Management';
    $tableTitle = 'Users List';
    $addButton = 'Add New User';

    $columns = ['ID', 'Name', 'Email','Password', 'Role', 'Status', 'Created At'];

    $fields = [
        'id' => 'text',
        'name' => 'text',
        'email' => 'email',
        'password' => 'password',
        'role_id' => 'select',
        'status' => 'select',
        'created_at' => 'date',
    ];

    $data = $users;

    $selectOptions = [
        'status' => [
            1 => 'Active',
            0 => 'Inactive',
        ],
        'role_id' => \App\Models\Role::pluck('name', 'id')->toArray(),
    ];

    $routes = [
        'index' => 'admin.users.index',
        'create' => 'admin.users.store',
        'edit' => 'admin.users.update',
        'view' => 'admin.users.show',
        'delete' => 'admin.users.destroy',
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