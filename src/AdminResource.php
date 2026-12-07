<?php

namespace Kabinet\Rbac\Laravel;

use Kabinet\Form\Form;
use Kabinet\Form\Password;
use Kabinet\Form\TextInput;
use Kabinet\Resource;
use Kabinet\Table\Table;
use Kabinet\Table\TextColumn;

/** The panel's own users (`kabinet.users` = `kabinet`) and their roles. */
final class AdminResource extends Resource
{
    public const MODEL = Admin::class;

    public const NAME = 'admins';

    public const LABEL = 'Admins';

    public const GROUP = ['Access'];

    public static function label(): string
    {
        return __(static::LABEL);
    }

    public static function group(): array
    {
        return array_map(__(...), static::GROUP);
    }

    public const ICON = 'users';

    public function form(): Form
    {
        return Form::make([
            TextInput::make('name')->label(__('Full name'))->required()->maxLength(255),
            TextInput::make('email')->label(__('Email'))->required()->maxLength(255)->unique(),
            Password::make('password')->label(__('Password')),
            Roles::make('role_ids'),
        ]);
    }

    public function table(): Table
    {
        return Table::make()->columns([
            TextColumn::make('name')->label(__('Full name'))->sortable()->searchable(),
            TextColumn::make('email')->label(__('Email'))->sortable()->searchable(),
        ]);
    }
}
