<?php
    declare(strict_types=1);

    require_once __DIR__ . '/../../../Level-1/E-1/src/numberChecker.php';
    use PHPUnit\Framework\Attributes\DataProvider;
    use PHPUnit\Framework\TestCase;

    class numberCheckerDataProvider extends TestCase {

        public static function numberCheckerDataProvider() : array {
            return [
                [1, false, true],
                [2, true, true],
                [-1, false, false],
                [0, true, false],
            ];
        }

        #[DataProvider('numberCheckerDataProvider')]

        public function testNumberChecker(int $expected, bool $even, bool $positive) : void {
            $numberChecker = new numberChecker($expected);

            $this->assertEquals($even, $numberChecker->isEven());
            $this->assertEquals($positive, $numberChecker->isPositive());
        }
    }
?>