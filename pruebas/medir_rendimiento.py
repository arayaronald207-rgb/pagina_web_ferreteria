"""Medición repetible de RNF005 en el área pública: solo peticiones GET, sin formularios.

Uso (desde una carpeta fuera del proyecto):
    python medir_rendimiento.py http://localhost/pagina_web_ferreteria/public/ C:/ruta/resultado.json

Por cada página y ancho hace una carga de precalentamiento que se descarta y luego
5 cargas en frío, cada una en un contexto nuevo (sin caché ni cookies). Registra
loadEventEnd de Navigation Timing, LCP y las peticiones a dominios de Google.
"""
import argparse
import json
import os
import platform
import statistics
import sys
from datetime import datetime
from pathlib import Path
from urllib.parse import urlparse
from playwright.sync_api import sync_playwright

RAIZ = Path(__file__).resolve().parents[1]
CHROME = os.environ.get('CRUCE_CHROME', r'C:\Program Files\Google\Chrome\Application\chrome.exe')
PAGINAS = ['index.php', 'catalogo.php', 'producto.php?id=2']
ANCHOS = {'1366': {'width': 1366, 'height': 768}, '375': {'width': 375, 'height': 812}}
DOMINIOS_GOOGLE = ('google.com', 'googleapis.com', 'gstatic.com')
CARGAS = 5

# El LCP se registra desde el inicio de la carga; se conserva el último candidato.
OBSERVAR_LCP = '''
window.__lcp = null;
new PerformanceObserver(lista => {
    const entradas = lista.getEntries();
    window.__lcp = entradas[entradas.length - 1].startTime;
}).observe({ type: 'largest-contentful-paint', buffered: true });
'''


def es_google(url):
    dominio = urlparse(url).hostname or ''
    return any(dominio == d or dominio.endswith('.' + d) for d in DOMINIOS_GOOGLE)


def medir_carga(navegador, base, pagina, ventana, espera):
    contexto = navegador.new_context(viewport=ventana)
    google, bloqueadas = [], []

    def filtrar(ruta):
        # Ninguna petición que no sea GET llega al sitio local: la medición no puede escribir datos.
        peticion = ruta.request
        if peticion.url.startswith(base) and peticion.method != 'GET':
            bloqueadas.append(peticion.method + ' ' + peticion.url)
            ruta.abort()
        else:
            ruta.continue_()

    try:
        contexto.add_init_script(OBSERVAR_LCP)
        contexto.route('**/*', filtrar)
        contexto.on('request', lambda peticion: google.append(peticion.url) if es_google(peticion.url) else None)
        hoja = contexto.new_page()
        respuesta = hoja.goto(base + pagina, wait_until='load')
        hoja.wait_for_function('performance.getEntriesByType("navigation")[0].loadEventEnd > 0')
        # Margen tras el evento load para contar también lo que se pide tarde (iframes diferidos).
        hoja.wait_for_timeout(espera)
        carga = hoja.evaluate('performance.getEntriesByType("navigation")[0].loadEventEnd')
        lcp = hoja.evaluate('window.__lcp')
        return {'estado': respuesta.status, 'load_ms': round(carga, 1),
                'lcp_ms': round(lcp, 1) if lcp is not None else None,
                'peticiones_google': len(google), 'urls_google': google, 'bloqueadas_no_get': bloqueadas}
    finally:
        contexto.close()


def resumir(valores):
    validos = [v for v in valores if v is not None]
    if not validos:
        return {'mediana': None, 'maximo': None}
    return {'mediana': round(statistics.median(validos), 1), 'maximo': round(max(validos), 1)}


def main():
    argumentos = argparse.ArgumentParser(description=__doc__.splitlines()[0])
    argumentos.add_argument('base', help='URL base del área pública, terminada en /')
    argumentos.add_argument('salida', help='Archivo JSON de resultado, fuera del proyecto')
    argumentos.add_argument('--espera', type=int, default=1500, help='Milisegundos de margen tras load (1500)')
    argumentos.add_argument('--chrome', default=CHROME, help='Ruta del ejecutable de Chrome')
    opciones = argumentos.parse_args()

    base = opciones.base if opciones.base.endswith('/') else opciones.base + '/'
    salida = Path(opciones.salida).resolve()
    if salida.is_relative_to(RAIZ):
        sys.exit('El resultado debe guardarse fuera del proyecto: ' + str(RAIZ))
    salida.parent.mkdir(parents=True, exist_ok=True)
    # Chrome puede dejar debug.log en la carpeta de trabajo; se usa la carpeta del resultado.
    os.chdir(salida.parent)

    resultado = {'fecha': datetime.now().isoformat(timespec='seconds'), 'base': base,
                 'sistema': platform.platform(), 'python': platform.python_version(),
                 'cargas_por_escenario': CARGAS, 'espera_tras_load_ms': opciones.espera, 'escenarios': []}
    with sync_playwright() as pw:
        navegador = pw.chromium.launch(executable_path=opciones.chrome, headless=True)
        try:
            resultado['chrome'] = navegador.version
            for pagina in PAGINAS:
                for nombre, ventana in ANCHOS.items():
                    medir_carga(navegador, base, pagina, ventana, opciones.espera)  # precalentamiento, se descarta
                    cargas = [medir_carga(navegador, base, pagina, ventana, opciones.espera) for _ in range(CARGAS)]
                    escenario = {'pagina': pagina, 'ancho': nombre, 'cargas': cargas,
                                 'load_ms': resumir([c['load_ms'] for c in cargas]),
                                 'lcp_ms': resumir([c['lcp_ms'] for c in cargas]),
                                 'peticiones_google': [c['peticiones_google'] for c in cargas]}
                    resultado['escenarios'].append(escenario)
                    print(f"{pagina:<20} {nombre:>4}  load: {[c['load_ms'] for c in cargas]}  "
                          f"mediana {escenario['load_ms']['mediana']}  máx {escenario['load_ms']['maximo']}  "
                          f"LCP mediana {escenario['lcp_ms']['mediana']}  Google: {escenario['peticiones_google']}")
        finally:
            navegador.close()
    salida.write_text(json.dumps(resultado, ensure_ascii=False, indent=2), encoding='utf-8')
    print('Resultado guardado en', salida)


if __name__ == '__main__':
    main()
