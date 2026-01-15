<?php
    declare(strict_types=1);

    require_once __DIR__ . '/../../../Level-1/E-2/src/speedChecker.php';
    use PHPUnit\Framework\Attributes\DataProvider;
    use PHPUnit\Framework\TestCase;

    class speedCheckerDataProvider extends TestCase {

        public static function speedCheckerDataProvider() : array {
            return [
                ["Vas muy lento.", 20],
                ["Vas a la velocidad adecuada.", 40],
                ["Vas un poco rápido.", 70],
                ["Vas moderadamente rápido.", 90],
                ["Vas demasiado rápido.", 120],
                ["La velocidad introducida no es correcta.", -20],
            ];
        }

        #[DataProvider('speedCheckerDataProvider')]
        
        public function testCheckSpeed(string $expected, int $speed) : void {
            $speedChecker = new speedChecker();
            $this->assertEquals($expected, $speedChecker->checkSpeed($speed));
        }
    }
?>