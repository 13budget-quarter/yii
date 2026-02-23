<?php

declare(strict_types=1);

namespace app\contracts;

use app\models\History;

/**
 * Interface for rendering history event items.
 *
 * Each event type (or group of related types) should have its own renderer
 * implementing this interface. This follows the Strategy pattern and allows
 * adding new event types without modifying existing code (OCP).
 *
 * To add a new event type:
 * 1. Create a class implementing this interface
 * 2. Register it in {@see \app\services\history\HistoryRendererFactory}
 */
interface HistoryRendererInterface
{
    /**
     * Render the main body text of the history item.
     */
    public function renderBody(History $model): string;

    /**
     * Return the CSS icon class for the timeline item.
     */
    public function renderIcon(History $model): string;

    /**
     * Render the footer text (additional context below the body).
     */
    public function renderFooter(History $model): string;

    /**
     * Whether the icon should show as "incoming" direction.
     */

    public function isIncoming(History $model): bool;
}
