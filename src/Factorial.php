<?php

class  Factorial{
    public function get_factorial($n){
        if ($n < 0 || !is_int($n)) {
            return null;
        } elseif ($n == 0) {
            return 1;
        } else {
            $result = 1;
            for ($i = 1; $i <= $n; $i++) {
                $result *= $i;
            }
            return $result;
        }
    }
}


?>