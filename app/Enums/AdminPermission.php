<?php

namespace App\Enums;

use App\Models\User;

// Every grantable admin permission, add a case here when a new area opens up
enum AdminPermission: string
{
    case ViewAnalytics = 'analytics.view';
    case ViewVendors = 'vendors.view';
    case ManageVendors = 'vendors.manage';
    case ViewMarketers = 'marketers.view';
    case ManageMarketers = 'marketers.manage';
    case ViewCustomers = 'customers.view';
    case ManageCustomers = 'customers.manage';

    // Readable name for the role form
    public function label(): string
    {
        [$area, $action] = explode('.', $this->value);

        return ucfirst($action).' '.$area;
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    // First admin page a staff member may open, null when they have none
    public static function landingRouteFor(User $user): ?string
    {
        $pages = [
            'admin.analytics' => self::ViewAnalytics,
            'admin.vendors.index' => self::ViewVendors,
            'admin.marketers.index' => self::ViewMarketers,
            'admin.customers.index' => self::ViewCustomers,
        ];

        foreach ($pages as $route => $permission) {
            if ($user->can($permission->value)) {
                return $route;
            }
        }

        return null;
    }
}
