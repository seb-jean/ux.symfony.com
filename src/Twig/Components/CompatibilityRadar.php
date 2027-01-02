<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace App\Twig\Components;

use App\Enum\Partner;
use App\Enum\Priority;
use Symfony\UX\Chartjs\Builder\ChartBuilderInterface;
use Symfony\UX\Chartjs\Model\Chart;
use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\Attribute\LiveProp;
use Symfony\UX\LiveComponent\DefaultActionTrait;

#[AsLiveComponent]
final class CompatibilityRadar
{
    use DefaultActionTrait;

    private const MIN = 1;
    private const MAX = 5;

    #[LiveProp(writable: true)]
    public Partner $partner = Partner::Luna;

    /** @var array<string, mixed> */
    #[LiveProp(writable: true)]
    public array $answers = [
        'adventure' => 3,
        'humor' => 5,
        'family' => 3,
        'career' => 2,
        'sport' => 3,
        'calm' => 4,
    ];

    public function __construct(
        private readonly ChartBuilderInterface $chartBuilder,
    ) {
    }

    public function answer(Priority $priority): int
    {
        // The browser can send anything
        $answer = filter_var($this->answers[$priority->value] ?? null, \FILTER_VALIDATE_INT) ?: self::MIN;

        return max(self::MIN, min(self::MAX, $answer));
    }

    public function getScore(): int
    {
        $gaps = array_map(fn (Priority $priority): int => abs($this->answer($priority) - $this->partner->rate($priority)), Priority::cases());
        $widestGap = \count($gaps) * (self::MAX - self::MIN);

        return (int) round(100 * (1 - array_sum($gaps) / $widestGap));
    }

    public function getChart(): Chart
    {
        $priorities = Priority::cases();

        return $this->chartBuilder->createChart(Chart::TYPE_RADAR)
            ->setData([
                'labels' => array_column($priorities, 'name'),
                'datasets' => [
                    self::dataset('You', array_map($this->answer(...), $priorities), '139, 92, 246'),
                    self::dataset($this->partner->name, array_map($this->partner->rate(...), $priorities), '224, 120, 47'),
                ],
            ])
            ->setOptions([
                'maintainAspectRatio' => false,
                // This gray and both colors are readable on a light and on a dark background
                'color' => '#7b838b',
                'plugins' => ['legend' => ['position' => 'bottom', 'labels' => ['font' => ['size' => 16]]]],
                'scales' => ['r' => [
                    'min' => 0,
                    'max' => self::MAX,
                    'ticks' => ['display' => false, 'stepSize' => 1],
                    'grid' => ['color' => 'rgba(123, 131, 139, 0.3)'],
                    'angleLines' => ['color' => 'rgba(123, 131, 139, 0.3)'],
                    'pointLabels' => ['color' => '#7b838b', 'font' => ['size' => 16]],
                ]],
            ]);
    }

    /**
     * @param list<int> $data
     *
     * @return array<string, mixed>
     */
    private static function dataset(string $label, array $data, string $color): array
    {
        return [
            'label' => $label,
            'data' => $data,
            'borderColor' => "rgb($color)",
            'backgroundColor' => "rgba($color, 0.15)",
            'pointBackgroundColor' => "rgb($color)",
            'borderWidth' => 2,
            'pointRadius' => 4,
            'pointHitRadius' => 16,
        ];
    }
}
