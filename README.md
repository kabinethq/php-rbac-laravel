# kabinet/rbac-laravel

`kabinet/rbac` on Laravel: roles in the app's database, the roles and admins resources, the panel's own users and
the `kabinet:super-admin` command.

## Requirements

- PHP 8.3+
- `kabinet/laravel` 0.1 (Laravel 9.52 – 13)

## Install

```sh
composer require kabinet/rbac-laravel
php artisan migrate        # kabinet_roles, kabinet_role_user, kabinet_users
```

Its service provider is auto-discovered. Then enable RBAC as `kabinet/rbac` shows.

## License

MIT. See [LICENSE](LICENSE).
