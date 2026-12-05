# Intuition

The order of removal matters. In `abc`, both `ab` and `bc` can be removed, but the leftmost pair is `ab`, so the answer is `c`.

A stack lets us enforce the leftmost rule in one pass. Python strings are immutable, so we convert the input to a `bytearray` and use its prefix as the stack. This avoids allocating a separate stack list.

# Approach

- **Track the stack size.** `top` is the number of bytes in the stack. When `top > 0`, `buf[top - 1]` is the top byte.
- **Check the current pair.** Indexing a `bytearray` returns an integer, so subtract the current byte from the top byte and take the absolute value. A difference of `1` means the letters are consecutive; a difference of `25` handles `a` and `z` in either order.
- **Pop or push.** If the pair is removable, decrement `top` and skip the current byte. Otherwise, keep the current byte at `buf[top]` and increment `top`. Only write if `top < i`: when `top == i`, the byte is already in place. No unread byte is overwritten.
- **Return the result.** The first `top` bytes are the answer. If no pair was removed, return the original string directly. Otherwise, decode the remaining prefix as ASCII.

**Why this respects the leftmost rule:** Before each iteration, the remaining string consists of the stack followed by the unread suffix. There are no removable pairs inside the stack. If its top and the current byte form a valid pair, that pair is therefore the leftmost one. If they do not, pushing the current byte preserves the invariant. Popping also preserves it because removing the top cannot create a new pair inside the stack. When the unread suffix is empty, no removable pair remains.

For example, in `adcb`, reading `c` removes `dc` and leaves `a` on the stack. Reading `b` then removes `ab`, producing the empty string.

# Complexity

- **Time complexity: Θ(n)**, where `n` is the input length. Buffer creation, the single scan, and decoding together take linear time. This is optimal in the worst case: for an all-`a` input of length at least two, changing any unread character to `b` would change the answer.
- **Space complexity: O(n)** in Python because creating a mutable `bytearray` requires a new buffer. Beyond that buffer, the scan uses only **O(1)** extra space. The final slice and decoded result can also take linear space.

# Code

```python
class Solution:
    def resultingString(self, s: str) -> str:
        buf = bytearray(s, "ascii")
        top = 0

        for i in range(len(buf)):
            ch = buf[i]

            if top > 0:
                diff = abs(buf[top - 1] - ch)
                if diff == 1 or diff == 25:
                    top -= 1
                    continue

            if top < i:
                buf[top] = ch
            top += 1

        return s if top == len(buf) else buf[:top].decode("ascii")
```
