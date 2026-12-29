"""Capítulos de unos 5 minutos con examen (mismo archivo en todos los cursos).

Cada lección (.md) se parte en capítulos donde tenga la marca  <!-- capitulo -->  (en una línea
sola, con líneas en blanco alrededor; en GitHub no se ve). Cada capítulo recibe arriba los botones
«Escuchar el capítulo» y «Música de fondo», y al final el examen que está en examenes.json:

    { "leccion1": [ {"p": "¿Pregunta?", "ops": ["A", "B", "C"], "ok": "B",
                     "bien": "Por qué es correcta.", "mal": "Pista sin dar la respuesta.",
                     "repaso": "Título de la parte del capítulo que lo explica"} ], ... }

Los capítulos se llaman como la lección (leccion1) y, si hay más de uno, leccion1-2, leccion1-3...
Cada capítulo queda cerrado hasta aprobar el examen del anterior (lo hace capitulos.js).
"""
import html
import json
import re

MARCA = "<!-- capitulo -->"
PALABRAS_POR_MINUTO = 115          # medido con la voz es-MX-DaliaNeural en estos cursos (tablas incluidas)


def _texto(cuerpo):
    """Texto que se narra (sin bloques de código)."""
    sin_codigo = re.sub(r"<pre>.*?</pre>", " ", cuerpo, flags=re.S)
    return html.unescape(re.sub(r"<[^>]+>", " ", sin_codigo))


def minutos(cuerpo):
    """Estimación por número de palabras (para los avisos)."""
    return max(1, round(len(_texto(cuerpo).split()) / PALABRAS_POR_MINUTO))


def _duraciones(carpeta):
    """Minutos reales de cada página según audio/indice.json (lo escribe generar_audio.py)."""
    indice = carpeta / "audio" / "indice.json"
    if not indice.exists():
        return {}
    return {k: v["d"] / 60 for k, v in json.loads(indice.read_text(encoding="utf-8")).items() if "d" in v}


def _examen(cap, preguntas, sigue, titulo_sigue):
    partes = [f'<h2>Examen del capítulo</h2>',
              f'<div class="examen" data-cap="{cap}" data-sigue="{sigue or ""}" '
              f'data-titulo="{html.escape(titulo_sigue or "", quote=True)}">']
    for n, q in enumerate(preguntas, 1):
        assert q["ok"] in q["ops"], f"{cap}: la respuesta correcta no está entre las opciones: {q['p']}"
        atributos = " ".join(f'data-{k}="{html.escape(v, quote=True)}"' for k, v in (
            ("correcta", q["ok"]), ("opciones", "|".join(q["ops"])), ("bien", q["bien"]),
            ("mal", q["mal"]), ("repaso", q.get("repaso", ""))))
        partes.append(f'<div class="pregunta" {atributos}>'
                      f'<p><strong>Pregunta {n}:</strong> {html.escape(q["p"])}</p></div>')
    partes.append("</div>")
    return "\n".join(partes)


def procesar(paginas, archivo_examenes, es_leccion):
    """paginas: lista de (ancla, título del menú, cuerpo HTML), en orden.
    Devuelve (paginas con las lecciones partidas en capítulos, requisitos {capítulo: anterior})."""
    examenes = json.loads(archivo_examenes.read_text(encoding="utf-8")) if archivo_examenes.exists() else {}
    # 1. Partir.
    capitulos, salida = [], []
    for ancla, titulo, cuerpo in paginas:
        if not es_leccion(ancla):
            salida.append([ancla, titulo, cuerpo])
            continue
        trozos = [t for t in cuerpo.split(MARCA) if t.strip()]
        h1 = re.search(r"<h1>(.*?)</h1>", trozos[0], re.S)
        h1 = h1.group(1) if h1 else html.escape(titulo)
        for k, trozo in enumerate(trozos, 1):
            cap = ancla if k == 1 else f"{ancla}-{k}"
            nombre = titulo if len(trozos) == 1 else f"{titulo} ({k}/{len(trozos)})"
            if k > 1:
                trozo = f"<h1>{h1} <small>({k} de {len(trozos)})</small></h1>\n" + trozo
            fila = [cap, nombre, trozo]
            capitulos.append(fila)
            salida.append(fila)
    # 2. Cabecera y examen de cada capítulo.
    requisitos, faltan = {}, []
    reales = _duraciones(archivo_examenes.parent)   # el letrero muestra lo que dura la grabación
    total = len(capitulos)
    for i, fila in enumerate(capitulos):
        cap, nombre, cuerpo = fila
        siguiente = capitulos[i + 1] if i + 1 < total else None
        preguntas = examenes.get(cap)
        abre = (f"Al final, {len(preguntas)} preguntas abren el capítulo siguiente."
                if preguntas and siguiente else
                "Al final hay un examen corto." if preguntas else "")
        cabecera = (f'<p class="cap-info">Capítulo {i + 1} de {total}. Unos {max(1, round(reales[cap])) if cap in reales else minutos(cuerpo)} minutos. {abre}</p>\n'
                    '<div class="cap-escuchar"></div>\n')
        cuerpo = re.sub(r"(</h1>)", r"\1\n" + cabecera.replace("\\", "\\\\"), cuerpo, count=1)
        if preguntas:
            cuerpo += "\n" + _examen(cap, preguntas, siguiente and siguiente[0], siguiente and siguiente[1])
            if siguiente:
                requisitos[siguiente[0]] = cap
        else:
            faltan.append(cap)
        fila[2] = cuerpo
    if faltan:
        print("Aviso: capítulos sin examen en examenes.json (no cierran el siguiente):", ", ".join(faltan))
    largos = [f"{c} ({minutos(b)} min)" for c, _, b in capitulos if minutos(b) > 6]
    if largos:
        print("Aviso: capítulos de más de 6 minutos (agrega una marca <!-- capitulo -->):", ", ".join(largos))
    cortos = [f"{c} ({minutos(b)} min)" for c, _, b in capitulos if minutos(b) < 4]
    if cortos:
        print("Aviso: capítulos de menos de 4 minutos (agrega explicación o ejemplos):", ", ".join(cortos))
    return [tuple(f) for f in salida], requisitos


def configuracion(clave, requisitos):
    """Script con la configuración de capitulos.js (va antes que el propio capitulos.js)."""
    return ("<script>window.CAPITULOS = " +
            json.dumps({"clave": clave, "requisitos": requisitos}, ensure_ascii=False) + ";</script>\n")
