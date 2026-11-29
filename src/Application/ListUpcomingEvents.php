<?php

declare(strict_types=1);

namespace Museum\Application;

use DateTimeImmutable;
use Museum\Domain\NewsItem;
use Museum\Domain\NewsRepository;

/** Сценарий: ближайшие события для главной страницы. */
final class ListUpcomingEvents
{
    public function __construct(private readonly NewsRepository $news)
    {
    }

    /**
     * События, которые ещё не прошли, начиная с ближайшего.
     *
     * @return list<NewsItem>
     */
    public function execute(DateTimeImmutable $today, int $limit = 3): array
    {
        $events = array_filter(
            $this->news->findAll(),
            static fn (NewsItem $item): bool => $item->isEvent() && $item->date >= $today
        );
        usort($events, static fn (NewsItem $a, NewsItem $b): int => $a->date <=> $b->date);

        return array_slice($events, 0, $limit);
    }
}
