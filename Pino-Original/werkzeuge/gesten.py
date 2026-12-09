"""Erzeugt Pinos Gesten als SVG aus dem Ur-Pino (pino-original.svg).

Aufruf:  python3 werkzeuge/gesten.py
Ergebnis: gesten/pino-<name>.svg

Der Körper (8 Schichten) ist bei allen Gesten identisch mit dem Original.
Es ändern sich nur Arme, Beine, Auge, Mund, Wangen, Höhe und Zusatzzeichen.
"""
import math
from pathlib import Path

TERRA, TERRA_STRONG, SURFACE, INK, CHEEK = "#b5502f", "#93401f", "#fbf6ef", "#2b211b", "#e8b49a"
LAYERS = [(135, 30, 130), (95, 66, 210), (80, 102, 240), (80, 138, 240),
          (100, 174, 200), (125, 210, 150), (150, 246, 100), (175, 282, 50)]
LAYER_NAMES = ["schicht-8", "schicht-7", "schicht-6", "schicht-5",
               "schicht-4", "schicht-3", "schicht-2", "schicht-1"]
EYE = (200, 104)
OUT = Path(__file__).resolve().parent.parent / "gesten"

# Arme: (Pfad, Hand x, Hand y, vorne?)  vorne = vor dem Körper gezeichnet
ARM_DOWN_L = ("M100 160 Q64 176 60 228", 59, 236, False)
ARM_DOWN_R = ("M300 160 Q336 176 340 228", 341, 236, False)
ARM_WAVE_R = ("M300 160 Q346 150 350 92", 352, 82, False)
ARM_POINT_R = ("M300 160 Q340 150 372 146", 382, 146, False)
ARM_UP_L = ("M100 158 Q66 146 58 98", 56, 88, False)
ARM_UP_R = ("M300 158 Q334 146 342 98", 344, 88, False)
ARM_OUT_L = ("M100 160 Q62 168 36 212", 32, 220, False)
ARM_OUT_R = ("M300 160 Q338 168 364 212", 368, 220, False)
ARM_HIP_L = ("M86 160 Q36 182 98 214", 104, 214, True)
ARM_HIP_R = ("M314 160 Q364 182 302 214", 296, 214, True)
ARM_CHIN_R = ("M312 162 Q306 228 240 184", 232, 180, True)
ARM_CLASP_L = ("M98 164 Q146 186 186 222", 191, 226, True)
ARM_CLASP_R = ("M302 164 Q254 186 214 222", 209, 226, True)

LEGS_STAND = [("M190 296 L184 362", 173, 368, 0), ("M210 296 L216 362", 227, 368, 0)]
LEGS_JUMP = [("M190 296 Q160 318 166 344", 156, 348, -25), ("M210 296 Q240 318 234 344", 244, 348, 25)]


def arm(spec, name):
    path, hx, hy, _ = spec
    return (f'<g id="{name}"><path d="{path}" fill="none" stroke="{TERRA_STRONG}" stroke-width="10" '
            f'stroke-linecap="round"/><circle cx="{hx}" cy="{hy}" r="12" fill="{TERRA_STRONG}"/></g>')


def legs(spec):
    parts = []
    for (path, fx, fy, rot), side in zip(spec, ("links", "rechts")):
        parts.append(f'<path id="bein-{side}" d="{path}" fill="none" stroke="{TERRA_STRONG}" '
                     f'stroke-width="10" stroke-linecap="round"/>'
                     f'<ellipse id="fuss-{side}" cx="{fx}" cy="{fy}" rx="17" ry="9" fill="{TERRA_STRONG}" '
                     f'transform="rotate({rot} {fx} {fy})"/>')
    return f'<g id="beine">{"".join(parts)}</g>'


def body():
    rects = "".join(f'<rect id="{n}" x="{x}" y="{y}" width="{w}" height="28" rx="14"/>'
                    for n, (x, y, w) in zip(LAYER_NAMES, LAYERS))
    return f'<g id="schichten" fill="{TERRA}">{rects}</g>'


def cheeks(shy=False):
    s = (f'<g id="wangen" fill="{CHEEK}"><ellipse cx="125" cy="152" rx="16" ry="8"/>'
         f'<ellipse cx="275" cy="152" rx="16" ry="8"/></g>')
    if shy:
        hatch = "".join(f'<path d="M{x - 4} {157} L{x + 4} {147}"/>' for x in (117, 127, 267, 277))
        s += f'<g id="roetung" stroke="{TERRA_STRONG}" stroke-width="3" stroke-linecap="round">{hatch}</g>'
    return s


MOUTHS = {
    "lachen": "M181 145 Q200 151 219 145 Q217 169 200 169 Q183 169 181 145 Z",
    "jubel": "M176 143 Q200 150 224 143 Q222 176 200 176 Q178 176 176 143 Z",
    "o": "M200 147 a8 10 0 1 0 0.01 0 Z",
}
MOUTH_LINES = {
    "laecheln": "M186 150 Q200 162 214 150",
    "klein": "M192 154 Q200 158 208 154",
    "grimmig": "M186 160 Q200 148 214 160",
}


def mouth(kind):
    if kind in MOUTHS:
        return f'<path id="mund" d="{MOUTHS[kind]}" fill="{INK}"/>'
    return (f'<path id="mund" d="{MOUTH_LINES[kind]}" fill="none" stroke="{INK}" '
            f'stroke-width="5" stroke-linecap="round"/>')


def eye(kind, look=(3, 2)):
    ex, ey = EYE
    ball = f'<circle id="augapfel" r="30" fill="{SURFACE}"/>'
    if kind == "zu":  # zwinkern / glücklich
        inner = f'<path d="M-14 -2 Q0 12 14 -2" fill="none" stroke="{INK}" stroke-width="5" stroke-linecap="round"/>'
        return f'<g id="auge" transform="translate({ex} {ey})">{ball}{inner}</g>'
    r = 10 if kind == "staunen" else 14
    lx, ly = look
    pupil = (f'<g id="pupille" transform="translate({lx} {ly})"><circle r="{r}" fill="{INK}"/>'
             f'<circle cx="{r * 0.36:.1f}" cy="{-r * 0.36:.1f}" r="{r * 0.32:.1f}" fill="{SURFACE}"/></g>')
    brow = ""
    if kind == "boese":
        lid = f'<path id="lid" d="M-34 -24 L32 -8 L32 -40 L-34 -40 Z" fill="{TERRA}"/>'
        brow = lid + (f'<path id="braue" d="M-28 -24 L28 -10" fill="none" stroke="{INK}" '
                      f'stroke-width="7" stroke-linecap="round"/>')
    if kind == "unsicher":
        brow = f'<path id="braue" d="M-16 -40 Q0 -48 16 -42" fill="none" stroke="{INK}" stroke-width="5" stroke-linecap="round"/>'
    return f'<g id="auge" transform="translate({ex} {ey})">{ball}{pupil}{brow}</g>'


def action_lines(cx, cy, flip=1):
    """Drei kurze Strahlen, die von (cx, cy) nach außen zeigen; flip=-1 spiegelt nach links."""
    d = ""
    for deg in (-75, -40, -5):
        a = math.radians(deg)
        x1, y1 = cx + flip * 10 * math.cos(a), cy + 10 * math.sin(a)
        x2, y2 = cx + flip * 28 * math.cos(a), cy + 28 * math.sin(a)
        d += f'<path d="M{x1:.1f} {y1:.1f} L{x2:.1f} {y2:.1f}"/>'
    return f'<g stroke="{INK}" stroke-width="6" stroke-linecap="round">{d}</g>'


def sparkle(cx, cy, r):
    q = r * 0.28
    return (f'<path d="M{cx} {cy - r} Q{cx + q} {cy - q} {cx + r} {cy} Q{cx + q} {cy + q} {cx} {cy + r} '
            f'Q{cx - q} {cy + q} {cx - r} {cy} Q{cx - q} {cy - q} {cx} {cy - r} Z" fill="{TERRA_STRONG}"/>')


def wave_marks(cx, cy):
    return (f'<g fill="none" stroke="{INK}" stroke-width="5" stroke-linecap="round" opacity="0.8">'
            f'<path d="M{cx - 30} {cy - 6} Q{cx - 36} {cy + 8} {cx - 30} {cy + 22}"/>'
            f'<path d="M{cx + 26} {cy - 14} Q{cx + 34} {cy} {cx + 28} {cy + 16}"/></g>')


def pose(name, title, arms, eye_kind="offen", look=(3, 2), mouth_kind="lachen",
         jump=False, shy=False, extras=""):
    back = "".join(arm(a, n) for a, n in zip(arms, ("arm-links", "arm-rechts")) if not a[3])
    front = "".join(arm(a, n) for a, n in zip(arms, ("arm-links", "arm-rechts")) if a[3])
    lift = -20 if jump else 0
    shadow_rx = 52 if jump else 74
    figure = (f'{legs(LEGS_JUMP if jump else LEGS_STAND)}{back}{body()}{cheeks(shy)}'
              f'{mouth(mouth_kind)}{eye(eye_kind, look)}{front}')
    svg = (f'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 400" width="400" height="400" '
           f'role="img" aria-labelledby="titel"><title id="titel">Pino – {title}</title>'
           f'<ellipse id="schatten" cx="200" cy="380" rx="{shadow_rx}" ry="9" fill="{INK}" opacity="0.10"/>'
           f'<g id="figur" transform="translate(0 {lift})">{figure}<g id="zeichen">{extras}</g></g></svg>\n')
    (OUT / f"pino-{name}.svg").write_text(svg, encoding="utf-8")


GESTEN = [
    dict(name="winken", title="winken", arms=(ARM_DOWN_L, ARM_WAVE_R), extras=wave_marks(352, 82)),
    dict(name="zeigen", title="zeigt nach rechts", arms=(ARM_DOWN_L, ARM_POINT_R), look=(9, 1),
         mouth_kind="laecheln"),
    dict(name="jubeln", title="jubelt und hüpft", arms=(ARM_UP_L, ARM_UP_R), mouth_kind="jubel", jump=True,
         extras=action_lines(40, 66, -1) + action_lines(360, 66)),
    dict(name="staunen", title="staunt", arms=(ARM_OUT_L, ARM_OUT_R), eye_kind="staunen", look=(0, 0),
         mouth_kind="o", extras=action_lines(282, 52)),
    dict(name="kichern", title="kichert", arms=(ARM_DOWN_L, ARM_CHIN_R), look=(4, -2), mouth_kind="lachen"),
    dict(name="schuechtern", title="ist schüchtern", arms=(ARM_CLASP_L, ARM_CLASP_R), eye_kind="unsicher",
         look=(-9, 5), mouth_kind="klein", shy=True),
    dict(name="boese", title="ist sauer", arms=(ARM_HIP_L, ARM_HIP_R), eye_kind="boese", look=(0, 4),
         mouth_kind="grimmig"),
    dict(name="stolz", title="zwinkert stolz", arms=(ARM_HIP_L, ARM_HIP_R), eye_kind="zu",
         mouth_kind="laecheln", extras=sparkle(300, 40, 16) + sparkle(326, 70, 9)),
]

if __name__ == "__main__":
    OUT.mkdir(exist_ok=True)
    for g in GESTEN:
        pose(**g)
    print(f"{len(GESTEN)} Gesten nach {OUT}")
