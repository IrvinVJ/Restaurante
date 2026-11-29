<?php

namespace App\Menu;

use App\Support\Plan;
use JeroenNoten\LaravelAdminLte\Menu\Filters\FilterInterface;

/**
 * Oculta del menú de AdminLTE los ítems cuyo módulo no está en el plan.
 * Uso en config/adminlte.php: 'plan' => 'compras'
 */
class PlanFilter implements FilterInterface
{
    public function transform($item)
    {
        if (isset($item['plan']) && !Plan::tiene($item['plan'])) {
            $item['restricted'] = true;
        }

        return $item;
    }
}
