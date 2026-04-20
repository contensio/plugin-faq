<?php

/**
 * FAQ Manager - Contensio plugin.
 * https://contensio.com
 *
 * @copyright   Copyright (c) 2026 Iosif Gabriel Chimilevschi
 * @license     https://www.gnu.org/licenses/agpl-3.0.txt  AGPL-3.0-or-later
 */

namespace Contensio\Faq\Models;

use Contensio\Models\PluginEntry;
use Illuminate\Support\Str;

/**
 * An FAQ group stored in contensio_plugin_entries (type = 'group').
 *
 * Column mapping:
 *   title      → title
 *   slug       → slug
 *   content    → description
 *   sort_order → sort_order
 */
class FaqSet extends PluginEntry
{
    const PLUGIN = 'contensio/plugin-faq';

    protected $attributes = [
        'plugin' => 'contensio/plugin-faq',
        'type'   => 'group',
        'status' => 'active',
    ];

    protected static function booted(): void
    {
        static::addGlobalScope('faq-set', fn ($q) => $q
            ->where('plugin', 'contensio/plugin-faq')
            ->where('type', 'group')
        );
    }

    /* ── Column mapping ────────────────────────────────────────────────── */

    public function getDescriptionAttribute(): ?string { return $this->content; }
    public function setDescriptionAttribute(?string $v): void { $this->attributes['content'] = $v; }

    /* ── Relationships ─────────────────────────────────────────────────── */

    public function items()
    {
        return $this->hasMany(FaqItem::class, 'parent_id')->orderBy('sort_order');
    }

    /* ── Helpers ───────────────────────────────────────────────────────── */

    public static function generateSlug(string $title, ?int $exceptId = null): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $i    = 1;

        while (
            static::where('slug', $slug)
                ->when($exceptId, fn ($q) => $q->where('id', '!=', $exceptId))
                ->exists()
        ) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }
}
