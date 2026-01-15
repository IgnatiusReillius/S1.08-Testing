<?php
    declare(strict_types=1);

    class speedChecker {

        function checkSpeed(int $speed) : string {
            if ($speed >= 1 && $speed < 30) {
                return "Vas muy lento.";
            }
            else if ($speed >= 30 && $speed < 60) {
                return "Vas a la velocidad adecuada.";
            }
            else if ($speed >= 60 && $speed < 80) {
                return "Vas un poco rápido.";
            }
            else if ($speed >= 80 && $speed < 100) {
                return "Vas moderadamente rápido.";
            }
            else if ($speed >= 100) {
                return "Vas demasiado rápido.";
            }
            else {
                return "La velocidad introducida no es correcta.";
            }
        }
    }
?>