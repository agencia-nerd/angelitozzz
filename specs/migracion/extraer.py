"""
Lee un backup .wpress de la web anterior (hackeada) SOLO COMO TEXTO: no extrae ni ejecuta nada.
Los resultados llevan datos personales: se guardan fuera del repo.

Uso (siempre con -I):
  python -X utf8 -I extraer.py clientas <backup.wpress> <clientas.json>
  python -X utf8 -I extraer.py excel    <backup.wpress> <historial.xlsx>

clientas: cuentas con una compra o un curso, sus compras de cursos y sus lecciones completadas. Lo lee importar.php.
excel:    todos los pedidos pagados y un resumen por año.
"""
import json
import re
import sys
import zipfile
from collections import Counter, defaultdict
from xml.sax.saxutils import escape

BS, NL, NULO = chr(92), chr(10), bytes([0])
PAGADOS = ('wc-completed', 'wc-processing')
ANONIMO = 'deleted@site.invalid'


def leer_base(ruta):
    with open(ruta, 'rb') as f:
        while True:
            cab = f.read(4377)
            if len(cab) < 4377 or not cab.strip(NULO):
                sys.exit('El backup no trae database.sql')
            nombre = cab[:255].split(NULO)[0].decode('utf8', 'replace')
            largo = int(cab[255:269].split(NULO)[0] or 0)
            if nombre == 'database.sql':
                return f.read(largo).decode('utf8', 'replace')
            f.seek(largo, 1)


class Base:
    def __init__(self, sql):
        self.sql = sql
        tablas = re.findall('CREATE TABLE (?:IF NOT EXISTS )?`([^`]+)`', sql)
        self.pre = next(t for t in tablas if t.endswith('_usermeta'))[:-8]

    def columnas(self, t):
        fin = re.search('CREATE TABLE (?:IF NOT EXISTS )?`' + re.escape(t) + '`', self.sql).end()
        cols = []
        for linea in self.sql[fin:fin + 20000].split(NL)[1:]:
            if not linea.strip().startswith('`'):
                break
            cols.append(linea.split('`')[1])
        return cols

    def tabla(self, nombre):
        t, db = self.pre + nombre, self.sql
        cols = self.columnas(t)
        esc = {'n': NL, 'r': '', 't': ' ', '0': ''}
        for m in re.finditer('INSERT INTO `' + re.escape(t) + '`[^(]*VALUES *', db):
            p, fila, cur = m.end(), None, ''
            while True:
                c = db[p]
                if c == "'":
                    p, partes = p + 1, []
                    while True:
                        q = db.find("'", p)
                        e = db.find(BS, p, q)
                        if e >= 0:
                            partes += [db[p:e], esc.get(db[e + 1], db[e + 1])]
                            p = e + 2
                        else:
                            partes.append(db[p:q])
                            p = q + 1
                            break
                    cur += ''.join(partes)
                    continue
                if fila is None:
                    if c == '(':
                        fila, cur = [], ''
                    elif c == ';':
                        break
                elif c == ',':
                    fila.append(cur.strip())
                    cur = ''
                elif c == ')':
                    fila.append(cur.strip())
                    yield dict(zip(cols, fila))
                    fila, cur = None, ''
                else:
                    cur += c
                p += 1


def cargar(ruta):
    b = Base(leer_base(ruta))
    posts = {p['ID']: p for p in b.tabla('posts') if p['post_type'] in ('shop_order', 'tutor_enrolled')}
    meta = defaultdict(dict)
    for m in b.tabla('postmeta'):
        if m['post_id'] in posts:
            meta[m['post_id']][m['meta_key']] = m['meta_value']
    items = defaultdict(list)
    for i in b.tabla('woocommerce_order_items'):
        items[i['order_id']].append(i)
    return b, posts, meta, items


def num(v):
    try:
        return round(float(v or 0), 2)
    except ValueError:
        return 0.0


def clientas(ruta, salida):
    b, posts, meta, items = cargar(ruta)
    pagados = {i for i, p in posts.items() if p['post_type'] == 'shop_order' and p['post_status'] in PAGADOS}
    inscritas = [p for p in posts.values() if p['post_type'] == 'tutor_enrolled' and p['post_status'] == 'completed']
    con_compra = {meta[i].get('_customer_user') for i in pagados} | {p['post_author'] for p in inscritas}
    um = defaultdict(dict)
    for m in b.tabla('usermeta'):
        if m['user_id'] in con_compra:
            um[m['user_id']][m['meta_key']] = m['meta_value']
    res = []
    for u in b.tabla('users'):
        datos = um.get(u['ID'])
        if not datos or '"customer"' not in datos.get(b.pre + 'capabilities', ''):
            continue
        compras = []
        for p in inscritas:
            if p['post_author'] != u['ID']:
                continue
            pid = meta[p['ID']].get('_tutor_enrolled_by_order_id', '')
            m = meta.get(pid, {})
            if pid not in pagados or m.get('_customer_user') != u['ID']:
                continue  # Pedido anonimizado: ya no tiene dueña.
            compras.append({
                'pedido': int(pid), 'curso': int(p['post_parent']), 'inicio': p['post_date_gmt'],
                'pagado': int(m.get('_date_paid') or 0), 'total': num(m.get('_order_total')),
                'descuento': round(num(m.get('_cart_discount')) + num(m.get('_cart_discount_tax')), 2),
                'cupones': [i['order_item_name'] for i in items[pid] if i['order_item_type'] == 'coupon'],
                'metodo': m.get('_payment_method', ''), 'transaccion': m.get('_transaction_id', ''),
                'cliente_openpay': m.get('_openpay_customer_id', ''),
                'nombre': m.get('_billing_first_name', ''), 'apellido': m.get('_billing_last_name', ''),
                'telefono': m.get('_billing_phone', ''), 'dni': m.get('_billing_dni', ''),
            })
        res.append({
            'correo': u['user_email'], 'usuario': u['user_login'], 'registrada': u['user_registered'],
            'nombre': datos.get('first_name', ''), 'apellido': datos.get('last_name', ''), 'compras': compras,
            'lecciones': {k.rsplit('_', 1)[1]: int(v) for k, v in datos.items()
                          if k.startswith('_tutor_completed_lesson_id_') and v.isdigit()},
        })
    with open(salida, 'w', encoding='utf8') as f:
        json.dump(res, f, ensure_ascii=False, indent=1)
    print('clientas:', len(res), '| compras de cursos:', sum(len(c['compras']) for c in res))


def celda(ref, v, estilo=0):
    if isinstance(v, tuple):  # (fórmula, valor calculado)
        return f'<c r="{ref}" s="{estilo}"><f>{escape(v[0])}</f><v>{v[1]}</v></c>'
    if isinstance(v, (int, float)):
        return f'<c r="{ref}" s="{estilo}"><v>{v}</v></c>'
    texto = escape(re.sub('[^%s-%s%s]' % (chr(32), chr(0xFFFD), NL), '', str(v)))
    return f'<c r="{ref}" s="{estilo}" t="inlineStr"><is><t xml:space="preserve">{texto}</t></is></c>'


def hoja(filas, anchos, dinero, filtro):
    """dinero: columnas (desde 0) con formato de moneda. La primera fila es el encabezado."""
    x = ['<?xml version="1.0" encoding="UTF-8" standalone="yes"?><worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">',
         '<sheetViews><sheetView workbookViewId="0"><pane ySplit="1" topLeftCell="A2" activePane="bottomLeft" state="frozen"/></sheetView></sheetViews><cols>']
    x += [f'<col min="{i}" max="{i}" width="{a}" customWidth="1"/>' for i, a in enumerate(anchos, 1)]
    x.append('</cols><sheetData>')
    for n, fila in enumerate(filas, 1):
        negrita = n == 1 or fila[0] == 'Total'
        x.append(f'<row r="{n}">')
        for c, v in enumerate(fila):
            estilo = 1 if n == 1 else (3 if negrita else 2) if c in dinero else (4 if negrita else 0)
            x.append(celda(f'{chr(65 + c)}{n}', v, estilo))
        x.append('</row>')
    x.append('</sheetData>')
    if filtro:
        x.append(f'<autoFilter ref="A1:{chr(64 + len(anchos))}{len(filas)}"/>')
    return ''.join(x) + '</worksheet>'


def excel(ruta, salida):
    _, posts, meta, items = cargar(ruta)
    metodos = {'visanet': 'Visanet / Niubiz', 'paymecheckout': 'Pay-me', 'openpay_cards': 'Openpay', 'bacs': 'Transferencia',
               'paypal': 'PayPal', 'micuentawebstd': 'Mi Cuenta Web', '': 'Sin método (manual o gratis)'}
    estados = {'wc-completed': 'Completado', 'wc-processing': 'Procesando'}
    filas, anios = [['Pedido', 'Fecha', 'Estado', 'Productos', 'Cupones', 'Método de pago', 'Clienta', 'Correo', 'Total (USD)']], Counter()
    ventas = Counter()
    for i, p in sorted(posts.items(), key=lambda x: x[1]['post_date']):
        if p['post_type'] != 'shop_order' or p['post_status'] not in PAGADOS:
            continue
        m, correo = meta[i], meta[i].get('_billing_email', '')
        total, anonimo = num(m.get('_order_total')), correo.lower() == ANONIMO
        metodo = m.get('_payment_method', '')
        nombre = 'Sin datos' if anonimo else f"{m.get('_billing_first_name', '')} {m.get('_billing_last_name', '')}".strip()
        filas.append([int(i), p['post_date'][:16], estados[p['post_status']],
                      ', '.join(x['order_item_name'] for x in items[i] if x['order_item_type'] == 'line_item'),
                      ', '.join(x['order_item_name'] for x in items[i] if x['order_item_type'] == 'coupon'),
                      metodos.get(metodo, metodo), nombre, '' if anonimo else correo, total])
        anios[p['post_date'][:4]] += 1
        ventas[p['post_date'][:4]] += total
    fin = len(filas)
    resumen = [['Año', 'Pedidos', 'Total (USD)']]
    for a in sorted(anios):
        resumen.append([a, (f'COUNTIF(Pedidos!B2:B{fin},"{a}*")', anios[a]), (f'SUMIF(Pedidos!B2:B{fin},"{a}*",Pedidos!I2:I{fin})', round(ventas[a], 2))])
    n = len(resumen)
    resumen.append(['Total', (f'SUM(B2:B{n})', sum(anios.values())), (f'SUM(C2:C{n})', round(sum(ventas.values()), 2))])

    ns = 'http://schemas.openxmlformats.org/'
    cab = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
    ct = 'application/vnd.openxmlformats-officedocument.spreadsheetml.'
    rel = ns + 'officeDocument/2006/relationships'
    with zipfile.ZipFile(salida, 'w', zipfile.ZIP_DEFLATED) as z:
        z.writestr('[Content_Types].xml', f'{cab}<Types xmlns="{ns}package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/xl/workbook.xml" ContentType="{ct}sheet.main+xml"/><Override PartName="/xl/worksheets/sheet1.xml" ContentType="{ct}worksheet+xml"/><Override PartName="/xl/worksheets/sheet2.xml" ContentType="{ct}worksheet+xml"/><Override PartName="/xl/styles.xml" ContentType="{ct}styles+xml"/></Types>')
        z.writestr('_rels/.rels', f'{cab}<Relationships xmlns="{ns}package/2006/relationships"><Relationship Id="rId1" Type="{rel}/officeDocument" Target="xl/workbook.xml"/></Relationships>')
        z.writestr('xl/workbook.xml', f'{cab}<workbook xmlns="{ns}spreadsheetml/2006/main" xmlns:r="{rel}"><sheets><sheet name="Resumen" sheetId="1" r:id="rId1"/><sheet name="Pedidos" sheetId="2" r:id="rId2"/></sheets></workbook>')
        z.writestr('xl/_rels/workbook.xml.rels', f'{cab}<Relationships xmlns="{ns}package/2006/relationships"><Relationship Id="rId1" Type="{rel}/worksheet" Target="worksheets/sheet1.xml"/><Relationship Id="rId2" Type="{rel}/worksheet" Target="worksheets/sheet2.xml"/><Relationship Id="rId3" Type="{rel}/styles" Target="styles.xml"/></Relationships>')
        z.writestr('xl/styles.xml', f'{cab}<styleSheet xmlns="{ns}spreadsheetml/2006/main"><numFmts count="1"><numFmt numFmtId="164" formatCode="&quot;$&quot;#,##0.00"/></numFmts><fonts count="3"><font><sz val="11"/><name val="Calibri"/></font><font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font><font><b/><sz val="11"/><name val="Calibri"/></font></fonts><fills count="3"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill><fill><patternFill patternType="solid"><fgColor rgb="FF1F3A4D"/></patternFill></fill></fills><borders count="1"><border/></borders><cellStyleXfs count="1"><xf/></cellStyleXfs><cellXfs count="5"><xf/><xf fontId="1" fillId="2" applyFont="1" applyFill="1"/><xf numFmtId="164" applyNumberFormat="1"/><xf numFmtId="164" fontId="2" applyNumberFormat="1" applyFont="1"/><xf fontId="2" applyFont="1"/></cellXfs></styleSheet>')
        z.writestr('xl/worksheets/sheet1.xml', hoja(resumen, [12, 12, 16], {2}, False))
        z.writestr('xl/worksheets/sheet2.xml', hoja(filas, [10, 17, 13, 48, 20, 28, 28, 32, 14], {8}, True))
    print('pedidos:', fin - 1, '| total USD:', round(sum(ventas.values()), 2))


if __name__ == '__main__':
    if len(sys.argv) != 4 or sys.argv[1] not in ('clientas', 'excel'):
        sys.exit(__doc__)
    {'clientas': clientas, 'excel': excel}[sys.argv[1]](sys.argv[2], sys.argv[3])
