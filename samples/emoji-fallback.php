<?php
declare(strict_types=1);

/**
 * Illustrative sample — simplified for the public showcase.
 *
 * The pattern behind Shekarchi's premium-emoji identity: every species
 * and item maps to a premium emoji when available, with an automatic
 * fallback to a standard emoji so messages never break if a pack is
 * removed. This is not production code.
 */
final class EmojiMapSample
{
    /** @var array<string, array{premium: ?string, fallback: string}> */
    private array $map;

    public function __construct(array $map)
    {
        $this->map = $map;
    }

    /**
     * Render one entity for a Telegram message.
     * Returns [text, entities] where entities carries the premium
     * emoji reference when one is configured.
     */
    public function render(string $key): array
    {
        $entry = $this->map[$key] ?? ['premium' => null, 'fallback' => '🐾'];

        if ($entry['premium'] === null) {
            return [$entry['fallback'], []];
        }

        // Telegram custom emoji: the fallback character stays in the
        // text, the entity overlays the premium artwork on top of it.
        return [
            $entry['fallback'],
            [[
                'type' => 'custom_emoji',
                'offset' => 0,
                'length' => mb_strlen($entry['fallback'], 'UTF-16LE') / 2,
                'custom_emoji_id' => $entry['premium'],
            ]],
        ];
    }
}
