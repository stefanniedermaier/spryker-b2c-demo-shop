<?php

/**
 * This file is part of the Spryker Commerce OS.
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

declare(strict_types = 1);

namespace Pyz\Zed\Antelope\Persistence;

use Generated\Shared\Transfer\AntelopeCollectionTransfer;
use Generated\Shared\Transfer\AntelopeCriteriaTransfer;
use Spryker\Zed\Kernel\Persistence\AbstractRepository;

/**
 * @method \Pyz\Zed\Antelope\Persistence\AntelopePersistenceFactory getFactory()
 */
class AntelopeRepository extends AbstractRepository implements AntelopeRepositoryInterface
{
    /**
     * @return \Pyz\Zed\Antelope\Persistence\Generated\Shared\Transfer\AntelopeCollectionTransfer
     */
    public function getAntelopeCollection(
        AntelopeCriteriaTransfer $antelopeCriteriaTransfer,
    ): AntelopeCollectionTransfer {
        $antelopeQuery = $this->getFactory()->createAntelopeQuery();

        // Join with AntelopeLocation and AntelopeType
        $antelopeQuery
            ->joinWithPyzAntelopeLocation()
            ->joinWithPyzAntelopeType();

        $antelopeEntities = $antelopeQuery->find();

        return $this->getFactory()
            ->createAntelopeMapper()
            ->mapAntelopeCollectionToAntelopeCollectionTransfer(
                $antelopeEntities,
                new AntelopeCollectionTransfer(),
            );
    }
}
