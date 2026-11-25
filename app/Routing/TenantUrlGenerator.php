<?php

namespace App\Routing;

use App\Models\Tenant;
use Illuminate\Routing\UrlGenerator;
use Illuminate\Support\Str;

class TenantUrlGenerator extends UrlGenerator
{
    public function route($name, $parameters = [], $absolute = true)
    {
        $url = parent::route($name, $parameters, $absolute);
        $tenant = Tenant::current();

        if (! $tenant || $this->isExcluded($name)) {
            return $url;
        }

        $prefixed = '/'.$tenant->slug.parent::route($name, $parameters, false);

        if (! $absolute) {
            return $prefixed;
        }

        return $this->to($prefixed, [], null);
    }

    private function isExcluded(string $name): bool
    {
        if (Str::startsWith($name, ['tenants.', 'account.'])) {
            return true;
        }

        return in_array($name, [
            'login',
            'register',
            'register.store',
            'logout',
            'tenant.dashboard',
            'tenant.enter',
            'tenant.switch',
            'tenant.manage',
        ], true);
    }
}
