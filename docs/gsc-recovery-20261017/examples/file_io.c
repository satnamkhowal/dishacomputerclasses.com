#include <stdio.h>
#include <string.h>

int main(int argc, char **argv)
{
    int empty = argc == 2 && strcmp(argv[1], "empty") == 0;
    if (argc > 2 || (argc == 2 && !empty)) {
        fputs("usage: file_io [empty]\n", stderr);
        return 2;
    }

    FILE *stream = tmpfile();
    if (stream == NULL) {
        perror("tmpfile");
        return 1;
    }

    int status = 0;
    if (!empty && fputs("Java practice\nC file handling\n", stream) == EOF) {
        perror("write");
        status = 1;
        goto cleanup;
    }
    if (fseek(stream, 0L, SEEK_SET) != 0) {
        perror("seek");
        status = 1;
        goto cleanup;
    }

    char buffer[64];
    unsigned int chunks = 0;
    while (fgets(buffer, sizeof buffer, stream) != NULL) {
        if (fputs(buffer, stdout) == EOF) {
            status = 1;
            goto cleanup;
        }
        ++chunks;
    }
    if (ferror(stream)) {
        fputs("read failed\n", stderr);
        status = 1;
        goto cleanup;
    }
    if (printf("chunks read: %u\n", chunks) < 0) {
        status = 1;
    }

cleanup:
    if (fclose(stream) == EOF) {
        perror("close");
        status = 1;
    }
    return status;
}
