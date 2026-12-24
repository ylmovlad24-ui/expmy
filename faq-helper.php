<?php
/**
 * Helper для добавления FAQ Schema.org
 * Используется на страницах с блоком FAQ
 * 
 * Использование:
 * require_once __DIR__ . '/../faq-helper.php';
 * $faq = new FAQHelper();
 * $faq->addQuestion('Сколько стоит автотехническая экспертиза?', 'Стоимость автотехнической экспертизы начинается от 15 000 ₽...');
 * $faq->addQuestion('Сколько дней делается экспертиза?', 'Срок проведения экспертизы — 3-5 рабочих дней...');
 * $faq->render();
 */

class FAQHelper
{
    private $questions = [];

    public function addQuestion(string $question, string $answer)
    {
        $this->questions[] = [
            '@type' => 'Question',
            'name' => $question,
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => $answer,
            ],
        ];
        return $this;
    }

    public function render()
    {
        if (empty($this->questions)) {
            return;
        }

        $faqPage = [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => $this->questions,
        ];

        echo '  <script type="application/ld+json">' . "\n";
        echo json_encode($faqPage, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        echo "\n  </script>\n";
    }
}
