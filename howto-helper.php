<?php
/**
 * Helper для добавления HowTo Schema.org на пошаговые статьи
 * 
 * Использование:
 * require_once __DIR__ . '/../howto-helper.php';
 * $howto = new HowToHelper('Как получить полную выплату по ОСАГО', 'Пошаговая инструкция...');
 * $howto->addStep('Получить страховое заключение', 'Запросите акт осмотра и расчет у страховой...');
 * $howto->addStep('Провести независимую экспертизу', 'Проверьте расчет по рыночным ценам...');
 * $howto->render();
 */

class HowToHelper
{
    private $name;
    private $description;
    private $steps = [];
    private $totalTime;

    public function __construct(string $name, string $description, string $totalTime = 'PT30M')
    {
        $this->name = $name;
        $this->description = $description;
        $this->totalTime = $totalTime;
    }

    public function addStep(string $name, string $text)
    {
        $this->steps[] = [
            '@type' => 'HowToStep',
            'position' => count($this->steps) + 1,
            'name' => $name,
            'text' => $text,
        ];
        return $this;
    }

    public function render()
    {
        if (empty($this->steps)) {
            return;
        }

        $howTo = [
            '@context' => 'https://schema.org',
            '@type' => 'HowTo',
            'name' => $this->name,
            'description' => $this->description,
            'totalTime' => $this->totalTime,
            'step' => $this->steps,
        ];

        echo '  <script type="application/ld+json">' . "\n";
        echo json_encode($howTo, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        echo "\n  </script>\n";
    }
}
