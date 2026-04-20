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

/**
 * A FAQ question/answer stored in contensio_plugin_entries (type = 'item').
 *
 * Column mapping:
 *   title     → question
 *   content   → answer
 *   parent_id → faq_set_id
 *   sort_order → sort_order
 */
class FaqItem extends PluginEntry
{
    const PLUGIN = 'contensio/plugin-faq';

    protected $attributes = [
        'plugin' => 'contensio/plugin-faq',
        'type'   => 'item',
        'status' => 'active',
    ];

    protected static function booted(): void
    {
        static::addGlobalScope('faq-item', fn ($q) => $q
            ->where('plugin', 'contensio/plugin-faq')
            ->where('type', 'item')
        );
    }

    /* ── Column mapping ────────────────────────────────────────────────── */

    public function getQuestionAttribute(): ?string { return $this->title; }
    public function setQuestionAttribute(?string $v): void { $this->attributes['title'] = $v; }

    public function getAnswerAttribute(): ?string { return $this->content; }
    public function setAnswerAttribute(?string $v): void { $this->attributes['content'] = $v; }

    public function getFaqSetIdAttribute(): ?int { return $this->parent_id; }
    public function setFaqSetIdAttribute(?int $v): void { $this->attributes['parent_id'] = $v; }

    /* ── Relationships ─────────────────────────────────────────────────── */

    public function set()
    {
        return $this->belongsTo(FaqSet::class, 'parent_id');
    }
}
