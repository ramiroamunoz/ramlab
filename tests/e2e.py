"""Prueba de extremo a extremo con navegador real (solo desarrollo).
Docente crea un Ultimátum, abre sesión, 5 teléfonos participan 2 rondas, se revisan resultados y CSV."""
import re, sys, time, os
from playwright.sync_api import sync_playwright

BASE = os.environ.get('RAMLAB_URL', 'http://127.0.0.1:8080')
SHOTS = '/tmp/shots'
os.makedirs(SHOTS, exist_ok=True)
errors = []

def watch(page, who):
    page.on('console', lambda m: errors.append(f'{who} console {m.type}: {m.text}') if m.type == 'error' else None)
    page.on('pageerror', lambda e: errors.append(f'{who} pageerror: {e}'))

with sync_playwright() as p:
    browser = p.chromium.launch(executable_path='/usr/bin/google-chrome', args=['--no-sandbox'])
    t = browser.new_context(viewport={'width': 1366, 'height': 900})
    tp = t.new_page(); watch(tp, 'docente')
    tp.on('dialog', lambda d: d.accept())
    tp.goto(BASE + '/'); tp.screenshot(path=f'{SHOTS}/01_portada.png', full_page=True)
    tp.goto(BASE + '/login')
    tp.fill('#email', 'docente@example.com'); tp.fill('#password', 'CambiarEstaClave')
    tp.click('button[type=submit]'); tp.wait_for_url(re.compile(r'/lab$'))
    tp.screenshot(path=f'{SHOTS}/02_panel.png', full_page=True)
    tp.goto(BASE + '/lab/biblioteca'); tp.screenshot(path=f'{SHOTS}/03_biblioteca.png', full_page=True)
    tp.goto(BASE + '/lab/biblioteca/ultimatum'); tp.screenshot(path=f'{SHOTS}/04_ficha.png', full_page=True)
    tp.goto(BASE + '/lab/experimentos/nuevo/ultimatum')
    tp.fill('#title', 'Ultimátum · prueba de aula')
    tp.fill('#engine_rounds', '2')
    tp.fill('#engine_decision_seconds', '45')
    tp.fill('#engine_results_seconds', '3')
    tp.fill('#game_unit', 'Bs')
    tp.screenshot(path=f'{SHOTS}/05_formulario.png', full_page=True)
    tp.click('button:has-text("Guardar experimento")')
    tp.wait_for_url(re.compile(r'/lab/experimentos/\d+$'))
    exp_url = tp.url
    tp.fill('#label', 'Grupo JC · prueba')
    tp.click('button:has-text("Abrir sesión nueva")')
    tp.wait_for_url(re.compile(r'/lab/sesiones/\d+$'))
    code = tp.inner_text('.codebox .code').strip()
    print('código de sesión', code)

    phones = []
    for i in range(5):
        c = browser.new_context(viewport={'width': 390, 'height': 844}, is_mobile=True, has_touch=True)
        pg = c.new_page(); watch(pg, f'p{i}')
        pg.goto(BASE + '/jugar')
        if i == 0: pg.screenshot(path=f'{SHOTS}/06_ingreso_movil.png', full_page=True)
        pg.fill('#code', code.lower()); pg.click('button[type=submit]')
        pg.wait_for_url(re.compile(r'/sala$'))
        if i == 0: pg.screenshot(path=f'{SHOTS}/07_instrucciones.png', full_page=True)
        pg.check('input[name=accept]'); pg.click('button[type=submit]')
        pg.wait_for_selector('text=Está en la sala')
        phones.append(pg)
    time.sleep(3.5)
    tp.screenshot(path=f'{SHOTS}/08_monitor_sala.png', full_page=True)
    tp.click('button:has-text("Iniciar partida")')
    tp.wait_for_selector('.flash.ok')

    decided = {'offer': 0, 'respond': 0}
    shot_offer = shot_resp = shot_res = False
    deadline = time.time() + 90
    finished = set()
    while time.time() < deadline and len(finished) < 5:
        for i, pg in enumerate(phones):
            if i in finished: continue
            if pg.locator('text=Partida terminada').count():
                finished.add(i)
                if i == 0 or len(finished) == 1: pg.screenshot(path=f'{SHOTS}/12_final.png', full_page=True)
                continue
            if pg.locator('button:has-text("Confirmar oferta")').count():
                if not shot_offer: pg.screenshot(path=f'{SHOTS}/09_oferta.png', full_page=True); shot_offer = True
                for _ in range(i % 3): pg.click('[data-dec]')
                pg.click('button:has-text("Confirmar oferta")'); decided['offer'] += 1
            elif pg.locator('button:has-text("Aceptar")').count():
                if not shot_resp: pg.screenshot(path=f'{SHOTS}/10_respuesta.png', full_page=True); shot_resp = True
                pg.click('button:has-text("Aceptar")' if i % 2 == 0 else 'button:has-text("Rechazar")'); decided['respond'] += 1
            elif pg.locator('.outcome .verdict').count() and not shot_res:
                pg.screenshot(path=f'{SHOTS}/11_resultado.png', full_page=True); shot_res = True
        time.sleep(0.6)
    print('decisiones humanas', decided, 'terminaron', len(finished))
    tp.reload(); time.sleep(3.5)
    tp.screenshot(path=f'{SHOTS}/13_monitor_fin.png', full_page=True)
    tp.goto(exp_url + '/resultados'); time.sleep(2.5)
    tp.screenshot(path=f'{SHOTS}/14_resultados.png', full_page=True)
    with tp.expect_download() as dl:
        tp.click('a:has-text("Exportar CSV")')
    path = dl.value.path()
    csv = open(path, encoding='utf-8-sig').read().splitlines()
    print('CSV filas', len(csv) - 1, 'columnas', csv[0])
    tp.goto(BASE + '/admin/usuarios'); tp.screenshot(path=f'{SHOTS}/15_usuarios.png', full_page=True)
    tp.goto(BASE + '/admin/juegos'); tp.screenshot(path=f'{SHOTS}/16_catalogo.png', full_page=True)
    tp.goto(BASE + '/admin/auditoria'); tp.screenshot(path=f'{SHOTS}/17_auditoria.png', full_page=True)
    tp.goto(exp_url); tp.screenshot(path=f'{SHOTS}/18_experimento.png', full_page=True)
    browser.close()

print('ERRORES:', len(errors))
for e in errors: print(' ', e)
sys.exit(1 if errors or len(finished) < 5 else 0)
