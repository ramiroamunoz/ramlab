"""Prueba de carga del motor por eventos (compuerta de la Fase 3): 50 participantes en una
doble subasta continua, con polling cada 2 s y órdenes frecuentes. Solo desarrollo.
Uso: python3 tests/load_market.py [participantes]"""
import json, random, re, statistics, subprocess, sys, threading, time, uuid
import requests

BASE = 'http://127.0.0.1:8080'
N = int(sys.argv[1]) if len(sys.argv) > 1 else 50
code, sid = subprocess.check_output(['php', 'tests/load_setup.php', 'crear'], text=True).split()
lat, codes, lock = [], {}, threading.Lock()
sent = {'ok': 0, 'rechazada': 0, 'error': 0}

def tok(html):
    m = re.search(r'name="_csrf" value="([^"]+)"', html) or re.search(r'name="csrf-token" content="([^"]+)"', html)
    return m.group(1)

def join():
    s = requests.Session()
    r = s.get(BASE + '/jugar'); r = s.post(BASE + '/jugar', data={'_csrf': tok(r.text), 'code': code})
    r = s.get(BASE + '/sala'); s.post(BASE + '/sala/confirmar', data={'_csrf': tok(r.text), 'accept': '1'})
    r = s.get(BASE + '/sala'); s.headers['X-CSRF-Token'] = tok(r.text)
    return s

clients = [join() for _ in range(N)]
print(f'{N} participantes en la sala; iniciando partida…')
subprocess.check_call(['php', 'tests/load_setup.php', 'iniciar', sid])
t_end = time.time() + 110

def run(s, i):
    rnd = random.Random(i); v = ''; view = None; phase = ''
    while time.time() < t_end:
        t = time.time()
        r = s.get(BASE + '/api/play/state', params={'v': v}, headers={'Accept': 'application/json'})
        dt = (time.time() - t) * 1000
        with lock:
            lat.append(dt); codes[r.status_code] = codes.get(r.status_code, 0) + 1
        if r.status_code == 200:
            d = r.json(); v = d.get('v', ''); phase = d.get('phase'); view = d.get('view')
            if phase == 'finished':
                return
        if phase == 'decide' and view and rnd.random() < 0.45:
            unit = view['units'][view['traded']]
            buyer = view['role'] == 'buyer'
            other = view['ask'] if buyer else view['bid']
            if other and not other['mine'] and (other['price'] <= unit if buyer else other['price'] >= unit) and rnd.random() < 0.5:
                payload = {'op': 'accept'}
            else:
                payload = {'op': 'bid' if buyer else 'ask', 'price': max(1, unit - rnd.randint(0, 40)) if buyer else unit + rnd.randint(0, 40)}
            body = {'action': view['pending'][0], 'payload': payload, 'idempotency_key': str(uuid.uuid4()), 'rt_ms': 1500}
            t = time.time()
            rr = s.post(BASE + '/api/play/decision', data=json.dumps(body), headers={'Content-Type': 'application/json', 'Accept': 'application/json'})
            with lock:
                lat.append((time.time() - t) * 1000)
                sent['ok' if rr.status_code == 200 else 'rechazada' if rr.status_code == 422 else 'error'] += 1
            v = ''
        time.sleep(2)

threads = [threading.Thread(target=run, args=(c, i)) for i, c in enumerate(clients)]
t0 = time.time()
for th in threads: th.start()
for th in threads: th.join()
lat.sort()
p = lambda q: lat[min(len(lat) - 1, int(q * len(lat)))]
print(f'Duración: {time.time() - t0:.0f} s · solicitudes: {len(lat)} · por segundo: {len(lat) / (time.time() - t0):.1f}')
print(f'Latencia ms: mediana {statistics.median(lat):.0f} · p95 {p(0.95):.0f} · p99 {p(0.99):.0f} · máx {lat[-1]:.0f}')
print('Códigos HTTP:', dict(sorted(codes.items())))
print('Órdenes:', sent, '(rechazadas = no mejoran la oferta vigente o el mercado ya cerró; es esperable)')
print('SESION', sid)
