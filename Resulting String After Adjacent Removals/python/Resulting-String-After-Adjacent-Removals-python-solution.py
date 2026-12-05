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