<?php

namespace Kabinet\Rbac\Laravel;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Kabinet\Rbac\Rbac;

/**
 * `php artisan kabinet:user ann@example.com`: with the panel's own users (`kabinet.users` = `kabinet`) creates a
 * missing one, asking for the name and a password. `--admin` also gives the user the `Super admin` role (every
 * permission), made on first use: the first admin of a fresh install, who then hands out the rest in the panel.
 */
final class UserCommand extends Command
{
    public const ROLE = 'Super admin';

    protected $signature = 'kabinet:user {email : The user\'s email} {--admin : Give the user every permission}';

    protected $description = 'Create a kabinet user, or with --admin give one every permission';

    public function handle(): int
    {
        $provider = config('auth.guards.kabinet.provider');
        if (config("auth.providers.{$provider}.driver") !== 'eloquent') {
            $this->error("The kabinet guard's user provider `{$provider}` is not an Eloquent one: give the role in the database (kabinet_role_user).");

            return self::FAILURE;
        }
        $model = config("auth.providers.{$provider}.model");
        $email = $this->argument('email');
        $user = $model::query()->where('email', $email)->first();
        if ($user === null && $model !== Admin::class) {
            $this->error("No user with the email {$email}.");

            return self::FAILURE;
        }
        $user ??= $this->admin($email);
        if ($user === null) {
            return self::FAILURE;
        }
        if (! $this->option('admin')) {
            $this->info("{$email} is a kabinet user.");

            return self::SUCCESS;
        }
        // Whatever a role of that name granted so far: the command's promise is every permission.
        $role = Role::query()->updateOrCreate(['name' => self::ROLE], ['permissions' => [Rbac::ALL]]);
        DB::table(Role::USERS)->insertOrIgnore(['role_id' => $role->getKey(), 'user_id' => (string) $user->getKey()]);
        $this->info("{$email} is a super admin.");

        return self::SUCCESS;
    }

    private function admin(string $email): ?Admin
    {
        $password = (string) $this->secret('Password (8+ characters)');
        if (mb_strlen($password) < 8) {
            $this->error('The password must be at least 8 characters.');

            return null;
        }

        return Admin::query()->create(['name' => $this->ask('Name', strstr($email, '@', true)), 'email' => $email, 'password' => $password]);
    }
}
