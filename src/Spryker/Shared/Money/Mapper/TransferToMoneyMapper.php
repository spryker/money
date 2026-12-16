<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Shared\Money\Mapper;

use Generated\Shared\Transfer\MoneyTransfer;
use InvalidArgumentException;
use Money\Currency;
use Money\Money;

class TransferToMoneyMapper implements TransferToMoneyMapperInterface
{
    /**
     * @param \Generated\Shared\Transfer\MoneyTransfer $moneyTransfer
     *
     * @throws \InvalidArgumentException
     *
     * @return \Money\Money
     */
    public function convert(MoneyTransfer $moneyTransfer)
    {
        /** @var numeric-string $amount */
        $amount = $moneyTransfer->getAmount();
        $currencyCode = $moneyTransfer->getCurrency()->getCode();

        if ($currencyCode === null || $currencyCode === '') {
            throw new InvalidArgumentException('Currency ISO code must not be empty.');
        }

        return new Money($amount, new Currency($currencyCode));
    }
}
