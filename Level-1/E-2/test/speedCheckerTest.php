<?php
    declare(strict_types=1);

    require_once __DIR__ . '/../src/speedChecker.php';
    use PHPunit\Framework\TestCase;

    class speedCheckerTest extends TestCase {

        public function testSpeedCheckerSlow() {
            $speed = new speedChecker();
            $this->assertEquals("Vas muy lento.", $speed->checkSpeed(20));
        }
        public function testSpeedCheckerGood() {
            $speed = new speedChecker();
            $this->assertEquals("Vas a la velocidad adecuada.", $speed->checkSpeed(40));
        }
        public function testSpeedCheckerFast() {
            $speed = new speedChecker();
            $this->assertEquals("Vas un poco rápido.", $speed->checkSpeed(70));
        }
        public function testSpeedCheckerBitFast() {
            $speed = new speedChecker();
            $this->assertEquals("Vas moderadamente rápido.", $speed->checkSpeed(90));
        }
        public function testSpeedCheckerTooFast() {
            $speed = new speedChecker();
            $this->assertEquals("Vas demasiado rápido.", $speed->checkSpeed(120));
        }
        public function testSpeedCheckerIncorrect() {
            $speed = new speedChecker();
            $this->assertEquals("La velocidad introducida no es correcta.", $speed->checkSpeed(-20));
        }
    }
?>