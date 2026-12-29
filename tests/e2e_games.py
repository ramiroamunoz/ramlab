"""Recorrido en navegador real de cada juego del primer catálogo (solo desarrollo).
Crea el experimento desde el formulario, abre la sesión, juega con teléfonos simulados y revisa resultados."""
import os, re, sys, time, random
from playwright.sync_api import sync_playwright

BASE = os.environ.get('RAMLAB_URL', 'http://127.0.0.1:8080')
SHOTS = '/tmp/shots/games'
os.makedirs(SHOTS, exist_ok=True)
GAMES = {
    'risk_choice': ({}, 3),
    'prisoners_dilemma': ({'game_show_history': True}, 4),
    'trust': ({}, 4),
    'public_goods': ({'game_group_size': '3', 'game_punishment': True}, 6),
    'beauty_contest': ({}, 5),
    'coordination_min_effort': ({'game_group_size': '3', 'game_feedback': 'all'}, 6),
    'volunteers_dilemma': ({'game_group_size': '3'}, 6),
    'centipede': ({}, 4),
    'auction_first_price': ({'game_group_size': '3'}, 4),
    'auction_second_price': ({'game_group_size': '3', 'game_feedback': 'bids'}, 4),
    'auction_english': ({'game_group_size': '3', 'game_step': '10', 'game_tick_seconds': '0.7'}, 4),
    'auction_dutch': ({'game_group_size': '3', 'game_step': '10', 'game_tick_seconds': '0.7'}, 4),
    'double_auction': ({'game_market_size': '0', 'game_period_seconds': '35', 'game_bot_delay': '3'}, 5),
    'price_competition': ({'game_group_size': '3'}, 5),
    'market_entry': ({'game_capacity_mode': 'random'}, 6),
    'price_sensitivity': ({}, 3),
    'willingness_to_pay': ({}, 3),
    'brand_preference': ({'game_design': 'within'}, 3),
    'anchoring_effect': ({}, 3),
    'framing_effect': ({}, 4),
    'information_cascades': ({'game_group_size': '4'}, 4),
    'social_conformity': ({'game_trials': '6', 'game_critical': '3', 'game_condition': 'group'}, 3),
    'social_influence_estimates': ({'game_info': 'full'}, 4),
    'gift_exchange': ({}, 4),
    'group_identity': ({'game_pairs': '3'}, 5),
    'reputation_image_scoring': ({'game_info': 'score'}, 4),
    'collective_risk': ({'game_group_size': '4'}, 4),
    'hawk_dove': ({}, 4),
    'travelers_dilemma': ({}, 4),
    'third_party_punishment': ({}, 3),
    'antisocial_punishment': ({'game_group_size': '3'}, 6),
    'common_pool_resource': ({'game_group_size': '4'}, 4),
    'shared_resources': ({'game_group_size': '3'}, 3),
    'bilateral_bargaining': ({}, 4),
    'sequential_bargaining': ({'game_stages': '3'}, 4),
    'multilateral_bargaining': ({'game_group_size': '3', 'game_max_stages': '3'}, 3),
    'cournot_competition': ({'game_group_size': '3'}, 3),
    'stackelberg_leadership': ({}, 4),
    'monopolistic_competition': ({}, 3),
    'lemons_market': ({'game_sellers': '2', 'game_buyers': '3'}, 5),
    'asymmetric_information_market': ({'game_sellers': '2', 'game_buyers': '2'}, 4),
    'signaling_game': ({}, 4),
    'moral_hazard': ({}, 4),
    'product_differentiation': ({}, 4),
    'price_formation': ({}, 3),
    'allais_paradox': ({}, 2),
    'loss_aversion': ({'game_pay': True}, 2),
    'ellsberg_paradox': ({'game_pay': True}, 2),
    'temporal_discounting': ({}, 2),
    'intertemporal_preference': ({}, 2),
    'endowment_effect': ({'game_bdm': True}, 3),
    'decoy_effect': ({}, 2),
    'confirmation_bias': ({}, 2),
    'sunk_cost': ({}, 2),
    'default_effect': ({}, 3),
    'cooperation_uncertainty': ({'game_horizon': 'known'}, 4),
    'leading_by_example': ({'game_group_size': '3'}, 3),
    'intergroup_cooperation': ({'game_team_size': '2', 'game_k': '4'}, 4),
    'product_choice_compromise': ({}, 2),
    'value_perception': ({}, 2),
    'discount_framing': ({}, 2),
    'psychological_pricing': ({}, 2),
    'bundling': ({}, 3),
    'portfolio_choice': ({}, 2),
    'mental_accounting': ({}, 2),
    'labor_incentives': ({'game_duration': '30', 'engine_decision_seconds': '60'}, 2),
    'effort_tournament': ({'game_duration': '30', 'engine_decision_seconds': '60'}, 2),
    'pay_enough': ({'game_duration': '30', 'engine_decision_seconds': '60'}, 3),
    'newsvendor': ({}, 2),
    'rent_seeking_contest': ({'game_group_size': '2'}, 2),
    'participation_game': ({'game_team_a': '2', 'game_team_b': '2'}, 4),
    'climate_negotiation': ({'game_group_size': '4'}, 4),
    'group_polarization': ({'game_group_size': '3', 'game_discuss_seconds': '60'}, 3),
    'salary_negotiation': ({'game_minutes': '2'}, 2),
    'team_negotiation': ({'game_team_size': '2'}, 4),
    'rumor_chain': ({'game_group_size': '3', 'game_read_seconds': '15'}, 3),
    'primacy_recency': ({}, 2),
    'blame_shifting': ({}, 4),
    'overconfidence': ({}, 2),
    'choice_overload': ({}, 2),
    'scarcity': ({}, 2),
    'stated_revealed': ({}, 2),
    'cultural_market': ({'game_world_size': '3'}, 3),
}
TIMEOUT = {'double_auction': 150, 'auction_english': 90, 'auction_dutch': 90, 'social_conformity': 90}
only = sys.argv[1:] or list(GAMES)
errors = []
random.seed(7)

def act(pg):
    """Toma una decisión en la pantalla del participante, si hay alguna. Devuelve True si actuó."""
    # Juegos de la Fase 7.10 (mercado cultural)
    if pg.locator('[data-support]').count():
        o = pg.locator('[data-support]')
        if random.random() < 0.5: pg.locator('[data-open]').first.click()
        for i in random.sample(range(o.count()), random.randint(1, 3)): o.nth(i).click()
        pg.click('[data-send]'); return True
    # Juegos de la Fase 7.9 (sobrecarga de opciones y escasez)
    if pg.locator('[data-pick]').count():
        o = pg.locator('[data-pick]'); o.nth(random.randint(0, o.count() - 1)).click(); return True
    if pg.locator('[data-next]').count():
        pg.click('[data-next]'); return True
    if pg.locator('input[data-lk]').count():
        for name in set(pg.eval_on_selector_all('input[data-lk]', 'els => els.map(e => e.name)')):
            pg.locator(f'input[name="{name}"]').nth(random.randint(0, 6)).check()
        if pg.locator('input[data-take]').count(): pg.locator('input[data-take]').nth(random.randint(0, 1)).check()
        if pg.locator('input[data-price]').count(): pg.fill('input[data-price]', str(random.randint(1, 10)))
        pg.click('[data-send]'); return True
    # Juegos de la Fase 7.8 (delegación y exceso de confianza)
    if pg.locator('[data-choice]').count():
        o = pg.locator('[data-choice]'); o.nth(random.randint(0, o.count() - 1)).click(); return True
    if pg.locator('input[data-pun]').count():
        for s_ in ['a_unfair', 'b_unfair']:
            pg.fill(f'input[data-s="{s_}"][data-t="{random.choice("AB")}"]', str(random.randint(0, 7)))
        pg.click('[data-send]'); return True
    if pg.locator('input[data-lo]').count():
        for i in range(pg.locator('input[data-lo]').count()):
            pg.fill(f'input[data-lo="{i}"]', str(random.randint(1, 500))); pg.fill(f'input[data-hi="{i}"]', str(random.randint(600, 400000)))
        pg.click('[data-send]'); return True
    if pg.locator('input[data-quiz]').count():
        for i in range(10):
            pg.locator(f'input[name="q{i}"]').nth(random.randint(0, 3)).check()
        pg.click('[data-send]'); return True
    if pg.locator('input[data-own]').count():
        pg.fill('input[data-own]', str(random.randint(3, 10))); pg.fill('input[data-others]', str(random.randint(30, 80) / 10)); pg.click('[data-send]'); return True
    # Juegos de la Fase 7.3 (sesgos cognitivos)
    if pg.locator('[data-it]').count():
        for it in pg.locator('[data-it]').evaluate_all('els => [...new Set(els.map(e => e.dataset.it))]'):
            pg.locator(f'[data-it="{it}"]').nth(random.randint(0, 1)).click()
        pg.click('[data-send]'); return True
    if pg.locator('button[data-l][data-i]').count():
        for l in pg.locator('button[data-l]').evaluate_all('els => [...new Set(els.map(e => e.dataset.l))]'):
            sw = random.randint(0, 11)
            for i in range(11):
                pg.click(f'button[data-l="{l}"][data-i="{i}"][data-v="{"L" if i >= sw else "E"}"]')
        pg.click('[data-send]'); return True
    if pg.locator('button[data-i][data-v="O"]').count():
        n = pg.locator('button[data-i][data-v="O"]').count(); sw = random.randint(0, n)
        for i in range(n):
            pg.click(f'button[data-i="{i}"][data-v="{"M" if i >= sw else "O"}"]')
        pg.click('[data-send]'); return True
    if pg.locator('[data-set]').count():
        for st in pg.locator('[data-set]').evaluate_all('els => [...new Set(els.map(e => e.dataset.set))]'):
            o = pg.locator(f'[data-set="{st}"]'); o.nth(random.randint(0, o.count() - 1)).click()
        pg.click('[data-send]'); return True
    if pg.locator('[data-card]').count():
        for c in random.sample(['E', 'K', '4', '7'], random.randint(1, 2)):
            pg.click(f'[data-card="{c}"]')
        pg.click('[data-send]'); return True
    if pg.locator('[data-announce]').count():
        if pg.locator('[data-test]').count() and random.random() < 0.7:
            for i in range(3):
                pg.fill(f'[data-n="{i}"]', str(random.randint(1, 30)))
            pg.click('[data-test]'); return True
        pg.locator('[data-rulebox] summary').click() if not pg.locator('[data-rulebox][open]').count() else None
        pg.locator('input[name="rule"]').nth(random.randint(0, 5)).check()
        pg.click('[data-announce]'); return True
    if pg.locator('[data-chat]:not([hidden]) [data-chat-input]').count() and random.random() < 0.5:
        pg.fill('[data-chat-input]', random.choice(['Yo arriesgaría', 'Mejor ir a lo seguro', 'Depende del caso', 'Propongo un punto medio']))
        pg.click('[data-chat-form] button'); pg.wait_for_timeout(900)
    if pg.locator('[data-accept]').count() and random.random() < 0.4:
        pg.click('[data-accept]'); return True
    if pg.locator('input[data-offer]').count():
        pg.fill('input[data-offer]', str(random.randrange(5000, 7001, 50))); pg.click('[data-send]'); return True
    if pg.locator('[data-clock]').count() and pg.locator('[data-offer]').count() == 0 and pg.locator('[data-accept]').count() == 0 and pg.locator('text=primera oferta formal debe hacerla').count():
        return False
    if pg.locator('textarea[data-write]').count():
        pg.fill('textarea[data-write]', random.choice(['Hubo un accidente con un camión en el mercado y nadie salió herido.', 'La biblioteca cierra unas semanas por arreglos y prestan libros en otra aula.']))
        pg.click('[data-send]'); return True
    if pg.locator('input[data-zero]').count():
        for _ in range(random.randint(1, 3)):
            if not pg.locator('input[data-zero]').count(): return True
            pg.fill('input[data-zero]', str(random.randint(65, 85))); pg.click('[data-next]')
        if pg.locator('[data-send]').count(): pg.click('[data-send]')
        return True
    for sel in ['input[data-qty]', 'input[data-bid]']:
        if pg.locator(sel).count():
            hi = int(pg.locator(sel).get_attribute('max') or 100)
            pg.fill(sel, str(random.randint(0, hi))); pg.click('[data-send]'); return True
    if pg.locator('input[data-num]').count() or pg.locator('input[data-range]').count():
        for i in range(pg.locator('input[data-num]').count()):
            el = pg.locator('input[data-num]').nth(i); hi = int(el.get_attribute('max') or 400)
            el.fill(str(random.randint(min(5, hi), min(400, hi))))
        if pg.locator('input[data-range]').count():
            pg.eval_on_selector_all('input[data-range]', "els => els.forEach(e => { e.value = 5 * Math.floor(Math.random() * 21); e.dispatchEvent(new Event('input')); })")
        for k in pg.locator('[data-k]').evaluate_all('els => [...new Set(els.map(e => e.dataset.k))]'):
            o = pg.locator(f'[data-k="{k}"]'); o.nth(random.randint(0, o.count() - 1)).click()
        pg.click('[data-send]'); return True
    if pg.locator('[data-k][data-val]').count() or pg.locator('input[name="donor"]').count():
        for k in pg.locator('[data-k]').evaluate_all('els => [...new Set(els.map(e => e.dataset.k))]'):
            o = pg.locator(f'[data-k="{k}"]'); o.nth(random.randint(0, o.count() - 1)).click()
        if pg.locator('input[name="donor"]').count() and random.random() < 0.5:
            pg.locator('input[name="donor"]').nth(random.randint(0, 1)).check()
        if pg.locator('input[name="donor"]').count() and not pg.locator('input[name="donor"]:checked').count():
            pg.locator('input[name="donor"]').first.check()
        pg.click('[data-send]'); return True
    if pg.locator('[data-buy]').count():
        pg.locator('[data-buy]').nth(random.randint(0, pg.locator('[data-buy]').count() - 1)).click(); return True
    for sel in ['[data-j]', '[data-ef]']:
        if pg.locator(sel).count():
            pg.locator(sel).nth(random.randint(0, 1)).click(); return True
    if pg.locator('[data-u]').count():
        pg.locator('[data-u]').nth(random.randint(0, 1)).click(); return True
    if pg.locator('[data-g]').count():
        pg.locator('[data-g]:not([disabled])').nth(random.randint(0, pg.locator('[data-g]:not([disabled])').count() - 1)).click(); return True
    if pg.locator('[data-est]').count():
        pg.fill('[data-est]', str(random.randint(1500, 6000))); pg.click('[data-send]'); return True
    if pg.locator('[data-d]').count():
        pg.locator('[data-d]').nth(random.randint(0, 9)).click(); pg.click('[data-send]'); return True
    if pg.locator('button[data-e="0.5"]').count():
        pg.locator('button[data-e]').nth(random.randint(0, 9)).click(); return True
    if pg.locator('[data-p]').count():
        pairs = pg.locator('[data-p]').evaluate_all('els => [...new Set(els.map(e => e.dataset.p))]')
        for i in pairs: pg.locator(f'[data-p="{i}"]').nth(random.randint(0, 1)).click()
        pg.click('[data-send]'); return True
    if pg.locator('input[type=range][data-t]').count():
        pg.eval_on_selector_all('input[type=range][data-t]', "els => els.forEach(e => { e.value = Math.floor(Math.random() * (+e.max + 1)); e.dispatchEvent(new Event('input')); })")
        pg.click('[data-send]'); return True
    if pg.locator('[data-c]').count() and not pg.locator('[data-r]').count():
        pg.locator('[data-c]').nth(random.randint(0, 2)).click(); return True
    if pg.locator('[data-cda]').count():
        help_ = pg.inner_text('[data-help]')
        m = re.search(r'(vale|cuesta) ([\d.]+)', help_)
        if pg.locator('[data-accept]:not([disabled])').count() and random.random() < 0.5:
            pg.click('[data-accept]'); return True
        if m and random.random() < 0.4:
            unit = int(m.group(2).replace('.', ''))
            buyer = m.group(1) == 'vale'
            price = unit - random.randint(5, 30) if buyer else unit + random.randint(5, 30)
            pg.fill('[data-price]', str(max(1, price))); pg.click('[data-quote]'); return True
        return False
    if pg.locator('[data-act]').count():
        if pg.locator('[data-act]:not([disabled])').count() and random.random() < 0.15:
            pg.click('[data-act]'); return True
        return False
    if pg.locator('[data-q]').count():
        for i, k in enumerate(['too_cheap', 'cheap', 'expensive', 'too_expensive']):
            pg.fill(f'[data-q="{k}"]', str(40 + 60 * i + random.randint(0, 20)))
        pg.click('[data-send]'); return True
    if pg.locator('[data-c]').count():
        rows = pg.locator('[data-r]').evaluate_all('els => [...new Set(els.map(e => e.dataset.r))]')
        for r in rows:
            opts = pg.locator(f'[data-r="{r}"]'); opts.nth(random.randint(0, opts.count() - 1)).click()
        pg.locator('[data-c]').nth(random.randint(0, pg.locator('[data-c]').count() - 1)).click()
        pg.click('[data-send]'); return True
    if pg.locator('[data-s]').count() or pg.locator('button[data-r]').count():
        if pg.locator('button[data-r]').count(): pg.locator('button[data-r]').nth(random.randint(0, 1)).click()
        for k in ['quality', 'buy']:
            if pg.locator(f'[data-s="{k}"]').count(): pg.locator(f'[data-s="{k}"]').nth(random.randint(0, 6)).click()
        pg.click('[data-send]'); return True
    if pg.locator('input[data-e]').count():
        n = pg.locator('input[data-e]').count()
        for i in range(n):
            pg.locator(f'[data-a="{i}"]').nth(random.randint(0, 1)).click()
            pg.fill(f'[data-e="{i}"]', str(random.randint(10, 9000)))
        pg.click('[data-send]'); return True
    if pg.locator('[data-row]').count():
        for k in range(1, 11):
            pg.click(f'[data-row="{k}"][data-v="{"A" if k <= 4 else "B"}"]')
        pg.click('[data-send]'); return True
    if pg.locator('[data-e]').count():
        pg.click(f'[data-e="{random.randint(3, 7)}"]'); pg.click('[data-send]'); return True
    if pg.locator('[data-k]').count():
        pg.locator('[data-k]').nth(random.randint(0, pg.locator('[data-k]').count() - 1)).click(); return True
    for sel in ['[data-t]', '[data-a]', '[data-y]']:
        if pg.locator(sel).count():
            pg.locator(sel).nth(random.randint(0, 1)).click(); return True
    if pg.locator('[data-sum]').count():
        pg.click('[data-send]'); return True  # propuesta legislativa: el reparto inicial ya suma el presupuesto
    if pg.locator('[data-l]').count():
        pg.locator('[data-l]').first.fill('1')
    if pg.locator('[data-send]:not([disabled])').count():
        pg.click('[data-send]'); return True
    return False

with sync_playwright() as p:
    br = p.chromium.launch(executable_path='/usr/bin/google-chrome', args=['--no-sandbox'])
    t = br.new_context(viewport={'width': 1366, 'height': 900}); tp = t.new_page()
    tp.on('dialog', lambda d: d.accept()); tp.on('pageerror', lambda e: errors.append(f'docente: {e}'))
    tp.goto(BASE + '/login'); tp.fill('#email', 'docente@example.com'); tp.fill('#password', 'CambiarEstaClave'); tp.click('button[type=submit]')
    tp.wait_for_load_state()
    for key in only:
        fields, n = GAMES[key]
        tp.goto(f'{BASE}/lab/experimentos/nuevo/{key}')
        if tp.locator('#engine_rounds').count() and tp.locator('#engine_rounds').is_visible(): tp.fill('#engine_rounds', '2')
        if tp.locator('#engine_results_seconds').is_visible(): tp.fill('#engine_results_seconds', '3')
        for fid, val in fields.items():
            if val is True: tp.check('#' + fid)
            elif tp.locator(f'select#{fid}').count(): tp.select_option('#' + fid, val)
            else: tp.fill('#' + fid, val)
        tp.screenshot(path=f'{SHOTS}/{key}_0_form.png', full_page=True)
        with tp.expect_navigation():
            tp.click('button:has-text("Guardar experimento")')
        if not re.search(r'/lab/experimentos/\d+$', tp.url):
            errors.append(f'{key}: no se guardó el experimento ({tp.url}): ' + ' | '.join(tp.locator('.flash, .err').all_inner_texts()))
            continue
        exp = tp.url
        tp.click('button:has-text("Abrir sesión nueva")'); tp.wait_for_url(re.compile(r'/lab/sesiones/\d+$'))
        code = tp.inner_text('.codebox .code').strip()
        phones = []
        for i in range(n):
            c = br.new_context(viewport={'width': 390, 'height': 844}, is_mobile=True); pg = c.new_page()
            pg.on('pageerror', lambda e, k=key: errors.append(f'{k} participante: {e}'))
            pg.set_default_timeout(4000)
            pg.goto(BASE + '/jugar'); pg.fill('#code', code); pg.click('button[type=submit]'); pg.wait_for_url(re.compile(r'/sala'), timeout=15000)
            if i == 0: pg.screenshot(path=f'{SHOTS}/{key}_1_instrucciones.png', full_page=True)
            pg.check('input[name=accept]'); pg.click('button[type=submit]'); pg.wait_for_selector('text=Está en la sala', timeout=15000)
            phones.append(pg)
        time.sleep(3.2)
        tp.click('button:has-text("Iniciar partida")'); tp.wait_for_selector('.flash')
        shot_d = shot_r = False
        done = set(); end = time.time() + TIMEOUT.get(key, 70)
        while time.time() < end and len(done) < n:
            for i, pg in enumerate(phones):
                if i in done: continue
                if pg.locator('text=Partida terminada').count():
                    done.add(i)
                    if len(done) == 1: pg.screenshot(path=f'{SHOTS}/{key}_4_final.png', full_page=True)
                    continue
                if pg.locator('.outcome .verdict').count() and not shot_r:
                    pg.screenshot(path=f'{SHOTS}/{key}_3_resultado.png', full_page=True); shot_r = True
                has = pg.locator('[data-send], [data-a], [data-y], [data-t], [data-k], [data-e], [data-act], [data-cda], [data-q], [data-u], [data-g], [data-c], [data-p], [data-buy], [data-j], [data-ef], [data-announce], [data-card], [data-choice], [data-pick], [data-next]').count()
                if has and not shot_d:
                    pg.screenshot(path=f'{SHOTS}/{key}_2_decision.png', full_page=True); shot_d = True
                if has:
                    try:
                        act(pg)
                    except Exception:
                        pass  # la pantalla cambió mientras se actuaba (p. ej., cerró el período)
            time.sleep(0.3)
        tp.goto(exp + '/resultados'); time.sleep(3)
        tp.screenshot(path=f'{SHOTS}/{key}_5_resultados.png', full_page=True)
        charts = tp.locator('[data-charts] canvas').count()
        print(f'{key}: terminaron {len(done)}/{n} · gráficos {charts}')
        if len(done) < n: errors.append(f'{key}: no terminaron todos ({len(done)}/{n})')
        for pg in phones: pg.context.close()
    br.close()
print('ERRORES:', len(errors))
for e in errors: print(' ', e)
sys.exit(1 if errors else 0)
