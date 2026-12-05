# Intuition

The order of removal matters. In `abc`, both `ab` and `bc` are valid pairs, but removing the leftmost pair `ab` leaves `c`. Removing `bc` first would incorrectly leave `a`.

A stack lets us enforce this order in a single left-to-right pass. Instead of allocating a separate PHP array, we use the beginning of the input string as the stack.

# Approach

- **Track the stack size:** `$top` is the number of characters in the stack. When `$top > 0`, `$s[$top - 1]` is the top character.
- **Check the current pair:** Use `ord()` to compare the current character with the top of the stack. An absolute difference of `1` means the letters are consecutive; `25` handles the circular pair `a` and `z` in either order.
- **Pop or push:** If the pair can be removed, decrement `$top` and skip the current character. Otherwise, keep the current character at `$s[$top]` and increment `$top`. Write only when `$top < $i`; when they are equal, the character is already in place. This never overwrites unread input.
- **Return the result:** The first `$top` characters form the answer. Return the original string directly if no removals occurred.

**Why this respects the leftmost rule:** The remaining string consists of the stack followed by the unread suffix. The stack contains no removable pair, so if its top and the current character form a valid pair, that pair must be the leftmost one. If they do not, pushing the current character preserves the invariant. Popping also preserves it because it only removes the last character of the stack. Once the suffix is empty, no removable pair remains.

For example, in `adcb`, reading `c` removes `dc` and leaves `a` on the stack. The next character, `b`, then removes `ab`, producing the empty string.

# Complexity

- **Time complexity: Θ(n)**, where `n` is the input length. The algorithm makes one pass, and any string copy or final `substr()` call takes at most linear time. This is optimal in the worst case: in an all-`a` input of length at least two, changing any unread character to `b` can change the answer.
- **Space complexity: O(1) auxiliary space** if the input buffer can be reused in place and the returned string is excluded. In PHP, writing to a shared string may trigger an **O(n)** copy because of copy-on-write, and `substr()` may allocate a separate result. The actual worst-case extra memory in PHP is therefore **O(n)**, but no separate stack array is needed.

# Code

```php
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
```
