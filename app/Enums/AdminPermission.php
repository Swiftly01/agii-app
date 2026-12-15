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
    case ViewCategories = 'categories.view';
    case ManageCategories = 'categories.manage';
    // Pending and all adverts
    case ViewProducts = 'products.view';
    case ApproveProducts = 'products.approve';
    // Edit and delete any advert, plus feature toggle
    case ManageProducts = 'products.manage';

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
            'admin.products.pendinglist' => self::ViewProducts,
            'admin.categories.index' => self::ViewCategories,
        ];

        foreach ($pages as $route => $permission) {
            if ($user->can($permission->value)) {
                return $route;
            }
        }

        return null;
    }
}
