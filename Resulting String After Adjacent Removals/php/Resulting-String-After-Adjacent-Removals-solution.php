<?php
class Solution {

    /**
     * @param String $s
     * @return String
     */
    function resultingString($s) {
        $n = strlen($s);
        $top = 0;

        for ($i = 0; $i < $n; ++$i) {
            $ch = $s[$i];

            if ($top > 0) {
                $diff = abs(ord($s[$top - 1]) - ord($ch));

                if ($diff === 1 || $diff === 25) {
                    --$top;
                    continue;
                }
            }

            if ($top < $i) {
                $s[$top] = $ch;
            }
            ++$top;
        }

        return $top === $n ? $s : substr($s, 0, $top);
    }
}
