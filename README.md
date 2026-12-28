# Shekarchi 🦊

**A group hunting game for Telegram — read the tracks, set the ambush,
craft your gear and trade in a player-driven market.**

🎮 Play: [@ShekarchiGameBot](https://t.me/ShekarchiGameBot)

Shekarchi (شکارچی, "the hunter") is a persistent hunting RPG that lives
inside Telegram groups, with a Mini App as the hunter's notebook. It is
designed, built and operated by
[Amin Noruzi](https://github.com/AminCherik) — product, game design,
economy and live operations — through AI-assisted development.

This repository is the public showcase. The production source is
private; here you will find the product story, architecture and selected
illustrative samples.

## The game

- **Ambush hunting** — no quiz, no pure luck: read the signs and tracks,
  choose your moment and strike; 168 species across 3 regions and
  8 difficulty tiers
- **A full crafting chain** — materials, refining, crafting, gear
  durability and repair
- **Player-driven market** — buy and sell orders between hunters,
  including tradable crafted clothing pieces
- **Destiny tree** — specialize your hunter and grow into a role
- **Contracts and dangerous zones** — higher risk, enchanted tracks,
  better rewards
- **Camp, cards and club** — progression layers that give hunters a home
  base and long-term goals
- **Bilingual** — Persian and English throughout bot and Mini App,
  with a guided first-hunts tutorial for new players
- **Premium emoji identity** — every species, item and tier has its own
  emoji, with automatic fallback so messages never break

## Engineering highlights

- **Gameplay in chat, display in Mini App** — everything playable happens
  in the bot and groups; the Mini App is a clean, read-only notebook.
  Every screen in the app also exists in the bot.
- **Economy tuned from live data** — reward curves and market rules are
  designed from real player behavior and checked with repeatable
  simulations before release.
- **Staged economy rollout** — new systems (market first, production
  later) activate only when real supply exists, so prices form naturally.
- **Telegram-native constraints respected** — single-message navigation,
  premium-emoji fallback mapping editable from the admin panel, and a
  fox-voiced, tidy Persian UI that never feels like a spreadsheet.
- **Runs on shared hosting** — PHP + MariaDB, webhook-driven, with
  versioned database migrations.

## Tech stack

| Layer | Choice |
|---|---|
| Backend | PHP, MariaDB |
| Client | Telegram Bot API + Mini App |
| Hosting | Shared hosting (cPanel) |

## Status

Live and actively developed, currently at version **2.1.0** — fully bilingual
(Persian/English, auto-detected from Telegram with a manual switch),
on top of the camp, cards, club, industry and treasury expansion.

## درباره شکارچی

شکارچی بازی شکار گروهی تلگرامه؛ رد و نشانه رو می‌خونی، کمین می‌کنی و
شکار می‌زنی، بعد با موادش ابزار می‌سازی، تعمیر می‌کنی و توی بازار
بازیکن‌ها معامله می‌کنی. ۱۶۸ گونه در ۳ منطقه، درخت سرنوشت، قرارداد و
منطقه خطرناک داره و دفتر شکارش هم مینی‌اپه. این ریپو نمایش عمومی
پروژه‌ست و سورس اصلی خصوصی نگه داشته می‌شه.

---

*© Amin Noruzi. All rights reserved. This showcase is published for
portfolio purposes; no license is granted for reuse of the product,
brand or code samples.*
