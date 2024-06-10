#!/bin/sh

for i in tests/Artillery/*.yaml; do
    [ -f "$i" ] || break
    artillery run $i
done

