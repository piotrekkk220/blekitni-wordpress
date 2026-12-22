"""Create transparent, WebP product images without changing their crop or content."""

from collections import deque
from pathlib import Path
from PIL import Image


ROOT = Path(__file__).resolve().parent.parent
SOURCE = ROOT / "store-import" / "images"
DESTINATION = ROOT / "store-import" / "images-webp-transparent"


def is_white_background(pixel: tuple[int, int, int]) -> bool:
    red, green, blue = pixel
    return min(red, green, blue) >= 238 and max(red, green, blue) - min(red, green, blue) <= 16


def remove_connected_white_background(image: Image.Image) -> Image.Image:
    rgba = image.convert("RGBA")
    width, height = rgba.size
    pixels = rgba.load()
    seen = bytearray(width * height)
    queue: deque[tuple[int, int]] = deque()

    for x in range(width):
        queue.extend(((x, 0), (x, height - 1)))
    for y in range(1, height - 1):
        queue.extend(((0, y), (width - 1, y)))

    while queue:
        x, y = queue.popleft()
        index = y * width + x
        if seen[index]:
            continue
        seen[index] = 1

        red, green, blue, alpha = pixels[x, y]
        if alpha == 0 or not is_white_background((red, green, blue)):
            continue

        pixels[x, y] = (red, green, blue, 0)
        if x > 0:
            queue.append((x - 1, y))
        if x < width - 1:
            queue.append((x + 1, y))
        if y > 0:
            queue.append((x, y - 1))
        if y < height - 1:
            queue.append((x, y + 1))

    return rgba


def main() -> None:
    if not SOURCE.is_dir():
        raise SystemExit(f"Missing input folder: {SOURCE}")

    DESTINATION.mkdir(parents=True, exist_ok=True)
    image_paths = [path for path in SOURCE.iterdir() if path.suffix.lower() in {".jpg", ".jpeg", ".png"}]

    for source in image_paths:
        with Image.open(source) as image:
            output = remove_connected_white_background(image)
            output.save(
                DESTINATION / f"{source.stem}.webp",
                "WEBP",
                quality=90,
                method=6,
            )

    (DESTINATION / "README.txt").write_text(
        "WebP files retain the original pixel dimensions. They use high-quality WebP compression (90/100).\n"
        "Only the connected, neutral white outer background was made transparent.\n"
        "Original downloaded files remain unchanged in ../images/.\n",
        encoding="utf-8",
    )
    print(f"Processed {len(image_paths)} images into {DESTINATION}")


if __name__ == "__main__":
    main()
