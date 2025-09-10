<?php

/**
 * This file is part of the Spryker Commerce OS.
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

declare(strict_types = 1);

namespace Pyz\Yves\CheckoutPage\Process;

use SprykerShop\Yves\CheckoutPage\Process\StepFactory as SprykerStepFactory;

class StepFactory extends SprykerStepFactory
{
    /**
     * @return array<\Spryker\Yves\StepEngine\Dependency\Step\StepInterface>
     */
    public function getSteps(): array
    {
        return [
            $this->createEntryStep(),
            $this->createCustomerStep(),
            $this->createAddressStep(),
            // Remove or customize the Shipment step:
            // To **remove**, simply comment out or delete the next line:
            // $this->createShipmentStep(),

            // To **customize**, you can replace it with your own step:
            // $this->createCustomShipmentStep(),

            $this->createPaymentStep(),
            $this->createSummaryStep(),
            $this->createPlaceOrderStep(),
            $this->createSuccessStep(),
            $this->createErrorStep(),
        ];
    }
}
