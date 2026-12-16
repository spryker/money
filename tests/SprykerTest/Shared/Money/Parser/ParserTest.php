<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Shared\Money\Parser;

use Codeception\Test\Unit;
use Generated\Shared\Transfer\CurrencyTransfer;
use Money\Currencies\ISOCurrencies;
use Money\Parser\IntlMoneyParser;
use NumberFormatter;
use Spryker\Shared\Money\Dependency\Parser\MoneyToParserBridge;
use Spryker\Shared\Money\Mapper\MoneyToTransferMapper;
use Spryker\Shared\Money\Parser\Parser;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Shared
 * @group Money
 * @group Parser
 * @group ParserTest
 * Add your own group annotations below this line
 */
class ParserTest extends Unit
{
    protected const string LOCALE_DE = 'de_DE';

    protected const string VALUE_EUR = '10,00 €';

    protected const string CURRENCY_CODE_EUR = 'EUR';

    protected const string EXPECTED_AMOUNT = '1000';

    /**
     * @dataProvider parseData
     *
     * @param string $value
     * @param string $locale
     * @param string $isoCode
     * @param string $expectedAmount
     *
     * @return void
     */
    public function testParseShouldReturnMoneyTransfer(string $value, string $locale, string $isoCode, string $expectedAmount): void
    {
        $parser = $this->getParser($locale);
        $currencyTransfer = new CurrencyTransfer();
        $currencyTransfer->setCode($isoCode);

        $moneyTransfer = $parser->parse($value, $currencyTransfer);

        $this->assertSame($expectedAmount, $moneyTransfer->getAmount());
    }

    public function parseData(): array
    {
        return [
            ['10,00 €', 'de_DE', 'EUR', '1000'],
            ['10,99 €', 'de_DE', 'EUR', '1099'],
            ['1000 ¥', 'de_DE', 'JPY', '1000'],
            ['1099 ¥', 'de_DE', 'JPY', '1099'],
        ];
    }

    /**
     * @dataProvider emptyCurrencyCodeDataProvider
     */
    public function testParseWithoutCurrencyCodeShouldUseCurrencyOfValue(?string $currencyCode): void
    {
        // Arrange
        $parser = $this->getParser(static::LOCALE_DE);

        // Act
        $moneyTransfer = $parser->parse(static::VALUE_EUR, (new CurrencyTransfer())->setCode($currencyCode));

        // Assert
        $this->assertSame(static::EXPECTED_AMOUNT, $moneyTransfer->getAmount());
        $this->assertSame(static::CURRENCY_CODE_EUR, $moneyTransfer->getCurrencyOrFail()->getCode());
    }

    /**
     * @return array<string, array{string|null}>
     */
    public static function emptyCurrencyCodeDataProvider(): array
    {
        return [
            'missing currency code' => [null],
            'empty currency code' => [''],
        ];
    }

    protected function getParser(string $locale): Parser
    {
        $numberFormatter = new NumberFormatter($locale, NumberFormatter::CURRENCY);
        $intlMoneyParser = new IntlMoneyParser($numberFormatter, new ISOCurrencies());

        $moneyToParserBridge = new MoneyToParserBridge($intlMoneyParser);

        $moneyToTransferMapper = new MoneyToTransferMapper();
        $parser = new Parser($moneyToParserBridge, $moneyToTransferMapper);

        return $parser;
    }
}
