#include <stdio.h>

static void change_copy(int value)
{
    value = 99;
    printf("inside copy: %d\n", value);
}

static void change_original(int *value)
{
    if (value != NULL) {
        *value = 99;
    }
}

static int add(int left, int right)
{
    return left + right;
}

int main(void)
{
    int score = 7;
    change_copy(score);
    printf("after copy: %d\n", score);
    change_original(&score);
    printf("after pointer: %d\n", score);
    printf("sum: %d\n", add(2, 3));
    return 0;
}
