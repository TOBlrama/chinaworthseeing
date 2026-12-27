// Build card thumbnails from the same photos as the guides. Leave originals untouched.
import { createRequire } from 'node:module';
import { mkdir, readFile } from 'node:fs/promises';
import { fileURLToPath } from 'node:url';
const sharp = createRequire(import.meta.url)('sharp');
const assets = fileURLToPath(new URL('../../wordpress/mu-plugins/assets/', import.meta.url));
const gallery = process.argv[2] ?? 'heritage';
if (!['heritage', 'natural-wonders'].includes(gallery)) throw new Error('Unknown gallery');
const entries = JSON.parse(await readFile(assets + gallery + '.json', 'utf8'));
await mkdir(assets + gallery, { recursive: true });
for (const [path, rule] of Object.entries(entries)) {
    // Monthly entries already use responsive WordPress media.
    if (gallery === 'natural-wonders' && rule.length > 2) continue;
    const overviewName = rule[2];
    const source = overviewName ? `city-overview/${path}.webp` : `attraction-guide/${path}/hero.jpg`;
    const file = path.replace('/', '-') + '.webp';
    const info = await sharp(assets + source).resize(768, 512, {withoutEnlargement: true})
        .webp({quality: 82}).toFile(assets + gallery + '/' + file);
    console.log(file, info.width, info.height, info.size);
}
