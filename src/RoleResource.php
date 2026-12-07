<?php

namespace Kabinet\Rbac\Laravel;

use Kabinet\Form\Form;
use Kabinet\Form\TextInput;
use Kabinet\Rbac\Permissions;
use Kabinet\Resource;
use Kabinet\Table\Table;
use Kabinet\Table\TextColumn;

/** Roles and what they grant. Who may manage them is RBAC's too: `roles.*`. */
final class RoleResource extends Resource
{
    public const MODEL = Role::class;

    public const NAME = 'roles';

    public const LABEL = 'Roles';

    public const GROUP = ['Access'];

    public static function label(): string
    {
        return __(static::LABEL);
    }

    public static function group(): array
    {
        return array_map(__(...), static::GROUP);
    }

    public const ICON = 'shield';

    public function form(): Form
    {
        return Form::make([
            TextInput::make('name')->label(__('Name'))->required()->maxLength(255)->unique(),
            Permissions::make('permissions'),
        ]);
    }

    public function table(): Table
    {
        return Table::make()->columns([TextColumn::make('name')->label(__('Name'))->sortable()->searchable()]);
    }

    public function bulkDeletes(): ?\Closure
    {
        // Each role still needs `roles.delete`.
        return fn (object $user) => true;
    }
}
