# Shekarchi — Architecture Overview

A high-level view of how Shekarchi works. Implementation details,
balance parameters and the production source are private.

## System shape

```
Telegram groups ──► Bot (webhook) ──► PHP application ──► MariaDB
                       │                  ├─ Hunting engine (signs, ambush, tiers)
                       │                  ├─ Crafting / durability / repair
                       │                  ├─ Market (buy & sell orders)
                       │                  └─ Progression (destiny tree, contracts)
Telegram PV ──────► Mini App (hunter's notebook, display-only)
```

## Key decisions

### Chat is the game, the app is the notebook
Hunting, crafting and trading all happen through bot messages in groups
and private chat, where the social energy already is. The Mini App only
displays — collection, gear, market state — and everything in it is also
reachable from the bot, so no player is forced into a WebView.

### Skill over luck
A hunt is decided by reading signs and choosing the ambush moment, not
by a dice roll or a quiz. Randomness shapes the encounter; the player's
decisions shape the outcome.

### Economy in stages
Systems unlock in an order that lets a real market form: hunting and
trading first, production when supply exists. Reward curves are checked
against live player data and repeatable simulations before they ship.

### Identity that degrades gracefully
Premium emoji give every species and item a distinct identity, mapped
through an admin-editable table with automatic fallback to standard
emoji — if a pack disappears, no message ever breaks.

### Boring infrastructure, on purpose
PHP and MariaDB on shared hosting, webhook updates and versioned SQL
migrations applied in order. Low running costs, full control, no
platform lock-in.
