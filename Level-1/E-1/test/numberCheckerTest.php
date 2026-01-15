<?php
    declare(strict_types=1);

    require __DIR__ . '/../src/numberChecker.php';
    use PHPUnit\Framework\TestCase;

    class NumberCheckerTest extends TestCase {
        
        private $numberCheckerPositiveOdd, $numberCheckerPositiveEven, $numberCheckerNegative, $numberCheckerZero;

        protected function setUp() : void
        {
            $this->numberCheckerPositiveOdd = new NumberChecker(1);
            $this->numberCheckerPositiveEven = new NumberChecker(2);
            $this->numberCheckerNegative = new NumberChecker(-1);
            $this->numberCheckerZero = new NumberChecker(0);
        }
        
        protected function tearDown() : void
        {
            $this->numberCheckerPositiveOdd = NULL;
            $this->numberCheckerPositiveEven = NULL;
            $this->numberCheckerNegative = NULL;
            $this->numberCheckerZero = NULL;
        }

        public function testIsEven() : void {
            $this->assertTrue($this->numberCheckerPositiveEven->isEven());
        }

        public function testIsOdd() : void {
            $this->assertFalse($this->numberCheckerPositiveOdd->isEven());
        }

        public function testIsPositive() : void {
            $this->assertTrue($this->numberCheckerPositiveEven->isPositive());
        }

        public function testIsNegative() : void {
            $this->assertFalse($this->numberCheckerNegative->isPositive());
        }

        public function testIsEvenAndPositive() : void {
            $this->assertTrue($this->numberCheckerZero->isEven());
            $this->assertFalse($this->numberCheckerZero->isPositive());
        }
    
    }
?>