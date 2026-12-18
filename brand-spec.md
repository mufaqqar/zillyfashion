# Zilly Fashion — Brand Spec (Kidswear Redesign)

## Assets

- Primary logo: `assets/brand/zillyfashion-logo.svg`
  - Source: `https://zillyfashion.com/wp-content/uploads/2022/05/zillyfashion-logo.svg`
- Compact wordmark logo: `assets/brand/zillyfashion-logo-2.svg`
  - Source: `https://zillyfashion.com/wp-content/uploads/2022/05/zillyfashion-logo-2.svg`
- Product imagery: real WooCommerce product images from the live Zilly Fashion kids catalog (`zillyfashion.com/wp-content/uploads/...`). Do not replace with CSS silhouettes, generic illustrations or emoji.
- Editorial/CTA imagery: replaceable from the WordPress Customizer; defaults point to real kids product photography.

## Design direction

- School: Playful / Vibrant & Block-based, with soft clay-inspired corners
- Anchor: Happy, colourful kidswear — friendly, energetic, trustworthy for parents
- Visual language: rounded cards (24px), chunky 2–3px ink outlines, offset "sticker" shadows, real product collages, floating stars and blobs, generous whitespace
- Tone: joyful, warm, straightforward, product-led

## Tokens

- Ink: `#2B2337`
- Soft ink: `#6B6275`
- Cream ground: `#FFF9F2`
- Paper: `#FFFFFF`
- Primary pink: `#D6284A`
- Sun yellow: `#F7B733`
- Sky blue: `#2D9CDB` / deep `#0B6FA4`
- Mint: `#2FBF87`
- Lilac: `#9B6DCC`
- Hairline: `#E9DFD6`

## Typography

- Display / headings: `Fredoka` 400–600, tight tracking
- Body / UI: `Nunito` 400–800
- Body base: 16px / 1.65
- Labels: 12–13px, uppercase where used, letter-spacing .08–.12em

## Shape and motion

- Radius: 24px cards, 14px small elements, pill buttons
- Shadow: offset solid shadows (`4px 4px 0` ink/pink) + soft ambient shadows for lift
- Motion: 180–600ms ease-out; gentle float on hero cards; scroll reveal; honor `prefers-reduced-motion`
- No emoji as icons — inline SVG icon set in `zk_icon()`

## Protected contracts

- Keep WordPress/WooCommerce routes, product links, prices, cart, account, checkout, and forms functional.
- Keep the real Zilly Fashion logo rather than substituting a drawn mark.
- Keep user-provided content, contact details, policies, and product data unchanged.
