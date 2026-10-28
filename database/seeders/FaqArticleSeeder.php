<?php

namespace Database\Seeders;

use App\Models\FaqArticle;
use Illuminate\Database\Seeder;

class FaqArticleSeeder extends Seeder
{
    /** @var array<int, array{question: string, answer: string, keywords: array<int, string>}> */
    private const ARTICLES = [
        ['question' => 'How do I reset my password?', 'answer' => 'Select “Forgot password” on the sign-in page. We’ll email you a secure reset link that expires after 30 minutes.', 'keywords' => ['password', 'reset', 'forgot', 'sign in', 'login']],
        ['question' => 'Where can I find my invoice?', 'answer' => 'Invoices are available in Account settings → Billing history. Open an invoice to download a PDF copy.', 'keywords' => ['invoice', 'receipt', 'billing history', 'download', 'pdf']],
        ['question' => 'How do I update my email address?', 'answer' => 'Open Account settings → Profile, enter your new email address, then confirm the verification email we send you.', 'keywords' => ['email', 'address', 'profile', 'account']],
        ['question' => 'How do I change my plan?', 'answer' => 'Visit Account settings → Plan to compare options and choose a new plan. Changes take effect on your next billing date.', 'keywords' => ['plan', 'subscription', 'upgrade', 'downgrade']],
        ['question' => 'How can I contact support?', 'answer' => 'Send us a message here and our support team will follow up during business hours, Monday through Friday.', 'keywords' => ['contact', 'support', 'team', 'help']],
        ['question' => 'Is my account data secure?', 'answer' => 'We protect account data with encryption in transit and access controls. You can review our privacy practices in the Privacy section of our website.', 'keywords' => ['security', 'secure', 'privacy', 'data', 'encryption']],
        ['question' => 'How do I cancel my subscription?', 'answer' => 'Go to Account settings → Plan and select Cancel plan. Your access remains active until the end of the current billing period.', 'keywords' => ['cancel', 'subscription', 'plan', 'stop']],
        ['question' => 'Which payment methods do you accept?', 'answer' => 'Harbor Desk accepts major credit and debit cards. You can manage your payment method in Account settings → Billing.', 'keywords' => ['payment', 'card', 'credit', 'debit', 'method']],
    ];

    public function run(): void
    {
        foreach (self::ARTICLES as $article) {
            FaqArticle::query()->updateOrCreate(
                ['question' => $article['question']],
                ['answer' => $article['answer'], 'keywords' => $article['keywords']],
            );
        }
    }
}
