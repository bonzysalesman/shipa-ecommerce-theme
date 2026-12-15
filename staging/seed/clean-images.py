"""Make text-free demo photos from the mockup's "baked" crops.

The hero, category and collection crops in mockup/img were cut from a
screenshot, so their titles and buttons are burned in. This paints that text
out (OpenCV inpainting) and lifts the dark overlay the screenshot had, giving
photos the theme can lay its own text over. The theme's text lands in the
same place, which hides any smudges the inpainting leaves.

Run from the repository root:
    uv run --with opencv-python-headless --with numpy python staging/seed/clean-images.py
Writes mockup/img/clean/*.jpg.
"""

from pathlib import Path

import cv2
import numpy as np

SRC = Path("mockup/img")
OUT = SRC / "clean"


def text_mask(img, box, white=200, green=False, dilate=9):
    """Mask near-white (and optionally neon-green) pixels inside box."""
    x0, y0, x1, y1 = box
    roi = img[y0:y1, x0:x1].astype(int)
    b, g, r = roi[..., 0], roi[..., 1], roi[..., 2]
    m = (np.minimum(np.minimum(b, g), r) > white) & (np.ptp(roi, axis=2) < 60)
    if green:
        gm = (g > 170) & (r < 140) & (b < 120)
        ys, xs = np.nonzero(gm)
        if len(xs):  # the whole button: its label is black on green
            m[ys.min():ys.max() + 1, xs.min():xs.max() + 1] = True
    mask = np.zeros(img.shape[:2], np.uint8)
    mask[y0:y1, x0:x1] = m.astype(np.uint8) * 255
    return cv2.dilate(mask, np.ones((dilate, dilate), np.uint8))


def lift(img, overlay):
    """Undo a flat black overlay of the given opacity."""
    return np.clip(img.astype(float) / (1 - overlay), 0, 255).astype(np.uint8)


def clean(name, out, boxes, overlay=0.0, **kw):
    img = cv2.imread(str(SRC / name))
    mask = np.zeros(img.shape[:2], np.uint8)
    for box in boxes:
        mask |= text_mask(img, box, **kw)
    img = cv2.inpaint(img, mask, 12, cv2.INPAINT_TELEA)
    if overlay:
        img = lift(img, overlay)
    cv2.imwrite(str(OUT / out), img, [cv2.IMWRITE_JPEG_QUALITY, 85])
    print(out, f"{int(mask.astype(bool).mean() * 100)}% painted")


OUT.mkdir(exist_ok=True)
# Boxes are (x0, y0, x1, y1) in each crop's own pixels.
clean("hero-1234-baked.jpg", "hero.jpg", [(480, 400, 2330, 900)], overlay=0.4, green=True, dilate=13)
for cat in ("apparel", "footwear", "accessories", "headwear"):
    clean(f"cat-{cat}-baked.jpg", f"cat-{cat}.jpg", [(60, 215, 550, 410)], overlay=0.4, white=215, dilate=9)
clean("coll-1881-baked.jpg", "coll-limited.jpg", [(40, 820, 820, 970)], dilate=11)
clean("coll-5-baked.jpg", "coll-urban.jpg", [(40, 190, 800, 330)], dilate=11)
clean("coll-1234-baked.jpg", "coll-summer.jpg", [(40, 190, 800, 330)], dilate=11)
