"""Gera as ilustrações da revista (public/img/pratos e public/img/autores).

Tudo é visto de cima, em um quadro de 600 x 600 com fundo transparente.
Uso: python3 tools/pratos.py
"""
import math, random, pathlib

OUT = pathlib.Path(__file__).resolve().parent.parent / 'public' / 'img'
C = 300
V1, V2, V3 = '#1E7A3E', '#3FA34D', '#7CC35A'


def P(x, y, r, a):
    a = math.radians(a)
    return x + r * math.cos(a), y + r * math.sin(a)

def circ(x, y, r, f, extra=''):
    return f'<circle cx="{x:.1f}" cy="{y:.1f}" r="{r:.1f}" fill="{f}" {extra}/>'

def ring(x, y, r, s, w, extra=''):
    return f'<circle cx="{x:.1f}" cy="{y:.1f}" r="{r:.1f}" fill="none" stroke="{s}" stroke-width="{w}" {extra}/>'

def ell(x, y, rx, ry, f, rot=0, extra=''):
    return f'<ellipse cx="{x:.1f}" cy="{y:.1f}" rx="{rx:.1f}" ry="{ry:.1f}" fill="{f}" transform="rotate({rot:.0f} {x:.1f} {y:.1f})" {extra}/>'

def rect(x, y, w, h, f, rot=0, rx=8, extra=''):
    return f'<rect x="{x-w/2:.1f}" y="{y-h/2:.1f}" width="{w}" height="{h}" rx="{rx}" fill="{f}" transform="rotate({rot:.0f} {x:.1f} {y:.1f})" {extra}/>'

def poly(pts, f, extra=''):
    return '<path d="M' + 'L'.join(f'{x:.1f} {y:.1f}' for x, y in pts) + f'Z" fill="{f}" {extra}/>'

def smooth(pts, f, extra=''):
    n = len(pts)
    mid = lambda a, b: ((a[0]+b[0])/2, (a[1]+b[1])/2)
    m = mid(pts[-1], pts[0])
    d = f'M{m[0]:.1f} {m[1]:.1f}'
    for i in range(n):
        q = mid(pts[i], pts[(i+1) % n])
        d += f'Q{pts[i][0]:.1f} {pts[i][1]:.1f} {q[0]:.1f} {q[1]:.1f}'
    return f'<path d="{d}Z" fill="{f}" {extra}/>'

def blob(x, y, r, f, wob=.12, n=14, extra=''):
    return smooth([P(x, y, r*(1+random.uniform(-wob, wob)), i*360/n) for i in range(n)], f, extra)

def path(d, stroke, w, extra=''):
    return f'<path d="{d}" fill="none" stroke="{stroke}" stroke-width="{w}" stroke-linecap="round" stroke-linejoin="round" {extra}/>'

def shadow(r, dy=14):
    return circ(C, C+dy, r, '#06281a', 'opacity=".28"')

def scatter(cx, cy, R, n, gap, seed=None):
    pts, t = [], 0
    while len(pts) < n and t < 6000:
        t += 1
        a, q = random.uniform(0, 360), R*math.sqrt(random.random())
        p = P(cx, cy, q, a)
        if all((p[0]-o[0])**2+(p[1]-o[1])**2 > gap*gap for o in pts):
            pts.append(p)
    return pts

def leaf(x, y, s, rot=0, c=V1, vein='#A9DB8B'):
    """Folha de coentro: três folíolos recortados e um talo."""
    o = path(f'M{x:.1f} {y:.1f}L{P(x,y,s*1.25,rot+90)[0]:.1f} {P(x,y,s*1.25,rot+90)[1]:.1f}', c, max(2, s*.09))
    for a, k in ((-150, .8), (-30, .8), (-90, 1)):
        lx, ly = P(x, y, s*.52*k, rot+a)
        pts = []
        for i in range(30):
            t = i*12
            m = 1 if 90 < t < 270 else 0
            r = s*.5*k*(1+.17*math.cos(math.radians(t*5)))*(.72 if m else 1)
            pts.append(P(lx, ly, r, rot+a+t))
        o += poly(pts, c, f'stroke="{c}" stroke-width="{s*.08:.1f}" stroke-linejoin="round"')
        for b in (-32, 0, 32):
            e = P(lx, ly, s*.36*k, rot+a+b)
            st = P(x, y, s*.18, rot+a)
            o += path(f'M{st[0]:.1f} {st[1]:.1f}L{e[0]:.1f} {e[1]:.1f}', vein, max(1, s*.03))
    return o

def lime(x, y, r, a=0, peel='#4E9A2E', flesh='#CDE68A', pith='#F3FAD9'):
    o = circ(x, y, r, peel) + circ(x, y, r*.9, pith)
    for i in range(8):
        t = a+i*45
        p = [P(x, y, r*.1, t+22), P(x, y, r*.8, t+5), P(x, y, r*.84, t+22), P(x, y, r*.8, t+40)]
        o += poly(p, flesh, f'stroke="{flesh}" stroke-width="{r*.05:.1f}" stroke-linejoin="round"')
    return o

def wedge(x, y, r, rot, **k):
    i = random.randrange(10**6)
    return (f'<g transform="rotate({rot} {x} {y})"><clipPath id="w{i}"><rect x="{x-r}" y="{y}" width="{2*r}" height="{r}"/></clipPath>'
            f'<g clip-path="url(#w{i})">{lime(x, y, r, 0, **k)}</g></g>')

def plate(rim='#FFFFFF', line='#1F4FA3', well='#F2F6F5'):
    return shadow(284) + circ(C, C, 284, rim) + ring(C, C, 272, line, 9) + circ(C, C, 208, '#DCE6E3') + circ(C, C+3, 203, well)

def pepper_ring(x, y, r, c, d, rot):
    pts = [P(x, y, r*(1+.13*math.cos(math.radians(3*i*15))), rot+i*15) for i in range(24)]
    return smooth(pts, 'none', f'stroke="{d}" stroke-width="{r*.42:.1f}"') + smooth(pts, 'none', f'stroke="{c}" stroke-width="{r*.28:.1f}"')

def chili(x, y, s, rot, c='#D7263D'):
    return (f'<g transform="translate({x} {y}) rotate({rot}) scale({s})"><path d="M-40-8C-20-22 20-18 52 14 20 14-20 18-40 8Z" fill="{c}"/>'
            f'<path d="M-30-6C-10-14 10-10 24-2" stroke="#fff" stroke-width="4" stroke-linecap="round" fill="none" opacity=".45"/>'
            f'<path d="M-38-10C-46-6-46 6-38 10L-60 2Z" fill="{V1}"/><path d="M-48 1C-60 0-66-8-70-14" stroke="{V1}" stroke-width="6" stroke-linecap="round" fill="none"/></g>')

def moqueca():
    o = shadow(262)
    for a in (0, 180):
        x, y = P(C, C, 262, a)
        o += rect(x, y+8, 70, 120, '#06281a', 0, 30, 'opacity=".25"') + rect(x, y, 66, 116, '#4A2A20', 0, 30) + rect(x + (12 if a == 0 else -12), y, 22, 66, '#2E1812', 0, 11)
    o += circ(C, C, 262, '#5B3427') + ring(C, C, 250, '#7A4A38', 8) + circ(C, C, 226, '#2E1812') + circ(C, C, 218, '#E8741A')
    for x, y in scatter(C, C, 200, 26, 34):
        o += circ(x, y, random.uniform(5, 14), '#F6A02D', 'opacity=".75"')
    for x, y, r, a in ((225, 215, 66, 20), (375, 235, 62, 70), (235, 375, 64, 130), (370, 385, 66, 200)):
        o += blob(x, y+7, r, '#B9510E', .1, 9) + blob(x, y, r, '#FFF3E2', .09, 9)
        for k in (-22, 0, 22):
            q = P(x, y, k, a+90)
            s, e = P(*q, 34, a), P(*q, 34, a+180)
            o += path(f'M{s[0]:.0f} {s[1]:.0f}Q{q[0]+8:.0f} {q[1]+8:.0f} {e[0]:.0f} {e[1]:.0f}', '#EBCFB2', 4)
    for x, y, r, c, d in ((300, 160, 40, '#E23B2E', '#B0221B'), (165, 300, 40, '#FFC72C', '#D99708'), (440, 310, 38, '#5BAE3C', '#2F7D25'), (300, 452, 38, '#E23B2E', '#B0221B'), (302, 300, 44, '#FFC72C', '#D99708')):
        o += pepper_ring(x, y, r, c, d, random.uniform(0, 90))
    for x, y, r in ((400, 158, 26), (180, 415, 26), (445, 420, 24), (205, 130, 22)):
        o += ring(x, y, r, '#F7D7E3', 7) + ring(x, y, r*.5, '#F7D7E3', 5)
    for x, y, s, a in ((258, 262, 32, 20), (350, 320, 34, -40), (290, 390, 28, 100), (390, 210, 26, 160), (160, 235, 24, -70)):
        o += leaf(x, y, s, a)
    return o

def pao_de_queijo():
    o = shadow(280) + circ(C, C, 280, '#1F4FA3') + circ(C, C, 266, '#FFFFFF') + circ(C, C, 236, '#DDE8E8') + circ(C, C+4, 230, '#F5FAFA')
    pos = [(C, C)] + [P(C, C, 142, i*60+15) for i in range(6)]
    for x, y in pos:
        x += random.uniform(-6, 6); y += random.uniform(-6, 6)
        o += circ(x+3, y+12, 70, '#B9CAC9') + blob(x, y, 70, '#E09A2B', .03, 16) + blob(x-5, y-7, 61, '#F4BC4B', .05, 16) + blob(x-12, y-16, 40, '#FBD67C', .1, 14)
        for px, py in scatter(x, y, 52, 9, 16):
            o += circ(px, py, random.uniform(2.5, 5.5), random.choice(['#C9791B', '#D98A24', '#FFE9AE']))
        a = random.uniform(0, 360); s, e = P(x, y, 30, a), P(x, y, 52, a+50)
        o += path(f'M{s[0]:.0f} {s[1]:.0f}L{e[0]:.0f} {e[1]:.0f}', '#C9791B', 3)
    return o

def bolo_de_milho():
    o = plate(line='#C2185B')
    cx, cy, R, r = 292, 296, 188, 52
    def sector(R, r, a0, a1, f, extra=''):
        n = 40
        out = [P(cx, cy, R*(1+.022*math.cos(math.radians(16*(a0+(a1-a0)*i/n)))), a0+(a1-a0)*i/n) for i in range(n+1)]
        inn = [P(cx, cy, r, a1-(a1-a0)*i/n) for i in range(n+1)]
        return poly(out+inn, f, extra)
    o += f'<g transform="translate(0 10)" opacity=".18">{sector(R+4, r, 62, 382, "#06281a")}</g>'
    o += sector(R, r, 62, 382, '#D98A17') + sector(R-14, r+8, 63.5, 380.5, '#F7B733') + sector(R-50, r+26, 65, 379, '#FFD261')
    for i in range(20):
        a = 72+i*16
        if a < 376:
            s, e = P(cx, cy, r+12, a), P(cx, cy, R-12, a)
            o += path(f'M{s[0]:.0f} {s[1]:.0f}L{e[0]:.0f} {e[1]:.0f}', '#E09A1F', 5)
    for i in range(130):
        a = random.uniform(66, 378); q = P(cx, cy, random.uniform(r+12, R-14), a)
        o += circ(*q, random.uniform(1.5, 4), '#FFFFFF', 'opacity=".9"')
    o += f'<g transform="translate(34 46)">' + f'<g transform="translate(0 8)" opacity=".2">{sector(R, r, 26, 57, "#06281a")}</g>' + sector(R, r, 26, 57, '#D98A17') + sector(R-12, r+8, 28, 55, '#FFE08A')
    for i in range(12):
        q = P(cx, cy, random.uniform(r+22, R-26), random.uniform(31, 52))
        o += ell(*q, 6, 4, '#F2A81D', random.uniform(0, 180))
    return o + '</g>'

def baiao():
    o = shadow(276) + circ(C, C, 276, '#FFC72C') + circ(C, C, 256, '#E5A90E') + circ(C, C+4, 246, '#8A5A2B')
    for x, y in scatter(C, C, 228, 420, 17):
        o += ell(x, y, 13, 6, random.choice(['#FBF1DC', '#F1DFBB', '#E8CFA0', '#FFF9EC']), random.uniform(0, 180))
    for x, y in scatter(C, C, 212, 46, 44):
        a = random.uniform(0, 180)
        o += ell(x, y+2, 17, 11, '#5B2A18', a) + ell(x, y, 16, 10, '#8E4426', a) + ell(x-2, y-2, 5, 3, '#FBF1DC', a)
    for x, y in scatter(C, C, 185, 13, 78):
        a = random.uniform(0, 90)
        o += rect(x+3, y+7, 50, 50, '#6B4420', a, 7, 'opacity=".5"') + rect(x, y, 50, 50, '#FFF0C2', a, 7) + rect(x, y, 36, 36, '#F2B74A', a, 6) + rect(x, y, 26, 6, '#B86F1C', a, 3) + rect(*P(x, y, 11, a+90), 26, 6, '#B86F1C', a, 3)
    for x, y in scatter(C, C, 190, 9, 92):
        o += leaf(x, y, 26, random.uniform(0, 360))
    return o

def pudim():
    o = plate(line='#0B5D3B') + blob(C, C+10, 196, '#A34A0C', .05, 16) + blob(C, C+8, 188, '#C9640F', .05, 16)
    o += circ(C, C+12, 158, '#7E360A', 'opacity=".45"') + circ(C, C, 156, '#E9B24A') + circ(C, C, 142, '#C46A12') + circ(C, C, 126, '#D9822B')
    for i in range(18):
        s, e = P(C, C, 60, i*20), P(C, C, 144, i*20)
        o += path(f'M{s[0]:.0f} {s[1]:.0f}L{e[0]:.0f} {e[1]:.0f}', '#B45A0C', 5, 'opacity=".55"')
    o += circ(C, C, 60, '#8F420A') + circ(C, C+5, 50, '#B4560D') + circ(C, C+8, 40, '#C9640F')
    o += path('M196 236A122 122 0 0 1 262 184', '#FFE3A6', 13) + path('M282 178A122 122 0 0 1 292 177', '#FFE3A6', 13)
    for i in range(30):
        q = P(C, C, random.uniform(70, 138), random.uniform(0, 360)); o += circ(*q, random.uniform(2, 4), '#A8520B')
    return o

def salada():
    o = plate(line='#0B5D3B')
    for i in range(16):
        x, y = P(C, C, 118 if i % 2 else 158, i*22.5); a = i*22.5+90
        o += leaf(x, y, 62, a, random.choice([V1, V2, '#2F8F45']))
    B = [(215, 215), (385, 225), (300, 310), (205, 375), (395, 385), (300, 440), (300, 165)]
    for i, (x, y) in enumerate(B):
        if i % 3 == 1 or i == 3:
            o += circ(x+2, y+7, 62, '#0B4A2B', 'opacity=".35"') + lime(x, y, 62, 12*i, '#F07F13', '#FFB23E', '#FFF0CF')
        else:
            o += circ(x+2, y+7, 60, '#0B4A2B', 'opacity=".35"') + circ(x, y, 60, '#8E1148') + circ(x, y, 53, '#C2185B')
            for r in (42, 30, 18): o += ring(x, y, r, '#E2568D', 3.5)
            o += circ(x, y, 7, '#E2568D')
    for x, y in scatter(C, C, 165, 15, 60):
        a = random.uniform(0, 180); o += rect(x, y+3, 24, 20, '#0B4A2B', a, 6, 'opacity=".25"') + rect(x, y, 24, 20, '#FFFFFF', a, 6)
    for x, y in scatter(C, C, 170, 7, 90): o += leaf(x, y, 24, random.uniform(0, 360), '#1E7A3E')
    return o

def prato_feito():
    o = plate()
    o += blob(235, 220, 98, '#D9DFD9', .05) + blob(233, 214, 94, '#FFFFFF', .05)
    for x, y in scatter(233, 214, 84, 90, 14): o += ell(x, y, 9, 4, random.choice(['#E9EEEA', '#DDE5DF', '#F7FAF8']), random.uniform(0, 180))
    o += blob(385, 225, 88, '#4B2113', .07) + blob(385, 222, 80, '#6E3420', .07)
    for x, y in scatter(385, 222, 70, 24, 24):
        a = random.uniform(0, 180); o += ell(x, y+2, 13, 9, '#371509', a) + ell(x, y, 12, 8, '#8A4128', a) + ell(x-3, y-2, 4, 2, '#D9A58F', a)
    o += blob(235, 390, 86, '#5F3218', .1, 10) + blob(233, 383, 82, '#8C4F27', .1, 10)
    for k in (-34, 0, 34):
        o += path(f'M{188+k} {430+k*.3}L{236+k} {338+k*.3}', '#5F3218', 9)
    for x, y, r in ((325, 330, 24), (348, 300, 20)): o += ring(x, y, r, '#F3E3C0', 7)
    o += blob(375, 385, 84, '#E3E9E4', .1, 12) + blob(375, 380, 80, '#FFFFFF', .1, 12) + circ(382, 380, 35, '#F29A0D') + circ(380, 377, 32, '#FFC72C') + ell(370, 366, 10, 6, '#FFF3C4', -35)
    for x, y in ((300, 145), (330, 158)):
        o += circ(x, y+5, 32, '#06281a', 'opacity=".2"') + circ(x, y, 32, '#C3261F') + circ(x, y, 27, '#F0604F')
        for i in range(5): o += ell(*P(x, y, 15, i*72), 7, 5, '#FFD9A0', i*72)
    o += leaf(300, 290, 32, 10) + leaf(150, 300, 26, -60)
    return o

def boteco():
    o = shadow(284) + circ(C, C, 284, '#B87333') + circ(C, C, 270, '#D79A5B')
    for i, r in enumerate((60, 95, 128, 160, 196, 232, 256)):
        o += f'<ellipse cx="270" cy="290" rx="{r}" ry="{r*.93:.0f}" fill="none" stroke="#C4833F" stroke-width="{3+i%3*2}"/>' if r < 230 else ring(C, C, r, '#C4833F', 4)
    # caneca de chope
    o += circ(208, 218, 106, '#7A4517', 'opacity=".35"') + rect(98, 200, 56, 86, '#EAF3F1', 0, 24) + rect(102, 200, 30, 54, '#D79A5B', 0, 14)
    o += circ(205, 205, 104, '#F4FAF9') + circ(205, 205, 92, '#F2A81D') + blob(205, 205, 86, '#FFFDF4', .05, 18)
    for x, y in scatter(205, 205, 70, 24, 22): o += circ(x, y, random.uniform(4, 11), '#F3E6C2')
    for x, y in ((395, 205), (442, 295), (352, 300), (265, 372), (358, 402), (446, 398), (270, 470)):
        o += circ(x+3, y+9, 47, '#7A4517', 'opacity=".45"') + blob(x, y, 47, '#A85A17', .05, 14) + blob(x-3, y-4, 40, '#D07F25', .07, 14)
        for px, py in scatter(x, y, 36, 15, 11): o += circ(px, py, random.uniform(2, 4.5), random.choice(['#F2B64F', '#8C450E', '#F8CF7E']))
    o += wedge(150, 360, 50, -25) + wedge(170, 440, 44, 160) + chili(330, 135, 1, 20) + chili(360, 495, .9, -160, '#FFC72C') + leaf(310, 350, 28, 30)
    return o

def peixe():
    o = plate(line='#0B5D3B')
    o += '<g transform="rotate(-24 300 300)">'
    o += '<path d="M52 312C120 190 460 176 552 300 470 430 130 430 52 312Z" fill="#1E7A3E"/>' + path('M56 312L548 302', '#7CC35A', 6)
    o += '<clipPath id="folha"><path d="M62 312C124 196 456 182 542 300 464 422 134 422 62 312Z"/></clipPath><g clip-path="url(#folha)">'
    for x in range(110, 520, 34):
        o += path(f'M{x} 308L{x+34} 214', '#2F8F45', 4) + path(f'M{x} 308L{x+34} 402', '#2F8F45', 4)
    o += '</g>'
    o += '<path d="M118 312C170 220 340 212 430 290L510 232C500 280 502 330 514 386L430 326C340 402 170 400 118 312Z" fill="#8C450E" opacity=".5" transform="translate(0 9)"/>'
    o += '<path d="M118 304C170 212 340 204 430 284L510 226C500 274 502 324 514 380L430 320C340 396 170 392 118 304Z" fill="#D97B25"/>'
    o += '<path d="M130 304C180 230 330 222 418 296 330 330 200 338 130 304Z" fill="#F0A347"/>'
    o += path('M196 238C224 280 222 334 194 366', '#A7540F', 6) + circ(164, 288, 12, '#FFFFFF') + circ(163, 288, 6, '#17301F')
    for x in (246, 290, 334, 376):
        o += path(f'M{x} 246L{x+22} 352', '#8C450E', 9)
    for y in (246, 262): o += path(f'M456 {y+14}L494 {y}', '#A7540F', 4)
    for y in (330, 344): o += path(f'M456 {y}L494 {y+14}', '#A7540F', 4)
    o += '</g>'
    o += lime(400, 400, 44, 10) + lime(338, 440, 40, 30) + lime(188, 188, 40, 5)
    for x, y, a in ((290, 420, 20), (250, 170, 140), (430, 330, -30), (300, 285, 60)): o += leaf(x, y, 30, a)
    for x, y in ((215, 150), (160, 230), (370, 460)): o += circ(x, y, 9, '#D7263D')
    return o

def coentro_sabao():
    o = plate(line='#C2185B')
    o += path('M300 520C300 440 298 400 300 330M300 452C250 420 214 400 190 350M300 440C350 410 390 390 412 340M300 380C280 340 262 300 240 250M300 370C322 320 340 290 352 236', V1, 11)
    for x, y, s, a in ((186, 338, 74, -28), (418, 326, 74, 28), (236, 238, 80, -14), (358, 226, 80, 14), (300, 316, 72, 0), (298, 160, 74, 0)):
        o += leaf(x, y, s, a, random.choice([V1, '#2F8F45']))
    o += '<g transform="rotate(-14 390 440)">' + rect(390, 450, 150, 92, '#8E1148', 0, 34, 'opacity=".3"') + rect(390, 440, 150, 92, '#F19ABB', 0, 34) + rect(390, 436, 130, 72, '#F8BFD4', 0, 26) + rect(390, 436, 84, 34, '#F19ABB', 0, 17) + '</g>'
    for x, y, r in ((300, 470, 24), (330, 420, 15), (470, 380, 26), (482, 330, 14), (276, 508, 14), (215, 452, 30), (170, 412, 16), (450, 270, 17), (140, 270, 15)):
        o += circ(x, y, r, '#BFE3EE', 'opacity=".75"') + ring(x, y, r, '#7FC0D4', 3) + ell(x-r*.35, y-r*.4, r*.28, r*.16, '#FFFFFF', -40)
    return o

def farinhas():
    o = shadow(284) + circ(C, C, 284, '#C98A4B') + circ(C, C, 268, '#DBA566')
    for r in range(30, 264, 26): o += ring(C, C, r, '#C98A4B', 5, 'stroke-dasharray="26 9"')
    for i, (x, y, rim, base, cs) in enumerate(((205, 220, '#1F4FA3', '#FFC72C', ['#E79F0C', '#FFD95E', '#F4B21E']), (402, 245, '#0B5D3B', '#F7EFDC', ['#E3D3AC', '#FFFFFF', '#EADFC2']), (290, 415, '#C2185B', '#D9A15A', ['#A86B27', '#EBC288', '#C58640']))):
        o += circ(x+3, y+12, 104, '#6B3D12', 'opacity=".4"') + circ(x, y, 104, rim) + circ(x, y, 93, '#FFFFFF') + circ(x, y, 84, base)
        for px, py in scatter(x, y, 76, [90, 190, 70][i], [13, 8, 15][i]):
            o += blob(px, py, [6, 3, 8][i]*random.uniform(.7, 1.2), random.choice(cs), .25, 7)
    o += '<g transform="rotate(38 440 420)">' + rect(440, 470, 26, 150, '#8C4F27', 0, 12) + ell(440, 380, 34, 46, '#8C4F27') + ell(440, 380, 25, 36, '#6B3818') + '</g>'
    return o

def cafe():
    o = plate(line='#1F4FA3')
    o += circ(C, C, 176, '#C3D0CD') + rect(462, 300, 96, 62, '#C3D0CD', -28, 28) + rect(456, 292, 96, 60, '#FFFFFF', -28, 28) + rect(466, 288, 50, 24, '#DCE6E3', -28, 12)
    o += circ(C, C-6, 166, '#FFFFFF') + ring(C, C-6, 158, '#1F4FA3', 7) + circ(C, C-6, 142, '#2B140B') + circ(C, C-3, 136, '#4A2413')
    o += path('M206 262C240 206 330 190 372 238', '#8C5A36', 12) + path('M232 300C262 256 322 250 346 284', '#6E3F22', 8) + ell(352, 362, 34, 12, '#6E3F22', -30)
    for x, y, r in ((222, 352, 12), (242, 372, 8), (210, 328, 6)): o += ring(x, y, r, '#B98256', 4)
    for x, y, a in ((130, 180, 30), (112, 220, 100), (165, 145, 70), (430, 470, 10), (470, 440, 60)):
        o += ell(x, y+4, 23, 16, '#06281a', a, 'opacity=".25"') + ell(x, y, 22, 15, '#5A2C16', a) + path(f'M{P(x,y,17,a)[0]:.0f} {P(x,y,17,a)[1]:.0f}Q{x+4:.0f} {y+4:.0f} {P(x,y,17,a+180)[0]:.0f} {P(x,y,17,a+180)[1]:.0f}', '#2B140B', 3.5)
    return o

def autor(kind):
    if kind == 'pimenta': return chili(290, 300, 3.6, 28)
    if kind == 'limao': return lime(C, C, 200, 10)
    if kind == 'quiabo':
        o = ''
        star = lambda r: [P(C, C, r*(1+.1*math.cos(math.radians(5*i*9))), i*9) for i in range(40)]
        o += smooth(star(205), V1) + smooth(star(182), '#A9DB8B')
        for i in range(5):
            x, y = P(C, C, 98, i*72); o += ell(x, y, 58, 42, '#EAF7D8', i*72) + ell(*P(C, C, 102, i*72), 24, 20, '#FFF', i*72) + ring(*P(C, C, 102, i*72), 17, '#C9D8A8', 6)
        return o
    if kind == 'cebola':
        o = circ(C, C, 205, '#8E1148') + circ(C, C, 192, '#F9DDE8')
        for r in (165, 132, 100, 68, 36): o += ring(C, C, r, '#C2185B', 11)
        return o
    if kind == 'ovo': return blob(C, C, 200, '#E3E9E4', .09, 12) + blob(C, C-6, 192, '#FFF', .09, 12) + circ(C, C, 88, '#F29A0D') + circ(C-3, C-5, 82, '#FFC72C') + ell(270, 262, 24, 14, '#FFF3C4', -35)
    if kind == 'coentro': return leaf(C, 330, 210, 0)

def save(folder, name, body):
    d = OUT/folder; d.mkdir(parents=True, exist_ok=True)
    (d/f'{name}.svg').write_text(f'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 600 600" width="600" height="600">{body}</svg>')

for n, f in {'moqueca': moqueca, 'pao-de-queijo': pao_de_queijo, 'bolo-de-milho': bolo_de_milho, 'baiao-de-dois': baiao, 'pudim': pudim, 'salada-de-beterraba': salada, 'prato-feito': prato_feito, 'boteco': boteco, 'peixe-na-folha': peixe, 'coentro-e-sabao': coentro_sabao, 'farinhas': farinhas, 'cafe': cafe}.items():
    random.seed(n); save('pratos', n, f())
for n in ('pimenta', 'limao', 'quiabo', 'cebola', 'ovo', 'coentro'):
    random.seed(n); save('autores', n, autor(n))
