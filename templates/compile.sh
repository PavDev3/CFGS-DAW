#!/bin/bash
# Compila un .tex con la imagen Docker daw-latex
# Uso: ./templates/compile.sh ruta/al/archivo.tex
set -e

TEX="$1"
if [ -z "$TEX" ]; then
  echo "Uso: $0 <archivo.tex>"
  exit 1
fi

DIR="$(cd "$(dirname "$TEX")" && pwd)"
FILE="$(basename "$TEX")"

echo "Compilando $FILE en $DIR ..."
docker run --rm -v "$DIR:/work" daw-latex:latest "$FILE"
# Segunda pasada para referencias cruzadas / índices
docker run --rm -v "$DIR:/work" daw-latex:latest "$FILE" > /dev/null 2>&1

PDF="${FILE%.tex}.pdf"
echo "OK: $DIR/$PDF"
