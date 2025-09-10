<?php

/**
 * This file is part of the Spryker Commerce OS.
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

declare(strict_types = 1);

namespace Pyz\Yves\CheckoutPage\Plugin\Router;

use Spryker\Shared\Kernel\Communication\AbstractPlugin;
use Spryker\Yves\Router\Route\RouteCollection;

class CheckoutPageRouteProviderPlugin extends AbstractPlugin
{
    /**
     * @param \Spryker\Yves\Router\RouteCollection $routeCollection
     *
     * @return \Spryker\Yves\Router\RouteCollection
     */
    public function addRoutes(RouteCollection $routeCollection): RouteCollection
    {
        // Copy parent implementation...
        $routeCollection = parent::addRoutes($routeCollection);

        // Then remove the shipment route by name:
        $routeCollection->remove('checkout-shipment');

        return $routeCollection;
    }
}
